<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\RegistrationResource;
use App\Models\Registration;
use App\Models\RegistrationField;
use App\Models\RegistrationFieldValue;
use App\Models\AssessmentScore;
use App\Models\AssessmentCategory;
use App\Models\DeviceToken;
use App\Rules\Wilayah;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PortalController extends Controller
{
    private const DEFAULT_MAX_PARTICIPANTS = 30;

    private function getRegistration(Request $request): Registration
    {
        $token = PersonalAccessToken::findToken($request->bearerToken());
        abort_unless($token, 401);

        // Token harus milik model Registration — cegah token model lain dipakai sebagai ID registration.
        abort_unless($token->tokenable_type === \App\Models\Registration::class, 403);

        return Registration::with([
            'eventner.activeRegistrationFields',
            'eventner.activeBankAccounts',
            'competitionCategory.parent',
            'participants',
            'paymentBankAccount',
            'barrack',
            'registrationPayments',
            'fieldValues.field',
            'voteTransactions' => function ($q) {
                $q->where('status', 'PAID');
            },
        ])->findOrFail($token->tokenable_id);
    }

    private function isRegistrationLocked(Registration $reg): bool
    {
        return $reg->status_berkas === 'Terverifikasi'
            || ($reg->is_finalized && $reg->status_berkas !== 'Ditolak');
    }

    private function maxParticipantsLimit(Registration $reg): int
    {
        $pesertaField = RegistrationField::bySource($reg->eventner, 'peserta');
        $maxRows = $pesertaField?->sub_fields['max_rows'] ?? null;

        return max(1, (int) ($maxRows ?? self::DEFAULT_MAX_PARTICIPANTS));
    }

    private function guardCanFill(Registration $reg): ?\Illuminate\Http\JsonResponse
    {
        if ($this->isRegistrationLocked($reg)) {
            return response()->json([
                'message' => 'Data pendaftaran sudah dikunci atau terverifikasi dan tidak dapat diubah.',
            ], 403);
        }

        if ($reg->eventner->registration_status === 'closed' && $reg->eventner->hasEventDayStarted()) {
            return response()->json([
                'message' => 'Hari-H pelaksanaan telah tiba. Perubahan data tidak lagi diperbolehkan.',
            ], 403);
        }

        if (! $reg->formulirTerbuka()) {
            return response()->json([
                'message' => 'Pengisian data pasukan belum dibuka. Selesaikan pembayaran (DP atau lunas) hingga diverifikasi panitia, atau tunggu hingga Technical Meeting selesai.',
                'can_fill_data' => false,
                'technical_meeting' => $reg->eventner->technical_meeting
                    ? \Carbon\Carbon::parse($reg->eventner->technical_meeting)->toIso8601String()
                    : null,
            ], 403);
        }

        return null;
    }

    public function registration(Request $request)
    {
        $reg = $this->getRegistration($request);
        return new RegistrationResource($reg);
    }

    public function update(Request $request)
    {
        $reg = $this->getRegistration($request);

        if ($blocked = $this->guardCanFill($reg)) {
            return $blocked;
        }

        RegistrationField::ensureDefaults($reg->eventner);

        $customFields = RegistrationField::forEventner($reg->eventner)
            ->reject(fn (RegistrationField $f) => $f->isFile() || $f->isGroup() || $f->builtin_source !== null)
            ->keyBy('field_key');

        $rules = [
            'nama_pelatih' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'danton_nama' => ['nullable', 'string', 'max:255'],
            'nama_danton' => ['nullable', 'string', 'max:255'],
            'danton_nisn' => ['nullable', 'string', 'max:20'],
            'field_values' => ['nullable', 'array'],
        ];

        $messages = [
            'nama_pelatih.max' => 'Nama pelatih maksimal 255 karakter.',
            'no_hp.max' => 'Nomor HP maksimal 30 karakter.',
            'danton_nama.max' => 'Nama danton maksimal 255 karakter.',
            'nama_danton.max' => 'Nama danton maksimal 255 karakter.',
            'danton_nisn.max' => 'NISN danton maksimal 20 karakter.',
            'field_values.array' => 'Format field_values harus berupa objek JSON.',
        ];

        $incomingFieldValues = is_array($request->input('field_values')) ? $request->input('field_values') : [];

        foreach ($incomingFieldValues as $fieldKey => $val) {
            $field = $customFields->get($fieldKey);
            if (! $field) {
                continue;
            }

            $key = 'field_values.' . $field->field_key;
            $baseRule = $field->validationRule(false);

            if ($field->type === 'wilayah') {
                $rules[$key] = array_merge(
                    explode('|', $baseRule),
                    [new Wilayah($field->kedalamanWilayah(), false, $field->label)]
                );
            } else {
                $rules[$key] = $baseRule;
            }

            $messages[$key . '.in'] = 'Pilihan ' . $field->label . ' tidak valid.';
            $messages[$key . '.numeric'] = $field->label . ' harus berupa angka.';
            $messages[$key . '.date'] = $field->label . ' harus berupa tanggal yang valid.';
            $messages[$key . '.max'] = $field->label . ' maksimal :max karakter.';
        }

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        if ($request->filled('nama_pelatih')) {
            $reg->nama_pelatih = trim(strip_tags((string) $validated['nama_pelatih']));
        }
        if ($request->filled('no_hp')) {
            $reg->no_hp = trim(strip_tags((string) $validated['no_hp']));
        }

        $dantonNama = $validated['danton_nama'] ?? $validated['nama_danton'] ?? null;
        if ($request->has('danton_nama') || $request->has('nama_danton')) {
            $cleanDanton = trim(strip_tags((string) ($dantonNama ?? '')));
            $reg->danton_nama = $cleanDanton !== '' ? $cleanDanton : null;
        }
        if ($request->has('danton_nisn')) {
            $cleanNisn = trim(strip_tags((string) ($validated['danton_nisn'] ?? '')));
            $reg->danton_nisn = $cleanNisn !== '' ? $cleanNisn : null;
        }
        $reg->save();

        if ($request->has('field_values') && is_array($validated['field_values'] ?? null)) {
            foreach ($validated['field_values'] as $fieldKey => $value) {
                $field = $customFields->get($fieldKey);
                if (! $field) {
                    continue;
                }

                $cleanValue = trim(strip_tags((string) ($value ?? '')));

                if ($cleanValue === '') {
                    RegistrationFieldValue::where('registration_id', $reg->id)
                        ->where('registration_field_id', $field->id)
                        ->delete();
                } else {
                    RegistrationFieldValue::updateOrCreate(
                        [
                            'registration_id' => $reg->id,
                            'registration_field_id' => $field->id,
                        ],
                        ['value' => $cleanValue]
                    );
                }
            }
        }

        $reg->refresh()->load([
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
            'message' => 'Data berhasil disimpan.',
            'data' => new RegistrationResource($reg),
        ]);
    }

    public function confirm(Request $request)
    {
        $reg = $this->getRegistration($request);

        if ($reg->status_berkas === 'Terverifikasi') {
            return response()->json(['message' => 'Data sudah terverifikasi.'], 400);
        }

        if ($reg->status_berkas === 'booking') {
            // Gerbang finalisasi — sengaja lebih ketat daripada gerbang isian.
            // DP membuka pengisian data, tapi tidak membuka pengiriman berkas
            // ke panitia. Lihat Registration::bolehFinalisasi().
            if (! $reg->bolehFinalisasi()) {
                return response()->json([
                    'message' => $reg->sudahDp()
                        ? 'Konfirmasi bisa dilakukan setelah sisa tagihan Rp '
                            . number_format($reg->sisaTagihan(), 0, ',', '.')
                            . ' dilunasi, atau setelah Technical Meeting.'
                        : 'Konfirmasi bisa dilakukan setelah Technical Meeting, atau setelah biaya pendaftaran lunas.',
                    'technical_meeting' => $reg->eventner->technical_meeting,
                    'sisa_tagihan' => $reg->sisaTagihan(),
                ], 400);
            }
        }

        $reg->status_berkas = 'confirmed';
        $reg->is_finalized = true;
        $reg->save();

        return response()->json(['message' => 'Data berhasil difinalisasi.']);
    }

    public function participants(Request $request)
    {
        $reg = $this->getRegistration($request);
        return response()->json(['data' => $reg->participants]);
    }

    public function storeParticipant(Request $request)
    {
        $reg = $this->getRegistration($request);

        if ($blocked = $this->guardCanFill($reg)) {
            return $blocked;
        }

        $maxLimit = $this->maxParticipantsLimit($reg);
        if ($reg->participants()->count() >= $maxLimit) {
            return response()->json([
                'message' => "Jumlah anggota sudah mencapai batas maksimal ({$maxLimit} orang).",
            ], 400);
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'posisi' => 'nullable|string|max:100',
            'nisn' => 'nullable|string|max:20',
        ], [
            'nama.required' => 'Nama anggota wajib diisi.',
            'nama.max' => 'Nama anggota maksimal 255 karakter.',
            'posisi.max' => 'Posisi maksimal 100 karakter.',
            'nisn.max' => 'NISN maksimal 20 karakter.',
        ]);

        $posisiRaw = trim(strip_tags((string) ($validated['posisi'] ?? '')));
        $nisnRaw = trim(strip_tags((string) ($validated['nisn'] ?? '')));

        $participant = $reg->participants()->create([
            'nama' => trim(strip_tags($validated['nama'])),
            'posisi' => $posisiRaw !== '' ? $posisiRaw : null,
            'nisn' => $nisnRaw !== '' ? $nisnRaw : null,
        ]);

        return response()->json([
            'message' => 'Anggota berhasil ditambahkan.',
            'data' => [
                'id' => $participant->id,
                'nama' => $participant->nama,
                'posisi' => $participant->posisi,
                'nisn' => $participant->nisn,
                'foto' => $participant->foto ? asset('storage/' . $participant->foto) : null,
            ],
        ], 201);
    }

    public function updateParticipant(Request $request, $id)
    {
        $reg = $this->getRegistration($request);

        if ($blocked = $this->guardCanFill($reg)) {
            return $blocked;
        }

        $participant = $reg->participants()->findOrFail($id);

        $request->validate([
            'nama' => 'nullable|string|max:255',
            'posisi' => 'nullable|string|max:100',
            'nisn' => 'nullable|string|max:20',
        ]);

        if ($request->filled('nama')) {
            $participant->nama = trim(strip_tags($request->nama));
        }
        if ($request->has('posisi')) {
            $posisi = trim(strip_tags((string) $request->posisi));
            $participant->posisi = $posisi !== '' ? $posisi : null;
        }
        if ($request->has('nisn')) {
            $nisn = trim(strip_tags((string) $request->nisn));
            $participant->nisn = $nisn !== '' ? $nisn : null;
        }
        $participant->save();

        return response()->json([
            'message' => 'Data peserta berhasil disimpan.',
            'data' => [
                'id' => $participant->id,
                'nama' => $participant->nama,
                'posisi' => $participant->posisi,
                'nisn' => $participant->nisn,
                'foto' => $participant->foto ? asset('storage/' . $participant->foto) : null,
            ],
        ]);
    }

    public function destroyParticipant(Request $request, $id)
    {
        $reg = $this->getRegistration($request);

        if ($blocked = $this->guardCanFill($reg)) {
            return $blocked;
        }

        $participant = $reg->participants()->whereKey($id)->first();
        if (! $participant) {
            return response()->json(['message' => 'Anggota tidak ditemukan.'], 404);
        }

        $participant->delete();

        return response()->json(['message' => 'Anggota berhasil dihapus.']);
    }

    public function scores(Request $request)
    {
        $reg = $this->getRegistration($request);

        // Cek apakah ada score yang sudah difinalisasi
        $hasFinalized = AssessmentScore::where('registration_id', $reg->id)
            ->where('is_finalized', true)
            ->exists();

        if (! $hasFinalized) {
            return response()->json([
                'data' => [
                    'total_skor' => 0,
                    'maks_skor' => 0,
                    'persentase' => 0,
                    'is_finalized' => false,
                    'judges' => [],
                    'categories' => [],
                ],
            ]);
        }

        // Ambil semua scores beserta relasi juri (satu kriteria bisa dinilai >1 juri)
        $scores = AssessmentScore::where('registration_id', $reg->id)
            ->where('is_finalized', true)
            ->with(['judge', 'assessmentCriteria.subCategory.category'])
            ->orderBy('judge_id')
            ->get();

        $scoresByCriteria = $scores->groupBy('assessment_criteria_id');

        $categories = AssessmentCategory::rubrikUntukPeserta(
            $reg->eventner_id,
            $reg->competition_category_id,
            $reg->competition_series_id,
            null
        )
            ->orderBy('sort_order')
            ->get();

        $result = [];
        $totalSkor = 0.0;
        $totalMaks = 0.0;

        /** @var array<int, array{id: int, nama: string, total_skor: float, categories: array<int, array{nama: string, skor: float}>}> $judgeRecap */
        $judgeRecap = [];

        foreach ($categories as $cat) {
            $subItems = [];
            $catSkor = 0.0;
            $catMaks = 0.0;
            $catJudges = [];
            $catJudgeTotals = [];

            foreach ($cat->subCategories as $sub) {
                $criteriaItems = [];
                $subSkor = 0.0;
                $subMaks = 0.0;

                foreach ($sub->criterias as $criteria) {
                    $criteriaScores = $scoresByCriteria->get($criteria->id, collect());

                    // Hitung maks dari score_options. Rentang ("0 – 25")
                    // diambil batas atasnya — lihat ScoreOptions::maxValue().
                    $maxScore = \App\Support\ScoreOptions::maxValue($criteria->score_options ?? []);
                    if ($maxScore === 0) {
                        $maxScore = 100;
                    }

                    $bobot = (float) ($criteria->weight ?? 1);
                    $judgeScores = [];
                    $criteriaSkor = 0.0;

                    foreach ($criteriaScores as $scoreRecord) {
                        $judgeId = (int) $scoreRecord->judge_id;
                        $judgeName = $scoreRecord->judge?->name ?? ('Juri #' . $judgeId);
                        $weighted = \App\Support\ScoreOptions::value($scoreRecord->score) * $bobot;

                        $criteriaSkor += $weighted;
                        $judgeScores[] = [
                            'nama' => $judgeName,
                            'skor' => round($weighted, 2),
                        ];

                        $catJudges[$judgeId] = $judgeName;
                        $catJudgeTotals[$judgeId] = ($catJudgeTotals[$judgeId] ?? 0.0) + $weighted;

                        if (! isset($judgeRecap[$judgeId])) {
                            $judgeRecap[$judgeId] = [
                                'id' => $judgeId,
                                'nama' => $judgeName,
                                'total_skor' => 0.0,
                                'categories' => [],
                            ];
                        }
                    }

                    $judgeMultiplier = max(1, $criteriaScores->count());
                    $criteriaMaks = $maxScore * $bobot * $judgeMultiplier;

                    $criteriaItems[] = [
                        'nama' => $criteria->name,
                        'skor' => round($criteriaSkor, 2),
                        'maks' => round($criteriaMaks, 2),
                        'bobot' => $bobot,
                        'judge_scores' => $judgeScores,
                    ];

                    $subSkor += $criteriaSkor;
                    $subMaks += $criteriaMaks;
                }

                $subItems[] = [
                    'nama' => $sub->name,
                    'skor' => round($subSkor, 2),
                    'maks' => round($subMaks, 2),
                    'criterias' => $criteriaItems,
                ];

                $catSkor += $subSkor;
                $catMaks += $subMaks;
            }

            foreach ($catJudgeTotals as $judgeId => $jCatSkor) {
                $judgeRecap[$judgeId]['total_skor'] += $jCatSkor;
                $judgeRecap[$judgeId]['categories'][] = [
                    'nama' => $cat->name,
                    'skor' => round($jCatSkor, 2),
                ];
            }

            $result[] = [
                'nama' => $cat->name,
                'competition_category_id' => $cat->competition_category_id !== null ? (int) $cat->competition_category_id : null,
                'judges' => array_values(array_unique(array_values($catJudges))),
                'skor' => round($catSkor, 2),
                'maks' => round($catMaks, 2),
                'persentase' => $catMaks > 0 ? round(($catSkor / $catMaks) * 100, 1) : 0,
                'sub_categories' => $subItems,
            ];

            $totalSkor += $catSkor;
            $totalMaks += $catMaks;
        }

        ksort($judgeRecap);
        $judgesPayload = array_values(array_map(fn (array $j) => [
            'id' => $j['id'],
            'nama' => $j['nama'],
            'total_skor' => round($j['total_skor'], 2),
            'categories' => $j['categories'],
        ], $judgeRecap));

        return response()->json([
            'data' => [
                'total_skor' => round($totalSkor, 2),
                'maks_skor' => round($totalMaks, 2),
                'persentase' => $totalMaks > 0 ? round(($totalSkor / $totalMaks) * 100, 1) : 0,
                'is_finalized' => true,
                'judges' => $judgesPayload,
                'categories' => $result,
            ],
        ]);
    }

    public function ranking(Request $request)
    {
        $reg = $this->getRegistration($request);

        // Cari semua peserta di kategori yang sama (dalam event yang sama — cegah bocor tenant lain)
        $allRegs = Registration::where('eventner_id', $reg->eventner_id)
            ->where('competition_category_id', $reg->competition_category_id)
            ->whereIn('status_berkas', ['confirmed', 'Terverifikasi'])
            ->pluck('id');

        // Hitung total score masing-masing
        $rankings = [];
        foreach ($allRegs as $rid) {
            $totalScore = AssessmentScore::where('registration_id', $rid)
                ->where('is_finalized', true)
                ->sum('score');

            if ($totalScore > 0) {
                $nama = Registration::find($rid)?->display_name ?? 'Unknown';
                $rankings[] = [
                    'id' => $rid,
                    'nama_sekolah' => $nama,
                    'total_skor' => (float) $totalScore,
                ];
            }
        }

        // Sort descending
        usort($rankings, fn($a, $b) => $b['total_skor'] <=> $a['total_skor']);

        // Cari posisi user
        $posisi = null;
        foreach ($rankings as $i => $r) {
            if ($r['id'] === $reg->id) {
                $posisi = $i + 1;
                $rankings[$i]['is_me'] = true;
            } else {
                $rankings[$i]['is_me'] = false;
            }
        }

        // Hanya return top 10 + highlight user
        $top10 = array_slice($rankings, 0, 10);
        $userData = collect($rankings)->firstWhere('id', $reg->id);

        return response()->json([
            'data' => [
                'posisi' => $posisi,
                'total_peserta' => count($rankings),
                'total_skor_saya' => $userData['total_skor'] ?? 0,
                'ranking' => array_values($top10),
            ],
        ]);
    }

    public function ticket(Request $request)
    {
        $reg = $this->getRegistration($request);

        return response()->json([
            'data' => [
                'nama_sekolah' => $reg->nama_sekolah,
                'display_name' => $reg->display_name,
                'label_pasukan' => $reg->label_pasukan,
                'kategori' => $reg->competitionCategory?->full_name,
                'event' => $reg->eventner->nama_event,
                'venue' => $reg->eventner->venue,
                'tanggal' => $reg->eventner->tanggal,
                'logo_event' => $reg->eventner->logo_event ? asset('storage/' . $reg->eventner->logo_event) : null,
                'magic_token' => $reg->magic_token,
                'qr_token' => $reg->qr_token,
                'status_berkas' => $reg->status_berkas,
            ],
        ]);
    }

    public function registerDeviceToken(Request $request)
    {
        $reg = $this->getRegistration($request);

        $request->validate([
            'token' => 'required|string|max:255',
            'platform' => 'nullable|string|max:20',
        ]);

        DeviceToken::upsert([
            [
                'token' => $request->token,
                'registration_id' => $reg->id,
                'platform' => $request->platform,
            ],
        ], ['token'], ['registration_id', 'platform']);

        return response()->json(['message' => 'Token device berhasil disimpan.']);
    }
}
