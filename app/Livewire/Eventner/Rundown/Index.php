<?php

namespace App\Livewire\Eventner\Rundown;

use App\Models\EventRundown;
use App\Models\Registration;
use App\Traits\FeatureGatedComponent;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    use FeatureGatedComponent;

    protected string $requiredFeature = 'rundown';

    public $eventner;
    public $categories = [];

    // Filter lokasi / lapangan
    public string $activeLocation = '';

    // CRUD manual state
    public $title = '';
    public $location = '';
    public $description = '';
    public $startTime = '';
    public $endTime = '';
    public $editingId = null;

    // Generate dari undian state
    public $importCategoryId = '';
    public $importLocation = '';
    public $importStartTime = '08:00';
    public $importDefaultDuration = 10;

    // Durasi per pasukan (edit inline)
    public $durations = [];

    // Sisipkan istirahat di tengah rundown
    public int $breakDuration = 30;
    public string $breakTitle = 'Istirahat / ISHOMA';

    public function mount()
    {
        $this->bootFeatureGate();
        $this->eventner = Auth::user()->eventner;

        if (!$this->eventner) {
            abort(403, 'Anda belum memiliki data Event terdaftar.');
        }

        $this->categories = $this->eventner->competitionCategories()
            ->whereNotNull('parent_id')
            ->with('parent')
            ->get()
            ->toArray();
    }

    public function selectLocation(string $loc = ''): void
    {
        $this->activeLocation = $loc;
        if ($loc !== '') {
            $this->location = $loc;
            $this->importLocation = $loc;
        }
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'location' => 'nullable|string|max:80',
            'startTime' => 'required|date_format:H:i',
            'endTime' => 'nullable|date_format:H:i|after:startTime',
            'description' => 'nullable|string|max:2000',
        ], [
            'title.required' => 'Judul item wajib diisi.',
            'startTime.required' => 'Jam mulai wajib diisi.',
            'startTime.date_format' => 'Format jam mulai harus HH:MM (contoh: 08:00).',
            'endTime.date_format' => 'Format jam selesai harus HH:MM (contoh: 08:30).',
            'endTime.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        $cleanLocation = trim((string) $this->location) !== '' ? strip_tags(trim((string) $this->location)) : null;

        if ($this->editingId) {
            $item = EventRundown::where('eventner_id', $this->eventner->id)->findOrFail($this->editingId);
            $item->update([
                'title' => strip_tags($this->title),
                'location' => $cleanLocation,
                'description' => $this->description ? strip_tags($this->description) : null,
                'start_time' => $this->startTime,
                'end_time' => $this->endTime ?: null,
            ]);
            $this->recomputeLocationChain($cleanLocation);
            session()->flash('success', 'Item rundown berhasil diperbarui.');
        } else {
            EventRundown::create([
                'eventner_id' => $this->eventner->id,
                'title' => strip_tags($this->title),
                'location' => $cleanLocation,
                'description' => $this->description ? strip_tags($this->description) : null,
                'start_time' => $this->startTime,
                'end_time' => $this->endTime ?: null,
                'sort_order' => EventRundown::where('eventner_id', $this->eventner->id)->max('sort_order') + 1,
            ]);
            session()->flash('success', 'Item rundown berhasil ditambahkan.');
        }

        $this->reset(['title', 'description', 'startTime', 'endTime', 'editingId']);
        $this->location = $this->activeLocation;
    }

    public function edit($id)
    {
        $item = EventRundown::where('eventner_id', $this->eventner->id)->findOrFail($id);
        $this->editingId = $item->id;
        $this->title = $item->title;
        $this->location = $item->location ?? '';
        $this->description = $item->description ?? '';
        $this->startTime = $item->start_time?->format('H:i');
        $this->endTime = $item->end_time?->format('H:i');
    }

    public function delete($id)
    {
        $item = EventRundown::where('eventner_id', $this->eventner->id)->findOrFail($id);
        $loc = $item->location;
        $item->delete();
        $this->recomputeLocationChain($loc);
        session()->flash('success', 'Item rundown dihapus dan jadwal disesuaikan ulang.');
    }

    public function insertBreakAfter(int $afterId): void
    {
        $minutes = max(1, min(300, (int) $this->breakDuration));
        $title = trim(strip_tags($this->breakTitle)) ?: 'Istirahat / ISHOMA';

        $afterItem = EventRundown::where('eventner_id', $this->eventner->id)->findOrFail($afterId);
        $loc = $afterItem->location;

        // Geser sort_order semua item setelahnya (+1) agar istirahat masuk tepat di tengah
        EventRundown::where('eventner_id', $this->eventner->id)
            ->where('sort_order', '>', $afterItem->sort_order)
            ->increment('sort_order');

        $startStr = ($afterItem->end_time ?? $afterItem->start_time)->format('H:i');
        $start = Carbon::createFromFormat('H:i', $startStr);
        $end = $start->copy()->addMinutes($minutes);

        EventRundown::create([
            'eventner_id' => $this->eventner->id,
            'title' => $title,
            'location' => $loc,
            'description' => "Jeda {$minutes} menit — rundown di bawah otomatis bergeser",
            'start_time' => $start->format('H:i'),
            'end_time' => $end->format('H:i'),
            'duration_minutes' => $minutes,
            'sort_order' => $afterItem->sort_order + 1,
        ]);

        $this->recomputeLocationChain($loc);
        session()->flash('success', "{$title} ({$minutes} menit) disisipkan setelah {$afterItem->title}. Jam berikutnya otomatis bergeser.");
    }

    public function moveUp($id)
    {
        $this->swapSort($id, 'up');
    }

    public function moveDown($id)
    {
        $this->swapSort($id, 'down');
    }

    private function swapSort($id, $direction)
    {
        $item = EventRundown::where('eventner_id', $this->eventner->id)->findOrFail($id);
        $all = EventRundown::where('eventner_id', $this->eventner->id)
            ->when($this->activeLocation !== '', fn ($q) => $q->where('location', $this->activeLocation))
            ->orderBy('sort_order')
            ->get();
        $index = $all->search(fn ($r) => $r->id === $item->id);

        $targetIndex = $direction === 'up' ? $index - 1 : $index + 1;
        if ($targetIndex < 0 || $targetIndex >= $all->count()) {
            return;
        }

        $neighbor = $all[$targetIndex];

        $itemOrder = $item->sort_order;
        $item->update(['sort_order' => $neighbor->sort_order]);
        $neighbor->update(['sort_order' => $itemOrder]);

        $this->recomputeLocationChain($item->location);
    }

    public function generateFromDrawing()
    {
        $this->validate([
            'importCategoryId' => 'required|exists:competition_categories,id',
            'importStartTime' => 'required|date_format:H:i',
            'importDefaultDuration' => 'required|integer|min:1|max:600',
        ], [
            'importCategoryId.required' => 'Pilih kategori lomba terlebih dahulu.',
            'importStartTime.required' => 'Jam mulai wajib diisi.',
            'importDefaultDuration.required' => 'Durasi default wajib diisi.',
            'importDefaultDuration.min' => 'Durasi minimal 1 menit.',
        ]);

        // Pastikan kategori milik eventner ini
        $category = collect($this->categories)->firstWhere('id', $this->importCategoryId);
        if (!$category) {
            $this->addError('importCategoryId', 'Kategori tidak valid.');
            return;
        }

        $drawn = Registration::where('eventner_id', $this->eventner->id)
            ->where('competition_category_id', $this->importCategoryId)
            ->whereNotNull('urutan_tampil')
            ->orderBy('urutan_tampil')
            ->get();

        if ($drawn->isEmpty()) {
            $this->addError('importCategoryId', 'Belum ada hasil undian (urutan tampil) untuk kategori ini.');
            return;
        }

        $cleanImportLoc = trim((string) $this->importLocation) !== '' ? strip_tags(trim((string) $this->importLocation)) : null;

        // Hapus item generate lama dari kategori & lokasi yang sama
        EventRundown::where('eventner_id', $this->eventner->id)
            ->where('source_category_id', $this->importCategoryId)
            ->when($cleanImportLoc !== null, fn ($q) => $q->where('location', $cleanImportLoc), fn ($q) => $q->whereNull('location'))
            ->delete();

        $sort = EventRundown::where('eventner_id', $this->eventner->id)->max('sort_order') ?? 0;
        $cursor = Carbon::createFromFormat('H:i', $this->importStartTime);
        $duration = (int) $this->importDefaultDuration;
        $categoryName = !empty($category['parent']) ? $category['parent']['name'] . ' — ' . $category['name'] : $category['name'];

        foreach ($drawn as $reg) {
            $label = $reg->label_pasukan ? " (Pasukan {$reg->label_pasukan})" : '';
            EventRundown::create([
                'eventner_id' => $this->eventner->id,
                'title' => "{$categoryName} — Urutan {$reg->urutan_tampil} — {$reg->nama_sekolah}{$label}",
                'location' => $cleanImportLoc,
                'start_time' => $cursor->format('H:i'),
                'end_time' => $cursor->copy()->addMinutes($duration)->format('H:i'),
                'duration_minutes' => $duration,
                'sort_order' => ++$sort,
                'source_category_id' => $this->importCategoryId,
                'source_registration_id' => $reg->id,
            ]);
            $cursor->addMinutes($duration);
        }

        if ($cleanImportLoc) {
            $this->activeLocation = $cleanImportLoc;
        }

        session()->flash('success', "Rundown berhasil dibuat dari undian kategori ini ({$drawn->count()} pasukan, {$duration} menit per pasukan)" . ($cleanImportLoc ? " di {$cleanImportLoc}" : '') . '.');
    }

    public function updateDuration($id)
    {
        $minutes = (int) ($this->durations[$id] ?? 0);

        $this->validate([
            'durations.' . $id => 'required|integer|min:1|max:600',
        ], [
            'durations.' . $id . '.required' => 'Durasi wajib diisi.',
            'durations.' . $id . '.min' => 'Durasi minimal 1 menit.',
        ]);

        $item = EventRundown::where('eventner_id', $this->eventner->id)->findOrFail($id);

        if (!$item->source_category_id) {
            return; // item manual tidak pakai durasi
        }

        $item->update(['duration_minutes' => $minutes]);
        $this->recomputeLocationChain($item->location);
    }

    /**
     * Recompute jam berantai per lokasi:
     * - Item manual (seperti Istirahat/ISHOMA) di tengah rundown membelah jadwal
     *   dan menggeser jam pasukan-pasukan setelahnya secara otomatis.
     */
    private function recomputeLocationChain(?string $location = null)
    {
        $items = EventRundown::where('eventner_id', $this->eventner->id)
            ->when($location !== null, fn ($q) => $q->where('location', $location), fn ($q) => $q->whereNull('location'))
            ->orderBy('sort_order')
            ->get();

        $cursor = null;
        foreach ($items as $item) {
            if (!$item->source_category_id) {
                // Item manual (misal Istirahat): jika punya durasi/jam, geser mengikuti cursor jika berada di tengah
                if ($cursor !== null) {
                    $manualDur = $item->duration_minutes
                        ?: ($item->end_time ? $item->start_time->diffInMinutes($item->end_time) : 0);

                    if ($manualDur > 0) {
                        $newEnd = $cursor->copy()->addMinutes($manualDur);
                        $item->update([
                            'start_time' => $cursor->format('H:i'),
                            'end_time' => $newEnd->format('H:i'),
                        ]);
                        $cursor = $newEnd;
                        continue;
                    }
                }

                // Fallback: kalau manual item tidak punya durasi, pakai end_time-nya sebagai titik lanjut
                if ($item->end_time) {
                    $endCarbon = Carbon::createFromFormat('H:i', $item->end_time->format('H:i'));
                    if ($cursor === null || $endCarbon->gt($cursor)) {
                        $cursor = $endCarbon;
                    }
                }
                continue;
            }

            if ($cursor === null) {
                $cursor = Carbon::createFromFormat('H:i', $item->start_time->format('H:i'));
            }

            $duration = $item->duration_minutes ?: $this->importDefaultDuration;
            $item->update([
                'start_time' => $cursor->format('H:i'),
                'end_time' => $cursor->copy()->addMinutes($duration)->format('H:i'),
            ]);
            $cursor->addMinutes($duration);
        }
    }

    public function render()
    {
        $allItems = EventRundown::with('sourceCategory.parent')
            ->where('eventner_id', $this->eventner->id)
            ->orderBy('sort_order')
            ->get();

        $locations = collect(['Lapang A', 'Lapang B'])
            ->merge($allItems->pluck('location')->filter())
            ->unique()
            ->values();

        $items = $this->activeLocation !== ''
            ? $allItems->where('location', $this->activeLocation)->values()
            : $allItems;

        // Sync state durasi untuk input inline
        $this->durations = $items->where('source_category_id')->pluck('duration_minutes', 'id')->toArray();

        return view('livewire.eventner.rundown.index', [
            'items' => $items,
            'allCount' => $allItems->count(),
            'locations' => $locations,
            'locationCounts' => $allItems->whereNotNull('location')->groupBy('location')->map->count(),
        ])->title('Rundown Acara - ' . $this->eventner->nama_event);
    }
}
