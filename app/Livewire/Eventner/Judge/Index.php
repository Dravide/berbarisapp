<?php

namespace App\Livewire\Eventner\Judge;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Judge;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Livewire\Concerns\MelaporKePengguna;
use App\Support\PenugasanJuri;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;

#[Layout('layouts.admin')]
class Index extends Component
{
    use MelaporKePengguna;

    use WithFileUploads;

    public $name = '';
    public $phone_number = '';
    public $photo;
    public $currentPhotoPath = null;

    public $isEditMode = false;
    public $editingId = null;

    /** Tab aktif di modal tambah juri: 'existing' (pilih yang ada) atau 'new' (tambah baru). */
    public string $modalTab = 'new';
    public string $existingSearch = '';
    public array $selectedExistingIds = [];

    public $selectedJudgeId = null;
    public $selectedJudgePdfLevel = '';

    /** Juri yang modal akses tablet-nya sedang terbuka. */
    public $selectedTabletJudgeId = null;

    /** Juri yang modal rincian penugasan grupbnya sedang terbuka. */
    public $selectedCategoriesJudgeId = null;

    protected $eventnerId;

    public function boot()
    {
        $eventner = Auth::user()->eventner;
        if (!$eventner) {
            abort(403);
        }
        $this->eventnerId = $eventner->id;
    }

    #[Computed]
    public function judges()
    {
        // competitionCategory.parent ikut dimuat: modal rincian tugas
        // mengelompokkan tingkat lomba (full_name butuh induk).
        return Judge::with([
            'assessmentCategories.competitionCategory.parent',
            'assessmentCategories.competitionSeries',
            'assessmentCategories.competitionRound',
        ])
            ->where('eventner_id', $this->eventnerId)
            ->latest()
            ->get();
    }

    /**
     * Baris penugasan yang dipegang tiap juri, dari competition_group_judge.
     *
     * Sumbernya sama dengan yang dibaca tablet juri dan halaman publik event
     * (App\Support\PenugasanJuri), jadi modal rincian tak bisa menampilkan
     * tugas yang berbeda dari yang benar-benar dinilai.
     *
     * @return \Illuminate\Support\Collection<int, \Illuminate\Support\Collection>
     */
    #[Computed]
    public function assignmentsByJudge()
    {
        return PenugasanJuri::perJuri($this->eventnerId);
    }

    /**
     * Tingkat lomba yang ditugaskan ke juri terpilih, untuk filter PDF per juri.
     */
    #[Computed]
    public function judgePdfLevels()
    {
        if (!$this->selectedJudgeId) {
            return collect();
        }

        $idTingkat = DB::table('competition_group_judge as cgj')
            ->where('cgj.judge_id', $this->selectedJudgeId)
            ->pluck('cgj.competition_category_id')
            ->filter()
            ->unique()
            ->all();

        if ($idTingkat === []) {
            return collect();
        }

        return \App\Models\CompetitionCategory::with('parent')
            ->whereIn('id', $idTingkat)
            ->get()
            ->map(fn ($cc) => [
                'id' => $cc->id,
                'full_name' => $cc->full_name,
            ])
            ->unique('id')
            ->sortBy('full_name')
            ->values();
    }

    /** Juri yang modal rincian penugasannya terbuka. */
    #[Computed]
    public function categoriesJudge()
    {
        if (!$this->selectedCategoriesJudgeId) {
            return null;
        }

        return $this->judges->firstWhere('id', $this->selectedCategoriesJudgeId);
    }

    /** Penugasan juri terpilih, dikelompokkan per tingkat lomba. */
    #[Computed]
    public function categoriesJudgeGrouped()
    {
        if (!$this->selectedCategoriesJudgeId) {
            return collect();
        }

        return $this->assignmentsByJudge->get($this->selectedCategoriesJudgeId, collect());
    }

    public function openCategoriesModal($id)
    {
        $this->selectedCategoriesJudgeId = $id;
    }

    public function closeCategoriesModal()
    {
        $this->selectedCategoriesJudgeId = null;
    }

    public function save()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:255',
        ];

        if ($this->photo) {
            $rules['photo'] = 'image|max:2048';
        }

        $this->validate($rules);

        $photoPath = $this->currentPhotoPath;

        if ($this->photo) {
            if ($this->currentPhotoPath) {
                Storage::disk('public')->delete($this->currentPhotoPath);
            }
            $photoPath = $this->photo->store('judges', 'public');
        }

        if ($this->isEditMode && $this->editingId) {
            $judge = Judge::where('eventner_id', $this->eventnerId)->findOrFail($this->editingId);
            $judge->update([
                'name' => strip_tags($this->name),
                'phone_number' => strip_tags($this->phone_number),
                'photo' => $photoPath,
            ]);
            $this->toast('Data juri berhasil diperbarui.');
        } else {
            Judge::create([
                'eventner_id' => $this->eventnerId,
                'name' => strip_tags($this->name),
                'phone_number' => strip_tags($this->phone_number),
                'photo' => $photoPath,
            ]);
            $this->toast('Juri baru berhasil ditambahkan. Langkah berikutnya: tentukan grup yang ia nilai.',
                'success',
                route('eventner.competition-categories.index'),
                'Buka Kategori Lomba');
        }

        $this->resetForm();
    }

    /**
     * Daftar juri yang sudah terdaftar di event lain (dideduplikasi per nama),
     * mengecualikan juri yang namanya sudah ada di event ini.
     */
    #[Computed]
    public function existingJudges()
    {
        $existingNames = $this->judges
            ->pluck('name')
            ->map(fn ($n) => mb_strtolower(trim((string) $n)))
            ->filter()
            ->flip();

        $needle = trim($this->existingSearch);

        $rows = Judge::with('eventner:id,nama_event')
            ->where('eventner_id', '!=', $this->eventnerId)
            ->when($needle !== '', fn ($q) => $q->where('name', 'like', '%' . $needle . '%'))
            ->orderByRaw('CASE WHEN photo IS NOT NULL AND photo != "" THEN 0 ELSE 1 END')
            ->latest('id')
            ->limit(150)
            ->get();

        $grouped = [];
        foreach ($rows as $row) {
            $key = mb_strtolower(trim((string) $row->name));
            if ($key === '' || $existingNames->has($key)) {
                continue;
            }
            if (! isset($grouped[$key])) {
                $grouped[$key] = [
                    'id' => $row->id,
                    'name' => $row->name,
                    'phone_number' => $row->phone_number,
                    'photo' => $row->photo,
                    'last_event' => $row->eventner?->nama_event,
                    'event_count' => 1,
                ];
            } else {
                $grouped[$key]['event_count']++;
            }
        }

        return collect(array_values($grouped))->take(30);
    }

    /**
     * Salin berkas foto juri ke path baru agar penghapusan di satu event
     * tidak ikut menghapus foto milik event lain.
     */
    private function copyJudgePhoto(?string $sourcePath): ?string
    {
        if (! $sourcePath || ! Storage::disk('public')->exists($sourcePath)) {
            return null;
        }

        $ext = pathinfo($sourcePath, PATHINFO_EXTENSION) ?: 'jpg';
        $newPath = 'judges/' . \Illuminate\Support\Str::uuid() . '.' . $ext;
        Storage::disk('public')->copy($sourcePath, $newPath);

        return $newPath;
    }

    /**
     * Siapkan form mode tambah (reset semua) lalu buka modal lewat JS.
     */
    public function openCreate()
    {
        $this->reset(['name', 'phone_number', 'photo', 'currentPhotoPath', 'isEditMode', 'editingId', 'existingSearch', 'selectedExistingIds']);
        $this->modalTab = 'new';
        $this->dispatch('open-judge-modal');
    }

    public function openExistingPicker()
    {
        $this->reset(['name', 'phone_number', 'photo', 'currentPhotoPath', 'isEditMode', 'editingId', 'existingSearch', 'selectedExistingIds']);
        $this->modalTab = 'existing';
        $this->dispatch('open-judge-modal');
    }

    public function switchToCreateFromSearch()
    {
        $this->name = trim($this->existingSearch);
        $this->modalTab = 'new';
    }

    public function addExistingJudge(int $judgeId)
    {
        $source = Judge::where('eventner_id', '!=', $this->eventnerId)->findOrFail($judgeId);

        $alreadyExists = Judge::where('eventner_id', $this->eventnerId)
            ->whereRaw('LOWER(TRIM(name)) = ?', [mb_strtolower(trim($source->name))])
            ->exists();

        if ($alreadyExists) {
            $this->toast("Juri {$source->name} sudah ada di event ini.", 'info');
            return;
        }

        Judge::create([
            'eventner_id' => $this->eventnerId,
            'name' => $source->name,
            'phone_number' => $source->phone_number,
            'photo' => $this->copyJudgePhoto($source->photo),
        ]);

        $this->selectedExistingIds = array_values(array_diff($this->selectedExistingIds, [$judgeId, (string) $judgeId]));
        unset($this->judges, $this->existingJudges);

        $this->toast("Juri {$source->name} berhasil ditambahkan ke event ini.");
    }

    public function addSelectedExistingJudges()
    {
        $ids = collect($this->selectedExistingIds)
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            $this->toast('Pilih minimal satu juri terlebih dahulu.', 'warning');
            return;
        }

        $sources = Judge::where('eventner_id', '!=', $this->eventnerId)
            ->whereIn('id', $ids)
            ->get();

        $existingNames = Judge::where('eventner_id', $this->eventnerId)
            ->pluck('name')
            ->map(fn ($n) => mb_strtolower(trim((string) $n)))
            ->flip();

        $added = 0;
        foreach ($sources as $source) {
            $key = mb_strtolower(trim((string) $source->name));
            if ($key === '' || $existingNames->has($key)) {
                continue;
            }

            Judge::create([
                'eventner_id' => $this->eventnerId,
                'name' => $source->name,
                'phone_number' => $source->phone_number,
                'photo' => $this->copyJudgePhoto($source->photo),
            ]);

            $existingNames[$key] = true;
            $added++;
        }

        $this->selectedExistingIds = [];
        unset($this->judges, $this->existingJudges);

        if ($added > 0) {
            $this->toast("{$added} juri berhasil ditambahkan. Langkah berikutnya: tentukan grup yang dinilai.",
                'success',
                route('eventner.competition-categories.index'),
                'Buka Kategori Lomba');
            $this->dispatch('close-judge-modal');
        } else {
            $this->toast('Semua juri yang dipilih sudah ada di event ini.', 'info');
        }
    }

    public function selectJudgeForPdf($id)
    {
        $this->selectedJudgeId = $id;
        $this->selectedJudgePdfLevel = '';
    }

    public function edit($id)
    {
        $judge = Judge::where('eventner_id', $this->eventnerId)->findOrFail($id);
        $this->isEditMode = true;
        $this->modalTab = 'new';
        $this->editingId = $judge->id;
        $this->name = $judge->name;
        $this->phone_number = $judge->phone_number ?? '';
        $this->currentPhotoPath = $judge->photo;

        // Kalau edit dipicu dari modal rincian tugas, tutup dulu modal itu.
        $this->selectedCategoriesJudgeId = null;

        // Buka modal setelah re-render selesai (dispatch diproses pasca-morph)
        $this->dispatch('open-judge-modal');
    }

    /**
     * QR + link tablet juri. QR dirender sebagai data-URI (tanpa file di storage),
     * sama seperti cetak QR peserta.
     */
    #[Computed]
    public function tabletQr()
    {
        if (!$this->selectedTabletJudgeId) {
            return null;
        }

        $judge = $this->judges->firstWhere('id', $this->selectedTabletJudgeId);
        if (!$judge) {
            return null;
        }

        // Selalu host entry milik platform (config app.entry_host) — bukan host
        // request — supaya QR tetap sah walau dibuat dari subdomain event.
        $url = judge_entry_url($judge->access_token);

        try {
            // v6: outputInterface, bukan kunci 'outputType' di array — kunci
            // itu diabaikan diam-diam dan QR keluar sebagai SVG.
            $options = new \chillerlan\QRCode\QROptions([
                'scale' => 8,
                'imageTransparent' => false,
            ]);
            $options->outputInterface = \chillerlan\QRCode\Output\QRGdImagePNG::class;

            return [
                'url' => $url,
                'image' => (new \chillerlan\QRCode\QRCode($options))->render($url),
                'judge' => $judge,
            ];
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Judge tablet QR render failed', [
                'judge_id' => $judge->id,
                'error' => $e->getMessage(),
            ]);

            return ['url' => $url, 'image' => null, 'judge' => $judge];
        }
    }

    public function openTabletModal($id)
    {
        $this->selectedTabletJudgeId = $id;
    }

    public function closeTabletModal()
    {
        $this->selectedTabletJudgeId = null;
    }

    /**
     * Ganti token = cabut akses tablet lama (link/QR lama jadi 404).
     */
    public function regenerateAccessToken($id)
    {
        $judge = Judge::where('eventner_id', $this->eventnerId)->findOrFail($id);
        $judge->update(['access_token' => \Illuminate\Support\Str::random(16)]);

        $this->selectedTabletJudgeId = $judge->id;
        $this->toast('Token akses tablet juri diperbarui. Link lama tidak berlaku lagi.');
    }

    // ------------------------------------------------------------------
    // Akses entry nilai panitia (host entry, /panitia/{token} + PIN event)
    // ------------------------------------------------------------------

    public bool $showPanitiaModal = false;

    /**
     * Event milik pengguna, untuk membaca token & PIN panitia di modal.
     */
    #[Computed]
    public function panitiaEventner()
    {
        return \App\Models\Eventner::findOrFail($this->eventnerId);
    }

    public function openPanitiaModal()
    {
        $this->showPanitiaModal = true;
    }

    public function closePanitiaModal()
    {
        $this->showPanitiaModal = false;
    }

    /**
     * Buat akses panitia pertama kali.
     *
     * Token 40 karakter, bukan 16 seperti tablet juri: link ini ditempel di
     * grup WhatsApp panitia dan tersimpan di riwayat browser bersama, jadi
     * ruang tebaknya dibuat jauh lebih lebar. PIN 6 digit ditegakkan sama
     * lebarnya dengan kolomnya, termasuk nol di depan.
     */
    public function generatePanitiaAccess()
    {
        $eventner = $this->panitiaEventner;

        $eventner->update([
            'panitia_token' => \Illuminate\Support\Str::random(40),
            'panitia_pin' => str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT),
        ]);

        unset($this->panitiaEventner);

        $this->toast('Akses entry panitia dibuat.');
    }

    /**
     * Ganti token DAN PIN sekaligus.
     *
     * Mengganti token saja akan menyisakan PIN lama yang sudah beredar di
     * grup panitia; keduanya diganti bersamaan supaya "ganti akses" benar-benar
     * memutus yang lama.
     */
    public function regeneratePanitiaAccess()
    {
        $eventner = $this->panitiaEventner;

        $eventner->update([
            'panitia_token' => \Illuminate\Support\Str::random(40),
            'panitia_pin' => str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT),
        ]);

        unset($this->panitiaEventner);

        $this->toast('Link & PIN baru dibuat. Yang lama tidak berlaku lagi.');
    }

    public function revokePanitiaAccess()
    {
        $eventner = $this->panitiaEventner;

        $eventner->update([
            'panitia_token' => null,
            'panitia_pin' => null,
        ]);

        unset($this->panitiaEventner);

        $this->toast('Akses entry panitia dicabut.');
    }

    public function delete($id)
    {
        $judge = Judge::where('eventner_id', $this->eventnerId)->findOrFail($id);
        if ($judge->photo) {
            Storage::disk('public')->delete($judge->photo);
        }
        $judge->delete();
        $this->toast('Juri berhasil dihapus.');
    }

    public function resetForm()
    {
        $this->reset(['name', 'phone_number', 'photo', 'currentPhotoPath', 'isEditMode', 'editingId']);
        $this->dispatch('close-judge-modal');
    }

    /**
     * Reset state filter PDF saat juri baru dipilih di dropdown.
     */
    public function updatedSelectedJudgeId()
    {
        $this->selectedJudgePdfLevel = '';
    }

    /**
     * Reset state filter PDF saat dropdown ditutup (batal).
     */
    public function cancelPdfFilter()
    {
        $this->selectedJudgeId = null;
        $this->selectedJudgePdfLevel = '';
    }

    public function render()
    {
        return view('livewire.eventner.judge.index');
    }
}
