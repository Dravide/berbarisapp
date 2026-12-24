<?php

namespace App\Livewire\Eventner\Barrack;

use App\Livewire\Concerns\MelaporKePengguna;
use App\Models\CompetitionCategory;
use App\Models\EventnerBarrack;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    use MelaporKePengguna;

    // Navigation & filters
    public string $activeTab = 'all'; // all | unassigned
    public string $viewMode = 'grid'; // grid | table
    public string $buildingFilter = '';
    public string $statusFilter = ''; // '' | avail | full
    public string $categoryFilter = '';
    public string $search = '';

    // Add / Edit Barak modal
    public bool $showBarakModal = false;
    public ?int $editBarakId = null;
    public string $name = '';
    public string $building = '';
    public string $floor = '';
    public int $capacity_teams = 3;
    public string $competition_category_id = '';
    public string $pic_name = '';
    public string $pic_phone = '';
    public string $notes = '';

    // Default capacity settings modal
    public bool $showSettingsModal = false;
    public int $defaultCapacity = 3;
    public bool $applyDefaultToExisting = false;

    // Bulk create modal
    public bool $showBulkModal = false;
    public string $bulkPrefix = 'Ruang Kelas';
    public int $bulkStart = 1;
    public int $bulkCount = 5;
    public string $bulkBuilding = '';
    public string $bulkFloor = '';
    public int $bulkCapacity = 3;
    public string $bulkCategoryId = '';
    public string $bulkNotes = '';

    // Auto-assign modal
    public bool $showAutoModal = false;
    public string $autoMode = 'unassigned'; // unassigned | reset
    public bool $autoGroupSameSchool = true;
    public bool $autoSeparateByCategory = true;
    public bool $autoOrderByDraw = false;

    public function mount(): void
    {
        $eventner = Auth::user()->eventner;
        if (! $eventner) {
            abort(403);
        }

        $this->defaultCapacity = max(1, (int) ($eventner->barrack_default_capacity ?? 3));
        $this->capacity_teams = $this->defaultCapacity;
        $this->bulkCapacity = $this->defaultCapacity;
    }

    // ── Tambah / Edit Barak ────────────────────────────────────────────

    public function openBarakModal(?int $id = null): void
    {
        $this->resetBarakForm();
        $eventner = Auth::user()->eventner;

        if ($id) {
            $barak = EventnerBarrack::where('eventner_id', $eventner->id)->findOrFail($id);
            $this->editBarakId = $barak->id;
            $this->name = $barak->name;
            $this->building = (string) ($barak->building ?? '');
            $this->floor = (string) ($barak->floor ?? '');
            $this->capacity_teams = (int) $barak->capacity_teams;
            $this->competition_category_id = $barak->competition_category_id ? (string) $barak->competition_category_id : '';
            $this->pic_name = (string) ($barak->pic_name ?? '');
            $this->pic_phone = (string) ($barak->pic_phone ?? '');
            $this->notes = (string) ($barak->notes ?? '');
        } else {
            $this->capacity_teams = max(1, (int) ($eventner->barrack_default_capacity ?? 3));
        }

        $this->showBarakModal = true;
    }

    public function closeBarakModal(): void
    {
        $this->showBarakModal = false;
        $this->resetBarakForm();
    }

    private function resetBarakForm(): void
    {
        $this->reset([
            'editBarakId',
            'name',
            'building',
            'floor',
            'competition_category_id',
            'pic_name',
            'pic_phone',
            'notes',
        ]);
        $this->capacity_teams = $this->defaultCapacity;
        $this->resetErrorBag();
    }

    public function saveBarak(): void
    {
        $eventner = Auth::user()->eventner;

        $this->validate([
            'name' => 'required|string|max:120',
            'building' => 'nullable|string|max:120',
            'floor' => 'nullable|string|max:60',
            'capacity_teams' => 'required|integer|min:1|max:50',
            'competition_category_id' => [
                'nullable',
                Rule::exists('competition_categories', 'id')->where('eventner_id', $eventner->id),
            ],
            'pic_name' => 'nullable|string|max:120',
            'pic_phone' => 'nullable|string|max:30',
            'notes' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Nama barak wajib diisi.',
            'capacity_teams.min' => 'Kapasitas minimal 1 pasukan.',
        ]);

        $payload = [
            'name' => strip_tags(trim($this->name)),
            'building' => trim($this->building) !== '' ? strip_tags(trim($this->building)) : null,
            'floor' => trim($this->floor) !== '' ? strip_tags(trim($this->floor)) : null,
            'capacity_teams' => (int) $this->capacity_teams,
            'competition_category_id' => $this->competition_category_id !== '' ? (int) $this->competition_category_id : null,
            'pic_name' => trim($this->pic_name) !== '' ? strip_tags(trim($this->pic_name)) : null,
            'pic_phone' => trim($this->pic_phone) !== '' ? strip_tags(trim($this->pic_phone)) : null,
            'notes' => trim($this->notes) !== '' ? strip_tags(trim($this->notes)) : null,
        ];

        if ($this->editBarakId) {
            $barak = EventnerBarrack::where('eventner_id', $eventner->id)->findOrFail($this->editBarakId);
            $terisi = $barak->registrations()->count();

            if ($payload['capacity_teams'] < $terisi) {
                $this->addError('capacity_teams', "Kapasitas tidak boleh kurang dari penghuni saat ini ({$terisi} pasukan).");
                return;
            }

            $barak->update($payload);
            $this->toast("Barak \"{$barak->name}\" berhasil diperbarui.");
        } else {
            $maxOrder = EventnerBarrack::where('eventner_id', $eventner->id)->max('sort_order') ?? -1;

            EventnerBarrack::create(array_merge($payload, [
                'eventner_id' => $eventner->id,
                'sort_order' => $maxOrder + 1,
            ]));

            $this->toast("Barak \"{$payload['name']}\" berhasil ditambahkan.");
        }

        $this->closeBarakModal();
    }

    public function deleteBarak(int $id): void
    {
        $eventner = Auth::user()->eventner;
        $barak = EventnerBarrack::where('eventner_id', $eventner->id)->findOrFail($id);
        $nama = $barak->name;
        $terisi = $barak->registrations()->count();

        // FK barrack_id memakai nullOnDelete(), jadi penghuni otomatis kembali
        // ke daftar "Belum Dapat Barak" tanpa menghapus data peserta.
        $barak->delete();

        $msg = $terisi > 0
            ? "Barak \"{$nama}\" dihapus. {$terisi} pasukan dikembalikan ke daftar Belum Dapat Barak."
            : "Barak \"{$nama}\" dihapus.";
        $this->toast($msg);
    }

    // ── Pengaturan Kapasitas Bawaan ────────────────────────────────────

    public function openSettingsModal(): void
    {
        $eventner = Auth::user()->eventner;
        $this->defaultCapacity = max(1, (int) ($eventner->barrack_default_capacity ?? 3));
        $this->applyDefaultToExisting = false;
        $this->resetErrorBag();
        $this->showSettingsModal = true;
    }

    public function closeSettingsModal(): void
    {
        $this->showSettingsModal = false;
    }

    public function saveSettings(): void
    {
        $eventner = Auth::user()->eventner;

        $this->validate([
            'defaultCapacity' => 'required|integer|min:1|max:50',
        ]);

        $cap = (int) $this->defaultCapacity;

        DB::transaction(function () use ($eventner, $cap) {
            $eventner->update(['barrack_default_capacity' => $cap]);

            if ($this->applyDefaultToExisting) {
                $barracks = EventnerBarrack::where('eventner_id', $eventner->id)
                    ->withCount('registrations')
                    ->get();

                foreach ($barracks as $barak) {
                    $barak->update([
                        'capacity_teams' => max($cap, (int) $barak->registrations_count),
                    ]);
                }
            }
        });

        $this->capacity_teams = $cap;
        $this->bulkCapacity = $cap;
        $this->closeSettingsModal();
        $this->toast("Kapasitas bawaan barak diatur ke {$cap} pasukan.");
    }

    // ── Buat Barak Massal ──────────────────────────────────────────────

    public function openBulkModal(): void
    {
        $eventner = Auth::user()->eventner;
        $this->bulkPrefix = 'Ruang Kelas';
        $this->bulkStart = 1;
        $this->bulkCount = 5;
        $this->bulkBuilding = '';
        $this->bulkFloor = '';
        $this->bulkCapacity = max(1, (int) ($eventner->barrack_default_capacity ?? 3));
        $this->bulkCategoryId = '';
        $this->bulkNotes = '';
        $this->resetErrorBag();
        $this->showBulkModal = true;
    }

    public function closeBulkModal(): void
    {
        $this->showBulkModal = false;
    }

    public function createBulkBaraks(): void
    {
        $eventner = Auth::user()->eventner;

        $this->validate([
            'bulkPrefix' => 'required|string|max:80',
            'bulkStart' => 'required|integer|min:1|max:999',
            'bulkCount' => 'required|integer|min:1|max:50',
            'bulkBuilding' => 'nullable|string|max:120',
            'bulkFloor' => 'nullable|string|max:60',
            'bulkCapacity' => 'required|integer|min:1|max:50',
            'bulkCategoryId' => [
                'nullable',
                Rule::exists('competition_categories', 'id')->where('eventner_id', $eventner->id),
            ],
            'bulkNotes' => 'nullable|string|max:500',
        ]);

        $prefix = strip_tags(trim($this->bulkPrefix));
        $building = trim($this->bulkBuilding) !== '' ? strip_tags(trim($this->bulkBuilding)) : null;
        $floor = trim($this->bulkFloor) !== '' ? strip_tags(trim($this->bulkFloor)) : null;
        $notes = trim($this->bulkNotes) !== '' ? strip_tags(trim($this->bulkNotes)) : null;
        $catId = $this->bulkCategoryId !== '' ? (int) $this->bulkCategoryId : null;

        DB::transaction(function () use ($eventner, $prefix, $building, $floor, $notes, $catId) {
            $maxOrder = EventnerBarrack::where('eventner_id', $eventner->id)->max('sort_order') ?? -1;

            for ($i = 0; $i < $this->bulkCount; $i++) {
                $num = $this->bulkStart + $i;
                EventnerBarrack::create([
                    'eventner_id' => $eventner->id,
                    'competition_category_id' => $catId,
                    'name' => "{$prefix} {$num}",
                    'building' => $building,
                    'floor' => $floor,
                    'capacity_teams' => (int) $this->bulkCapacity,
                    'notes' => $notes,
                    'sort_order' => $maxOrder + 1 + $i,
                ]);
            }
        });

        $count = $this->bulkCount;
        $this->closeBulkModal();
        $this->toast("{$count} barak baru berhasil dibuat.");
    }

    // ── Penempatan Peserta (Manual & Otomatis) ─────────────────────────

    public function assignRegistration(int $registrationId, $barrackId): void
    {
        $eventner = Auth::user()->eventner;

        $reg = Registration::where('eventner_id', $eventner->id)->findOrFail($registrationId);

        if ($barrackId === '' || $barrackId === null) {
            $reg->update(['barrack_id' => null]);
            $this->toast("{$reg->display_name} dilepas dari barak.");
            return;
        }

        $barak = EventnerBarrack::where('eventner_id', $eventner->id)
            ->withCount('registrations')
            ->findOrFail((int) $barrackId);

        if ((int) $reg->barrack_id === $barak->id) {
            return;
        }

        if ($barak->competition_category_id && (int) $barak->competition_category_id !== (int) $reg->competition_category_id) {
            $this->gagal("Barak \"{$barak->name}\" dikhususkan untuk kategori {$barak->competitionCategory?->full_name}.");
            return;
        }

        if ($barak->registrations_count >= $barak->capacity_teams) {
            $this->gagal("Barak \"{$barak->name}\" sudah penuh ({$barak->registrations_count}/{$barak->capacity_teams} pasukan).");
            return;
        }

        $reg->update(['barrack_id' => $barak->id]);
        $this->toast("{$reg->display_name} ditempatkan ke {$barak->name}.");
    }

    public function unassignRegistration(int $registrationId): void
    {
        $this->assignRegistration($registrationId, null);
    }

    public function openAutoModal(): void
    {
        $this->autoMode = 'unassigned';
        $this->autoGroupSameSchool = true;
        $this->autoSeparateByCategory = true;
        $this->autoOrderByDraw = false;
        $this->showAutoModal = true;
    }

    public function closeAutoModal(): void
    {
        $this->showAutoModal = false;
    }

    public function runAutoAssign(): void
    {
        $eventner = Auth::user()->eventner;
        $placed = 0;

        DB::transaction(function () use ($eventner, &$placed) {
            if ($this->autoMode === 'reset') {
                Registration::where('eventner_id', $eventner->id)
                    ->whereNotNull('barrack_id')
                    ->update(['barrack_id' => null]);
            }

            $barracks = EventnerBarrack::where('eventner_id', $eventner->id)
                ->with(['registrations' => fn ($q) => $q->select('id', 'barrack_id', 'competition_category_id')])
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            if ($barracks->isEmpty()) {
                return;
            }

            $pendingQuery = Registration::where('eventner_id', $eventner->id)
                ->whereNull('barrack_id');

            if ($this->autoOrderByDraw) {
                $pendingQuery->orderByRaw('COALESCE(urutan_tampil, 999999)')->orderBy('nama_sekolah');
            } else {
                $pendingQuery->orderBy('competition_category_id')->orderBy('nama_sekolah')->orderBy('id');
            }

            $pending = $pendingQuery->get();
            if ($pending->isEmpty()) {
                return;
            }

            // Lacak sisa slot & kategori yang sedang menempati tiap barak
            $slots = [];
            $barakCategories = [];
            foreach ($barracks as $b) {
                $slots[$b->id] = max(0, (int) $b->capacity_teams - $b->registrations->count());
                $barakCategories[$b->id] = $b->competition_category_id
                    ? [(int) $b->competition_category_id]
                    : $b->registrations->pluck('competition_category_id')->map(fn ($id) => (int) $id)->unique()->values()->all();
            }

            // Kelompokkan peserta: per sekolah (NPSN / nama) bila diaktifkan
            $groups = $this->autoGroupSameSchool
                ? $pending->groupBy(function (Registration $r) {
                    $schoolKey = filled($r->npsn)
                        ? 'NPSN:' . mb_strtoupper(trim((string) $r->npsn))
                        : 'NAME:' . mb_strtoupper(trim((string) $r->nama_sekolah));
                    return $this->autoSeparateByCategory
                        ? $r->competition_category_id . '|' . $schoolKey
                        : $schoolKey;
                })->values()
                : $pending->map(fn ($r) => collect([$r]));

            foreach ($groups as $teamGroup) {
                $need = $teamGroup->count();
                $groupCatId = (int) $teamGroup->first()->competition_category_id;

                // 1. Cari 1 barak yang cukup menampung seluruh pasukan sekolah ini sekaligus
                $bestBarak = $barracks->first(function (EventnerBarrack $b) use ($slots, $barakCategories, $need, $groupCatId) {
                    if ($slots[$b->id] < $need) {
                        return false;
                    }
                    if ($b->competition_category_id && (int) $b->competition_category_id !== $groupCatId) {
                        return false;
                    }
                    if ($this->autoSeparateByCategory && ! empty($barakCategories[$b->id]) && ! in_array($groupCatId, $barakCategories[$b->id], true)) {
                        return false;
                    }
                    return true;
                });

                if ($bestBarak) {
                    Registration::whereIn('id', $teamGroup->pluck('id')->all())
                        ->update(['barrack_id' => $bestBarak->id]);
                    $slots[$bestBarak->id] -= $need;
                    if (! in_array($groupCatId, $barakCategories[$bestBarak->id], true)) {
                        $barakCategories[$bestBarak->id][] = $groupCatId;
                    }
                    $placed += $need;
                    continue;
                }

                // 2. Fallback: pecah per pasukan jika tidak ada 1 barak yang cukup menampung semuanya
                foreach ($teamGroup as $reg) {
                    $regCatId = (int) $reg->competition_category_id;
                    $target = $barracks->first(function (EventnerBarrack $b) use ($slots, $barakCategories, $regCatId) {
                        if ($slots[$b->id] < 1) {
                            return false;
                        }
                        if ($b->competition_category_id && (int) $b->competition_category_id !== $regCatId) {
                            return false;
                        }
                        if ($this->autoSeparateByCategory && ! empty($barakCategories[$b->id]) && ! in_array($regCatId, $barakCategories[$b->id], true)) {
                            return false;
                        }
                        return true;
                    });

                    // Jika opsi pisah kategori terlalu ketat dan tidak ada barak kosong, izinkan gabung ke barak umum yang tersedia
                    if (! $target && $this->autoSeparateByCategory) {
                        $target = $barracks->first(function (EventnerBarrack $b) use ($slots, $regCatId) {
                            if ($slots[$b->id] < 1) {
                                return false;
                            }
                            return ! $b->competition_category_id || (int) $b->competition_category_id === $regCatId;
                        });
                    }

                    if (! $target) {
                        continue;
                    }

                    $reg->update(['barrack_id' => $target->id]);
                    $slots[$target->id]--;
                    if (! in_array($regCatId, $barakCategories[$target->id], true)) {
                        $barakCategories[$target->id][] = $regCatId;
                    }
                    $placed++;
                }
            }
        });

        $this->closeAutoModal();

        if ($placed > 0) {
            $this->toast("Pembagian otomatis selesai: {$placed} pasukan berhasil ditempatkan.");
        } else {
            $this->gagal('Tidak ada pasukan yang dapat ditempatkan. Pastikan barak tersedia dan kapasitas masih cukup.');
        }
    }

    public function render()
    {
        $eventner = Auth::user()->eventner;

        $allBarracks = EventnerBarrack::where('eventner_id', $eventner->id)
            ->with([
                'competitionCategory.parent',
                'registrations' => fn ($q) => $q
                    ->with(['competitionCategory.parent'])
                    ->withCount('participants')
                    ->orderBy('nama_sekolah'),
            ])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $allActiveRegs = Registration::where('eventner_id', $eventner->id)
            ->with(['competitionCategory.parent'])
            ->withCount('participants')
            ->orderBy('nama_sekolah')
            ->get();

        $unassignedRegs = $allActiveRegs->whereNull('barrack_id')->values();
        $assignedCount = $allActiveRegs->whereNotNull('barrack_id')->count();

        $buildings = $allBarracks->pluck('building')
            ->filter(fn ($b) => filled($b))
            ->unique()
            ->sort()
            ->values();

        $categories = CompetitionCategory::where('eventner_id', $eventner->id)
            ->selectable()
            ->with('parent')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $needle = mb_strtolower(trim($this->search));

        $filteredBarracks = $allBarracks->filter(function (EventnerBarrack $b) use ($needle) {
            $used = $b->registrations->count();
            $isFull = $used >= $b->capacity_teams;

            if ($this->buildingFilter !== '' && (string) $b->building !== $this->buildingFilter) {
                return false;
            }
            if ($this->statusFilter === 'full' && ! $isFull) {
                return false;
            }
            if ($this->statusFilter === 'avail' && $isFull) {
                return false;
            }
            if ($this->categoryFilter !== '') {
                $catId = (int) $this->categoryFilter;
                $matchCat = (int) $b->competition_category_id === $catId
                    || $b->registrations->contains(fn ($r) => (int) $r->competition_category_id === $catId);
                if (! $matchCat) {
                    return false;
                }
            }
            if ($needle !== '') {
                $inBarak = str_contains(mb_strtolower($b->name), $needle)
                    || str_contains(mb_strtolower((string) $b->building), $needle)
                    || str_contains(mb_strtolower((string) $b->pic_name), $needle);
                $inOcc = $b->registrations->contains(fn ($r) => str_contains(mb_strtolower($r->display_name), $needle));
                if (! $inBarak && ! $inOcc) {
                    return false;
                }
            }
            return true;
        })->values();

        $filteredUnassigned = $unassignedRegs->filter(function (Registration $r) use ($needle) {
            if ($this->categoryFilter !== '' && (int) $r->competition_category_id !== (int) $this->categoryFilter) {
                return false;
            }
            if ($needle !== '') {
                return str_contains(mb_strtolower($r->display_name), $needle)
                    || str_contains(mb_strtolower((string) $r->npsn), $needle);
            }
            return true;
        })->values();

        $availableBarracks = $allBarracks->filter(fn ($b) => $b->registrations->count() < $b->capacity_teams)->values();

        $summary = [
            'total_barracks' => $allBarracks->count(),
            'total_capacity' => $allBarracks->sum('capacity_teams'),
            'assigned' => $assignedCount,
            'unassigned' => $unassignedRegs->count(),
        ];

        return view('livewire.eventner.barrack.index', [
            'barracks' => $filteredBarracks,
            'unassignedRegs' => $filteredUnassigned,
            'availableBarracks' => $availableBarracks,
            'buildings' => $buildings,
            'categories' => $categories,
            'summary' => $summary,
        ])->title('Barak Peserta - ' . app_name());
    }
}
