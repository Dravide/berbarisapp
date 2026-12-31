<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\RegistrationFieldResource;
use App\Http\Resources\V1\RegistrationResource;
use App\Models\CompetitionCategory;
use App\Models\Eventner;
use App\Models\Registration;
use App\Models\RegistrationField;
use App\Models\RegistrationFieldValue;
use App\Models\School;
use App\Rules\Wilayah;
use App\Services\MailyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    private const REGISTER_RATE_LIMIT = 10;

    private const REGISTER_RATE_DECAY_SECONDS = 60;

    public function form(Request $request, string $slug): JsonResponse
    {
        $event = Eventner::approved()
            ->where('slug', $slug)
            ->firstOrFail();

        RegistrationField::ensureDefaults($event);

        $categories = $event->competitionCategories()
            ->selectable()
            ->with(['parent', 'gelombang', 'venue'])
            ->withCount(['registrations' => fn ($q) => $q->where('status_berkas', '!=', 'dibatalkan')])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function (CompetitionCategory $cat) {
                $kuota = $cat->kuota !== null ? (int) $cat->kuota : null;
                $terisi = (int) ($cat->registrations_count ?? 0);
                $sisaKuota = $kuota !== null ? max(0, $kuota - $terisi) : null;

                return [
                    'id' => $cat->id,
                    'name' => $cat->name,
                    'full_name' => $cat->full_name,
                    'parent_id' => $cat->parent_id,
                    'parent_name' => $cat->parent?->name,
                    'kuota' => $kuota,
                    'total_peserta' => $terisi,
                    'sisa_kuota' => $sisaKuota,
                    'max_registrations_per_school' => max(1, (int) ($cat->max_registrations_per_school ?? 1)),
                    'registration_fee' => $cat->registration_fee,
                    'fee_saat_ini' => $cat->biayaPada(),
                    'fee_terendah' => $cat->biayaTerendah(),
                    'fee_waves' => $cat->gelombang->map(fn ($g) => [
                        'name' => $g->name,
                        'starts_on' => $g->starts_on->toDateString(),
                        'ends_on' => $g->ends_on->toDateString(),
                        'amount' => (float) $g->amount,
                    ])->values(),
                    'venue' => $cat->venue ? [
                        'id' => $cat->venue->id,
                        'name' => $cat->venue->name,
                        'alamat' => $cat->venue->alamat,
                    ] : null,
                ];
            })
            ->values();

        $registrationStatus = $event->registration_status;
        [$canRegister, $reason] = $this->resolveRegistrationAvailability($event, $registrationStatus, $categories);

        $customFields = RegistrationField::forEventner($event)
            ->reject(fn (RegistrationField $f) => $f->isFile() || $f->isGroup() || $f->builtin_source !== null)
            ->values();

        $hasFee = $categories->contains(fn (array $c) => ($c['fee_saat_ini'] !== null && (float) $c['fee_saat_ini'] > 0)
            || ($c['fee_terendah'] !== null && (float) $c['fee_terendah'] > 0));

        $activeBanks = $hasFee
            ? $event->activeBankAccounts()->orderBy('id')->get()
            : collect();

        $paymentMethod = $hasFee ? 'manual_transfer' : 'free';
        $primaryBank = $activeBanks->first();

        return response()->json([
            'data' => [
                'can_register' => $canRegister,
                'registration_status' => $registrationStatus,
                'reason' => $reason,
                'categories' => $categories,
                'custom_fields' => RegistrationFieldResource::collection($customFields)->resolve($request),
                'payment_method' => $paymentMethod,
                'payment_bank' => $primaryBank ? [
                    'bank_name' => $primaryBank->bank_name,
                    'account_number' => $primaryBank->account_number,
                    'account_name' => $primaryBank->account_name,
                ] : null,
                'payment_banks' => $activeBanks->map(fn ($bank) => [
                    'bank_name' => $bank->bank_name,
                    'account_number' => $bank->account_number,
                    'account_name' => $bank->account_name,
                ])->values(),
            ],
        ]);
    }

    public function register(Request $request, string $slug): JsonResponse
    {
        $rateKey = 'api-public-register:' . $request->ip();

        if (RateLimiter::tooManyAttempts($rateKey, self::REGISTER_RATE_LIMIT)) {
            $retryAfter = max(1, RateLimiter::availableIn($rateKey));

            return response()->json([
                'message' => 'Terlalu banyak percobaan pendaftaran. Silakan coba lagi dalam ' . $retryAfter . ' detik.',
            ], 429)->header('Retry-After', (string) $retryAfter);
        }

        RateLimiter::hit($rateKey, self::REGISTER_RATE_DECAY_SECONDS);

        $event = Eventner::approved()
            ->where('slug', $slug)
            ->firstOrFail();

        $status = $event->registration_status;

        if ($status === 'coming_soon') {
            return response()->json([
                'message' => 'Pendaftaran belum dibuka. Event masih dalam tahap persiapan (Coming Soon).',
            ], 409);
        }

        if ($status === 'closed') {
            return response()->json([
                'message' => $event->tanggal_pendaftaran
                    ? 'Pendaftaran untuk event ini sudah ditutup.'
                    : 'Pendaftaran publik belum dibuka oleh panitia.',
            ], 409);
        }

        RegistrationField::ensureDefaults($event);

        $customFields = RegistrationField::forEventner($event)
            ->reject(fn (RegistrationField $f) => $f->isFile() || $f->isGroup() || $f->builtin_source !== null)
            ->values();

        [$rules, $messages] = $this->buildValidationRules($customFields);

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        $namaSekolah = trim(strip_tags((string) $validated['nama_sekolah']));
        $npsnRaw = trim(strip_tags((string) ($validated['npsn'] ?? '')));
        $npsn = $npsnRaw !== '' ? $npsnRaw : null;
        $labelRaw = trim(strip_tags((string) ($validated['label_pasukan'] ?? '')));
        $labelPasukan = $labelRaw !== '' ? $labelRaw : null;
        $namaPelatih = trim(strip_tags((string) $validated['nama_pelatih']));
        $noHp = trim(strip_tags((string) $validated['no_hp']));
        $emailRaw = trim(strip_tags((string) ($validated['school_email'] ?? '')));
        $schoolEmail = $emailRaw !== '' ? $emailRaw : null;
        $fieldValues = $validated['field_values'] ?? [];
        $deviceName = trim(strip_tags((string) ($validated['device_name'] ?? ''))) ?: 'mobile-app';

        $outcome = DB::transaction(function () use (
            $event,
            $validated,
            $customFields,
            $namaSekolah,
            $npsn,
            $labelPasukan,
            $namaPelatih,
            $noHp,
            $schoolEmail,
            $fieldValues,
            $deviceName
        ) {
            $category = CompetitionCategory::where('eventner_id', $event->id)
                ->selectable()
                ->whereKey((int) $validated['competition_category_id'])
                ->lockForUpdate()
                ->first();

            if (! $category) {
                return [
                    'error' => true,
                    'status' => 422,
                    'message' => 'Kategori lomba tidak ditemukan atau tidak tersedia untuk event ini.',
                    'errors' => ['competition_category_id' => ['Kategori lomba tidak valid.']],
                ];
            }

            $category->loadMissing(['parent', 'gelombang']);

            if ($category->kuota !== null) {
                $terisi = Registration::where('eventner_id', $event->id)
                    ->where('competition_category_id', $category->id)
                    ->where('status_berkas', '!=', 'dibatalkan')
                    ->count();

                if ($terisi >= (int) $category->kuota) {
                    return [
                        'error' => true,
                        'status' => 409,
                        'message' => "Kuota untuk kategori {$category->full_name} sudah penuh.",
                    ];
                }
            }

            $limitPerSchool = max(1, (int) ($category->max_registrations_per_school ?? 1));
            $schoolQuery = Registration::where('eventner_id', $event->id)
                ->where('competition_category_id', $category->id)
                ->where('status_berkas', '!=', 'dibatalkan');

            if ($npsn !== null) {
                $schoolQuery->where('npsn', $npsn);
            } else {
                $schoolQuery->whereRaw('LOWER(nama_sekolah) = ?', [mb_strtolower($namaSekolah)]);
            }

            if ($schoolQuery->count() >= $limitPerSchool) {
                return [
                    'error' => true,
                    'status' => 409,
                    'message' => "Sekolah Anda sudah mencapai batas maksimal ({$limitPerSchool} pasukan) untuk kategori {$category->full_name}.",
                ];
            }

            $feeAmount = $category->biayaPada();
            $isPaidCategory = $feeAmount !== null && $feeAmount > 0;
            $primaryBank = $isPaidCategory
                ? $event->activeBankAccounts()->orderBy('id')->first()
                : null;

            $registration = Registration::create([
                'eventner_id' => $event->id,
                'competition_category_id' => $category->id,
                'label_pasukan' => $labelPasukan,
                'nama_sekolah' => $namaSekolah,
                'npsn' => $npsn,
                'nama_pelatih' => $namaPelatih,
                'no_hp' => $noHp,
                'school_email' => $schoolEmail,
                'status_berkas' => 'booking',
                'magic_token' => Str::random(16),
                'total_fee' => $feeAmount,
                'payment_status' => $isPaidCategory ? 'unpaid' : 'free',
                'payment_bank_account_id' => $primaryBank?->id,
            ]);

            foreach ($customFields as $field) {
                $nilai = $fieldValues[$field->field_key] ?? null;
                if ($nilai === null || $nilai === '') {
                    continue;
                }

                RegistrationFieldValue::create([
                    'registration_id' => $registration->id,
                    'registration_field_id' => $field->id,
                    'value' => strip_tags((string) $nilai),
                ]);
            }

            if ($npsn !== null) {
                School::updateOrCreate(
                    ['npsn' => $npsn],
                    [
                        'nama_sekolah' => $namaSekolah,
                        'no_hp' => $noHp,
                        'school_email' => $schoolEmail,
                    ]
                );
            }

            $token = $registration->createToken($deviceName, ['*'], now()->addDays(30))->plainTextToken;

            return [
                'error' => false,
                'registration' => $registration,
                'category_name' => $category->full_name,
                'token' => $token,
            ];
        });

        if ($outcome['error']) {
            $body = ['message' => $outcome['message']];
            if (! empty($outcome['errors'])) {
                $body['errors'] = $outcome['errors'];
            }

            return response()->json($body, $outcome['status']);
        }

        /** @var Registration $registration */
        $registration = $outcome['registration'];

        if ($registration->school_email) {
            try {
                $magicLink = route('magic.link', ['token' => $registration->magic_token]);

                app(MailyService::class)->sendBookingConfirmation(
                    $registration->school_email,
                    $registration->nama_sekolah,
                    $event->nama_event,
                    $magicLink,
                    [['name' => $outcome['category_name'], 'teams' => 1]],
                    (string) ($registration->npsn ?? '-'),
                    $registration->no_hp
                );
            } catch (\Throwable $e) {
                Log::warning('API register: gagal kirim email konfirmasi booking', [
                    'registration_id' => $registration->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $registration->load([
            'eventner.activeRegistrationFields',
            'eventner.activeBankAccounts',
            'competitionCategory.parent',
            'participants',
            'paymentBankAccount',
            'barrack',
            'registrationPayments',
            'fieldValues.field',
            'voteTransactions' => fn ($q) => $q->where('status', 'PAID'),
        ]);

        return response()->json([
            'token' => $outcome['token'],
            'data' => new RegistrationResource($registration),
        ], 201);
    }

    /**
     * @param  \Illuminate\Support\Collection<int, array<string, mixed>>  $categories
     * @return array{0: bool, 1: ?string}
     */
    private function resolveRegistrationAvailability(Eventner $event, string $status, $categories): array
    {
        if ($status === 'coming_soon') {
            return [false, 'Pendaftaran belum dibuka. Event masih dalam tahap persiapan (Coming Soon).'];
        }

        if ($status === 'closed') {
            return [
                false,
                $event->tanggal_pendaftaran
                    ? 'Pendaftaran untuk event ini sudah ditutup.'
                    : 'Pendaftaran publik belum dibuka oleh panitia.',
            ];
        }

        if ($categories->isEmpty()) {
            return [false, 'Belum ada kategori lomba yang tersedia untuk pendaftaran.'];
        }

        $allFull = $categories->every(fn (array $cat) => $cat['sisa_kuota'] !== null && $cat['sisa_kuota'] <= 0);
        if ($allFull) {
            return [false, 'Kuota untuk semua kategori lomba sudah penuh.'];
        }

        return [true, null];
    }

    /**
     * @param  \Illuminate\Support\Collection<int, RegistrationField>  $customFields
     * @return array{0: array<string, mixed>, 1: array<string, string>}
     */
    private function buildValidationRules($customFields): array
    {
        $rules = [
            'competition_category_id' => ['required', 'integer'],
            'nama_sekolah' => ['required', 'string', 'max:255'],
            'npsn' => ['nullable', 'string', 'max:255'],
            'label_pasukan' => ['nullable', 'string', 'max:' . RegistrationField::MAX_LABEL_PASUKAN],
            'nama_pelatih' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:30'],
            'school_email' => ['nullable', 'email', 'max:255'],
            'field_values' => ['nullable', 'array'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ];

        $messages = [
            'competition_category_id.required' => 'Kategori lomba wajib dipilih.',
            'competition_category_id.integer' => 'Kategori lomba tidak valid.',
            'nama_sekolah.required' => 'Nama sekolah wajib diisi.',
            'nama_sekolah.max' => 'Nama sekolah maksimal 255 karakter.',
            'label_pasukan.max' => 'Nama pasukan maksimal ' . RegistrationField::MAX_LABEL_PASUKAN . ' karakter.',
            'nama_pelatih.required' => 'Nama pelatih wajib diisi.',
            'no_hp.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'school_email.email' => 'Format email sekolah tidak valid.',
            'field_values.array' => 'Format field_values harus berupa objek JSON.',
        ];

        foreach ($customFields as $field) {
            $key = 'field_values.' . $field->field_key;
            $baseRule = $field->validationRule((bool) $field->is_required);

            if ($field->type === 'wilayah') {
                $rules[$key] = array_merge(
                    explode('|', $baseRule),
                    [new Wilayah($field->kedalamanWilayah(), (bool) $field->is_required, $field->label)]
                );
            } else {
                $rules[$key] = $baseRule;
            }

            $messages[$key . '.required'] = $field->label . ' wajib diisi.';
            $messages[$key . '.in'] = 'Pilihan ' . $field->label . ' tidak valid.';
            $messages[$key . '.numeric'] = $field->label . ' harus berupa angka.';
            $messages[$key . '.date'] = $field->label . ' harus berupa tanggal yang valid.';
            $messages[$key . '.max'] = $field->label . ' maksimal :max karakter.';
        }

        return [$rules, $messages];
    }
}
