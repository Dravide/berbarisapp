<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\EventResource;
use App\Http\Resources\V1\ParticipantResource;
use App\Models\Eventner;
use App\Models\EventnerWaitlist;
use App\Models\Registration;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Eventner::query()
            ->where('status', 'approved')
            ->withCount(['registrations', 'waitlists'])
            ->with(['venues']);

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('nama_event', 'like', '%' . $search . '%')
                    ->orWhere('diselenggarakan_oleh', 'like', '%' . $search . '%')
                    ->orWhere('lokasi', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('lokasi')) {
            $query->where('lokasi', 'like', '%' . $request->string('lokasi')->toString() . '%');
        }

        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        if ($request->boolean('verified')) {
            $query->where('is_verified', true);
        }

        $statusFilter = $request->string('status')->toString();
        if ($statusFilter === 'coming_soon') {
            $query->comingSoon();
        } elseif ($statusFilter === 'past') {
            $query->where(function ($q) {
                $q->whereDate(\Illuminate\Support\Facades\DB::raw('COALESCE(tanggal_akhir, tanggal)'), '<', today());
            });
        } elseif ($statusFilter === 'upcoming') {
            $query->where(function ($q) {
                $q->whereNull('tanggal')
                    ->orWhereDate(\Illuminate\Support\Facades\DB::raw('COALESCE(tanggal_akhir, tanggal)'), '>=', today());
            });
        }

        $perPage = min(50, max(1, (int) $request->integer('per_page', 20)));

        $paginator = $query->orderByDesc('tanggal')->paginate($perPage);

        if ($statusFilter === 'open') {
            $paginator->setCollection(
                $paginator->getCollection()->filter(fn (Eventner $ev) => in_array($ev->registration_status, ['open', 'booking'], true))->values()
            );
        }

        return EventResource::collection($paginator);
    }

    public function show($slug)
    {
        $event = Eventner::where('slug', $slug)
            ->where('status', 'approved')
            ->withCount(['registrations', 'waitlists'])
            ->with([
                'venues',
                'competitionCategories' => function ($q) {
                    $q->whereNotNull('parent_id')
                        ->with(['parent', 'gelombang', 'venue'])
                        ->withCount('registrations')
                        ->orderBy('sort_order');
                },
                'documents' => fn ($q) => $q->orderBy('sort_order')->orderBy('id'),
                'rundowns' => fn ($q) => $q->with('sourceCategory.parent')->orderBy('sort_order')->orderBy('start_time'),
                'judges',
                'faqs' => fn ($q) => $q->orderBy('sort_order'),
                'sponsors' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')->latest(),
                'tenants' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')->latest(),
                'galleries' => fn ($q) => $q->orderBy('sort_order')->latest(),
            ])
            ->firstOrFail();

        return new EventResource($event);
    }

    public function storeWaitlist($slug, Request $request)
    {
        $event = Eventner::where('slug', $slug)
            ->where('status', 'approved')
            ->firstOrFail();

        if (! $event->isComingSoonActive() || ! $event->coming_soon_waitlist_enabled) {
            return response()->json([
                'message' => 'Daftar pengingat tidak aktif untuk event ini.',
            ], 422);
        }

        $isLockMode = ($event->coming_soon_mode ?: 'teaser') === 'lock';

        $validated = $request->validate([
            'school_name' => $isLockMode ? 'nullable|string|max:180' : 'required|string|max:180',
            'whatsapp' => 'required|string|min:9|max:30',
            'category_interest' => 'nullable|string|max:120',
        ]);

        $normalizedWa = EventnerWaitlist::normalizeWhatsapp($validated['whatsapp']);
        if (strlen($normalizedWa) < 10 || strlen($normalizedWa) > 16) {
            return response()->json([
                'message' => 'Format nomor WhatsApp tidak valid.',
                'errors' => ['whatsapp' => ['Format nomor WhatsApp tidak valid.']],
            ], 422);
        }

        $existing = EventnerWaitlist::where('eventner_id', $event->id)
            ->where('whatsapp', $normalizedWa)
            ->first();

        if ($existing) {
            $existing->update([
                'school_name' => ! empty($validated['school_name']) ? strip_tags($validated['school_name']) : $existing->school_name,
                'category_interest' => ! empty($validated['category_interest']) ? strip_tags($validated['category_interest']) : $existing->category_interest,
            ]);

            return response()->json([
                'message' => 'Nomor WhatsApp Anda sudah terdaftar di daftar pengingat event ini.',
                'already_registered' => true,
                'waitlists_count' => $event->waitlists()->count(),
                'data' => [
                    'id' => $existing->id,
                    'school_name' => $existing->school_name,
                    'whatsapp' => $existing->whatsapp,
                    'category_interest' => $existing->category_interest,
                ],
            ], 200);
        }

        $waitlist = EventnerWaitlist::create([
            'eventner_id' => $event->id,
            'school_name' => ! empty($validated['school_name']) ? strip_tags($validated['school_name']) : null,
            'whatsapp' => $normalizedWa,
            'category_interest' => ! empty($validated['category_interest']) ? strip_tags($validated['category_interest']) : null,
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'message' => 'Pengingat berhasil disimpan! Panitia akan mengabari saat pendaftaran dibuka.',
            'already_registered' => false,
            'waitlists_count' => $event->waitlists()->count(),
            'data' => [
                'id' => $waitlist->id,
                'school_name' => $waitlist->school_name,
                'whatsapp' => $waitlist->whatsapp,
                'category_interest' => $waitlist->category_interest,
            ],
        ], 201);
    }

    public function categories($slug)
    {
        $event = Eventner::where('slug', $slug)
            ->where('status', 'approved')
            ->firstOrFail();

        $categories = $event->competitionCategories()
            ->whereNotNull('parent_id')
            ->with('parent', 'gelombang')
            ->withCount('registrations')
            ->orderBy('sort_order')
            ->get()
            // Bentuk lama dipertahankan apa adanya (klien lama membaca
            // `registration_fee`), lalu ditambahi angka yang benar-benar
            // ditagih hari ini beserta daftar gelombangnya.
            ->map(function ($c) {
                return array_merge($c->toArray(), [
                    'fee_saat_ini' => $c->biayaPada(),
                    'fee_terendah' => $c->biayaTerendah(),
                    'fee_waves' => $c->gelombang->map(fn ($g) => [
                        'name' => $g->name,
                        'starts_on' => $g->starts_on->toDateString(),
                        'ends_on' => $g->ends_on->toDateString(),
                        'amount' => (float) $g->amount,
                    ])->values(),
                ]);
            });

        return response()->json(['data' => $categories]);
    }

    public function participants($slug, Request $request)
    {
        $event = Eventner::where('slug', $slug)
            ->where('status', 'approved')
            ->firstOrFail();

        $query = Registration::where('eventner_id', $event->id)
            // tampilkan semua status — dari booking sampai terverifikasi
            ->withSum(['voteTransactions as total_votes' => function ($q) {
                $q->where('status', 'PAID');
            }], 'votes_earned')
            ->with(['competitionCategory', 'participants']);

        if ($request->category_id) {
            $query->where('competition_category_id', $request->category_id);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_sekolah', 'like', '%' . $request->search . '%')
                    ->orWhere('nama_pelatih', 'like', '%' . $request->search . '%');
            });
        }

        $participants = $query->orderByDesc('total_votes')->get();

        return ParticipantResource::collection($participants);
    }
}
