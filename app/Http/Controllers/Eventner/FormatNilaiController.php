<?php

namespace App\Http\Controllers\Eventner;

use App\Http\Controllers\Controller;
use App\Models\AssessmentCategory;
use App\Models\AssessmentCriteria;
use App\Models\AssessmentSubCategory;
use App\Models\CompetitionCategory;
use App\Models\CompetitionGroup;
use App\Models\DeductionCategory;
use App\Models\Judge;
use App\Models\Registration;
use App\Support\FormatNilaiImport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class FormatNilaiController extends Controller
{
    /**
     * Rubrik pengurangan tingkat — dicetak sekali di akhir PDF, terpisah dari
     * kelompok per kategori yang menempel pada AssessmentCategory. Terikat pada
     * satu tingkat lomba: bila PDF-nya dipersempit ke satu tingkat, hanya
     * kelompok tingkat itu yang ikut. Tanpa $competitionCategoryId (PDF semua
     * tingkat), seluruh kelompok tingkat dicetak.
     */
    private function globalDeductionCategories($eventner, $competitionCategoryId = null)
    {
        return DeductionCategory::with('criterias')
            ->where('eventner_id', $eventner->id)
            ->global()
            ->when($competitionCategoryId, fn ($q) => $q->forLevel($competitionCategoryId))
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Lembar Format Penilaian resmi: kolom bobot tidak ikut dicetak.
     *
     * Dipusatkan di sini karena tiga jalur unduh (semua tingkat, satu tingkat,
     * satu juri) sama-sama lembar resmi — tanpa satu tempat, bobot akan hilang
     * di satu PDF dan tetap ada di PDF lain.
     */
    private const PDF_RESMI = ['tampilkanBobot' => false];

    public function downloadPdf()
    {
        $eventner = $this->gatedEventner();

        $categories = AssessmentCategory::with(['subCategories.criterias', 'deductionCategories.criterias'])
            ->where('eventner_id', $eventner->id)
            ->orderBy('sort_order')
            ->get();

        $data = array_merge([
            'eventner' => $eventner,
            'categories' => $categories,
            'globalDeductionCategories' => $this->globalDeductionCategories($eventner),
            'childName' => null,
            'judgeName' => null,
        ], self::PDF_RESMI);

        $pdf = Pdf::loadView('eventner.format-nilai.pdf_rubrik', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download('Format_Penilaian_Event.pdf');
    }

    /**
     * Unduh template Excel kosong untuk import format penilaian.
     * Struktur kolom: Tipe | Kategori | Sub-Kategori | Kriteria | Label/Skor berpasangan | Bobot.
     */
    public function downloadTemplate()
    {
        $eventner = $this->gatedEventner();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Format Penilaian');

        $maxPairs = FormatNilaiImport::MAX_SCORE_PAIRS;

        // Header: Tipe, Kategori, Sub-Kategori, Kriteria, lalu Label/Skor berpasangan, Bobot.
        $headers = ['Tipe', 'Kategori', 'Sub-Kategori', 'Kriteria'];
        for ($i = 1; $i <= $maxPairs; $i++) {
            $headers[] = "Label {$i}";
            $headers[] = "Skor {$i}";
        }
        $headers[] = 'Bobot';

        // Lebar kolom.
        $widths = [14, 20, 20, 26];
        for ($i = 0; $i < $maxPairs; $i++) {
            $widths[] = 14; // Label N
            $widths[] = 18; // Skor N
        }
        $widths[] = 8; // Bobot

        foreach ($headers as $i => $header) {
            $col = chr(65 + $i);
            $sheet->setCellValue($col.'1', $header);
            $sheet->getColumnDimension($col)->setWidth($widths[$i]);
        }
        $sheet->getStyle('A1:'.chr(65 + count($headers) - 1).'1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4F46E5']],
        ]);

        // Baris contoh (agar struktur jelas saat user mengisi).
        // 4 kolom awal + 6 pasangan Label/Skor (12 kolom) + 1 Bobot = 17 kolom.
        $sheet->fromArray([
            ['Rubrik', 'PBB', 'Gerakan Ditempat', 'Sikap Peringatan', 'Kurang', '0-25', 'Cukup', '26-50', 'Baik', '51-75', 'Sangat Baik', '76-100', '', '', '', '', 2],
            ['Rubrik', 'PBB', 'Gerakan Ditempat', 'Kerapian Formasi', '', '5', '', '10', '', '15', '', '20', '', '', '', '', ''],
            ['Rubrik', 'PBB', 'Gerakan Berjalan', 'Ketepatan Langkah', 'Baik', '10, 20', 'Sangat Baik', '30, 40', '', '', '', '', '', '', '', '', '1.5'],
            ['', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''],
            ['Pengurangan', 'Pelanggaran Disiplin', '', 'Terlambat Masuk', '', '-5', '', '-10', '', '-15', '', '', '', '', '', '', ''],
            ['Pengurangan', 'Pelanggaran Disiplin', '', 'Keluar Barisan', '', '-5', '', '-10', '', '', '', '', '', '', '', '', ''],
        ], null, 'A2');

        // Instruksi dipindah ke sheet "Petunjuk" agar sheet utama bersih dan
        // seluruh isinya (header + contoh) bisa langsung di-import tanpa error.
        $instructions = [
            'PETUNJUK PENGISIAN FORMAT PENILAIAN',
            '',
            '1. Tipe: isi "Rubrik" untuk kriteria penilaian, atau "Pengurangan" untuk pengurangan nilai.',
            '2. Kategori: nama kelompok. Baris Rubrik berurutan dengan nama Kategori sama dianggap satu kategori (sub-kategori menumpuk).',
            '3. Baris Rubrik wajib berisi Kategori, Kriteria, dan minimal satu kolom Skor. Bobot opsional (default 1).',
            '4. Label & Skor dipisah menjadi kolom berpasangan: Label 1 | Skor 1 | Label 2 | Skor 2 | dst.',
            '   - Kosongkan Label bila nilai polos (mis. Skor "5, 10").',
            '   - Isi Label bila ingin kelompok (mis. Label "Kurang", Skor "0-25").',
            '   - Satu sel Skor boleh memuat beberapa nilai dipisah koma (mis. "23, 30").',
            '5. Baris Pengurangan menempel ke kategori Rubrik terakhir. Isi skornya di kolom Skor, berupa angka negatif (mis. "-5"). Label diabaikan.',
            '6. Baris kosong dilewati. Hapus baris contoh sebelum mengisi format Anda.',
            '',
            'Import dilakukan di halaman Format Penilaian → tombol "Import Excel" → Upload & Pratinjau.',
        ];
        $spreadsheet->createSheet();
        $spreadsheet->setActiveSheetIndex(1)->setTitle('Petunjuk');
        $spreadsheet->getSheet(1)->getColumnDimension('A')->setWidth(110);
        foreach ($instructions as $i => $line) {
            $spreadsheet->getSheet(1)->setCellValue('A'.($i + 1), $line);
        }
        $spreadsheet->setActiveSheetIndex(0);

        $temp = tempnam(sys_get_temp_dir(), 'fmt');
        $writer = new Xlsx($spreadsheet);
        $writer->save($temp);
        $spreadsheet->disconnectWorksheets();

        return response()->download($temp, 'Template_Format_Penilaian.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Unduh format penilaian PDF khusus satu child/tingkat (competition_category).
     * Secara default seluruh kategori tingkat tersebut (+ global) diikutsertakan;
     * bila ?categories[]=... dikirim, hanya kategori terpilih yang dicetak.
     */
    public function downloadPdfByChild(Request $request, $competitionCategoryId)
    {
        $eventner = $this->gatedEventner();

        $child = CompetitionCategory::where('eventner_id', $eventner->id)
            ->findOrFail($competitionCategoryId);

        $query = AssessmentCategory::with(['subCategories.criterias', 'deductionCategories.criterias', 'competitionSeries'])
            ->where('eventner_id', $eventner->id)
            // Rubrik global (competition_category_id NULL) berlaku untuk
            // semua tingkat, jadi harus ikut — sama seperti panel Input Nilai
            // dan ScoreFinalizationService. Dulu hanya rubrik milik tingkat
            // ini yang terunduh, sehingga kriteria global hilang dari lembar
            // penilaian padahal ikut dinilai.
            ->where(function ($q) use ($child) {
                $q->where('competition_category_id', $child->id)
                  ->orWhereNull('competition_category_id');
            });

        if ($request->has('categories')) {
            $rawCategories = $request->query('categories');
            $selectedIds = collect(is_array($rawCategories) ? $rawCategories : explode(',', (string) $rawCategories))
                ->map(fn ($id) => (int) $id)
                ->filter(fn (int $id) => $id > 0)
                ->unique()
                ->values()
                ->all();

            $query->whereIn('id', $selectedIds ?: [0]);
        }

        $categories = $query->orderBy('sort_order')->get();

        $includeGlobalDeductions = $request->boolean('include_global_deductions', true);

        $data = array_merge([
            'eventner' => $eventner,
            'categories' => $categories,
            'globalDeductionCategories' => $includeGlobalDeductions
                ? $this->globalDeductionCategories($eventner, $child->id)
                : collect(),
            'childName' => $child->full_name,
            'judgeName' => null,
        ], self::PDF_RESMI);

        $pdf = Pdf::loadView('eventner.format-nilai.pdf_rubrik', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download('Format_Penilaian_'.str_replace(['/', '\\'], '_', $child->full_name).'.pdf');
    }

    /**
     * Unduh format penilaian PDF khusus satu juri.
     *
     * Rubriknya bukan lagi "kategori yang ditugaskan ke juri itu" — penugasan
     * menempel di GRUP, dan tiap peserta memakai lembar sesuai serinya. Jadi
     * daftar lembar yang dicetak diturunkan dari seri yang benar-benar ada di
     * grup-grup yang dipegang juri ini: juri yang menilai Grup A cukup
     * mendapat lembar Seri A kalau Grup A hanya berisi peserta Seri A, dan
     * mendapat lembar Seri A + Seri B kalau grupnya campuran.
     */
    public function downloadPdfByJudge($judgeId, $competitionCategoryId = null)
    {
        $eventner = $this->gatedEventner();

        $judge = Judge::where('eventner_id', $eventner->id)->findOrFail($judgeId);

        $levelId = $competitionCategoryId;

        if ($levelId) {
            // Validasi tingkat milik eventner ini.
            CompetitionCategory::where('eventner_id', $eventner->id)->findOrFail($levelId);
        } else {
            $levelId = $this->tingkatTunggalUntukJuri($eventner, $judge->id);
        }

        $categories = $this->rubricCategoriesForJudge($eventner, $judge->id, $levelId);

        $data = array_merge([
            'eventner' => $eventner,
            'categories' => $categories,
            'globalDeductionCategories' => $this->globalDeductionCategories($eventner, $levelId),
            'childName' => $levelId
                ? CompetitionCategory::where('eventner_id', $eventner->id)->find($levelId)?->full_name
                : null,
            'judgeName' => $judge->name,
        ], self::PDF_RESMI);

        $pdf = Pdf::loadView('eventner.format-nilai.pdf_rubrik', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download('Format_Penilaian_'.str_replace(['/', '\\'], '_', $judge->name).'.pdf');
    }

    /**
     * Tingkat tunggal milik juri ini, kalau memang cuma satu.
     *
     * Dipakai saat pemanggil tak menyebut tingkat: juri LOBB memegang dua
     * tingkat (mis. U13 dan U16), dan mencetak keduanya jadi satu berkas akan
     * mencampur dua lembar nilai. Lebih baik null — pemanggil yang tahu
     * tingkatnya wajib menyebutkannya.
     */
    private function tingkatTunggalUntukJuri($eventner, int $judgeId): ?int
    {
        $idTingkat = DB::table('competition_group_judge')
            ->where('judge_id', $judgeId)
            ->pluck('competition_category_id')
            ->filter()
            ->unique()
            ->values();

        return $idTingkat->count() === 1 ? (int) $idTingkat->first() : null;
    }

    /**
     * Lembar nilai yang harus dicetak untuk satu juri di satu tingkat.
     *
     * Seri yang ikut adalah seri yang benar-benar dihuni grup-grup juri ini —
     * bukan seluruh seri tingkat. Juri baris `final`/`ungrouped`/`level` tak
     * punya grup, jadi ia memakai seluruh seri tingkat itu; memang begitulah
     * cakupannya.
     */
    private function rubricCategoriesForJudge($eventner, int $judgeId, ?int $levelId): \Illuminate\Support\Collection
    {
        $grupIds = DB::table('competition_group_judge')
            ->where('judge_id', $judgeId)
            ->when($levelId, fn ($q) => $q->where('competition_category_id', $levelId))
            ->where('scope', CompetitionGroup::SCOPE_GROUP)
            ->pluck('competition_group_id')
            ->filter()
            ->all();

        $seriIds = $grupIds === []
            ? null
            : Registration::whereIn('competition_group_id', $grupIds)
                ->pluck('competition_series_id')
                ->unique()
                ->all();

        $q = AssessmentCategory::rubrikUntukTingkat($eventner->id, $levelId, $judgeId);

        if (is_array($seriIds)) {
            // Tiap seri peserta grup itu, plus rubrik tanpa seri.
            $q->where(function ($sq) use ($seriIds) {
                $sq->whereIn('competition_series_id', $seriIds)->orWhereNull('competition_series_id');
            });
        }

        return $q->orderBy('sort_order')->get();
    }

    /**
     * Rubrik yang boleh tercetak untuk satu kombinasi filter.
     *
     * Dipisah dari unduhPdf() supaya keputusannya bisa diuji tanpa merender
     * PDF — dompdf menutup viewData, persis alasan yang sama dengan
     * ScoringController::assessmentCategoriesFor().
     *
     * Seri wajib ikut bila peserta disebut: tanpa itu lembar pasukan Seri B
     * memuat juga rubrik Seri A, dan karena kategorinya senama ("PBB") di atas
     * kertas bedanya tak terlihat. Aturannya sama dengan scopeForEntry():
     * rubrik seri peserta + rubrik tanpa seri; peserta tanpa seri hanya rubrik
     * tanpa seri.
     */
    public function rubricCategoriesFor($eventner, $levelId = null, $judgeId = null, ?Registration $registration = null)
    {
        $q = AssessmentCategory::with(['subCategories.criterias', 'deductionCategories.criterias', 'competitionSeries'])
            ->where('eventner_id', $eventner->id);

        if ($registration) {
            $seriesId = $registration->competition_series_id;
            $q->where(function ($sq) use ($seriesId) {
                if ($seriesId) {
                    $sq->where('competition_series_id', $seriesId)->orWhereNull('competition_series_id');
                } else {
                    $sq->whereNull('competition_series_id');
                }
            });
        }

        if ($levelId) {
            CompetitionCategory::where('eventner_id', $eventner->id)->findOrFail($levelId);
            // Rubrik global (NULL) berlaku di semua tingkat — ikutkan, sama
            // seperti panel Input Nilai dan ScoreFinalizationService.
            $q->where(function ($sq) use ($levelId) {
                $sq->where('competition_category_id', $levelId)
                   ->orWhereNull('competition_category_id');
            });
        }

        if ($judgeId) {
            // Divalidasi milik eventner ini, lalu menyempitkan rubrik ke yang
            // memang boleh diisi juri itu. Juri tetap TIDAK menyaring seri:
            // satu grup boleh memuat peserta dari beberapa seri, dan seri baru
            // bisa ditentukan saat pesertanya disebut (mode "peserta").
            //
            // Rubrik yang belum dicentang ke siapa pun tetap ikut — kalau
            // tidak, lembar cetak juri menjadi kosong untuk acara yang belum
            // dibagi.
            Judge::where('eventner_id', $eventner->id)->findOrFail($judgeId);
            $q->bolehDinilaiOleh($eventner->id, (int) $judgeId);
        }

        return $q->orderBy('sort_order')->get();
    }

    /**
     * Unduh lembar format penilaian dengan 3 mode:
     *  - kosong  : rubrik tanpa nama peserta
     *  - peserta : rubrik + header No.Urut & Nama untuk satu peserta
     *  - daftar  : daftar No.Urut & Nama semua peserta (tanpa rubrik)
     * Filter opsional: judge_id (kategori juri) dan level_id (tingkat lomba).
     */
    public function unduhPdf(Request $request)
    {
        $eventner = $this->gatedEventner();

        $mode = $request->query('mode', 'kosong');
        if (! in_array($mode, ['kosong', 'peserta', 'daftar'], true)) {
            $mode = 'kosong';
        }

        $judgeId = $request->query('judge_id');
        $levelId = $request->query('level_id');
        $regId = $request->query('registration_id');

        // Peserta satu mode 'peserta' diambil lebih dulu: serinya ikut
        // menyempitkan rubrik (lihat rubricCategoriesFor).
        $registration = null;
        if ($mode === 'peserta' && $regId) {
            $registration = Registration::with(['competitionCategory', 'competitionSeries'])
                ->where('eventner_id', $eventner->id)
                ->findOrFail($regId);
        }

        $categories = $this->rubricCategoriesFor($eventner, $levelId, $judgeId, $registration);

        if ($categories->isEmpty()) {
            abort(422, 'Tidak ada format penilaian yang cocok dengan filter.');
        }

        // ---- Data penunjang per mode ----
        $data = [
            'eventner' => $eventner,
            'categories' => $categories,
            'globalDeductionCategories' => $this->globalDeductionCategories($eventner, $levelId),
            'mode' => $mode,
            'judgeName' => $judgeId ? Judge::where('eventner_id', $eventner->id)->find($judgeId)->name : null,
            'childName' => $levelId ? CompetitionCategory::where('eventner_id', $eventner->id)->find($levelId)->full_name : null,
            'registration' => null,
            'registrations' => [],
            'seriesName' => null,
        ];

        if ($mode === 'peserta') {
            if (! $registration) {
                abort(422, 'Peserta tidak ditemukan.');
            }
            if ($levelId && $registration->competition_category_id != $levelId) {
                abort(422, 'Peserta tidak berada pada tingkat terpilih.');
            }
            $data['registration'] = $registration;
            $data['seriesName'] = $registration->competitionSeries?->name;
        } elseif ($mode === 'daftar') {
            $qReg = Registration::with('competitionCategory')
                ->where('eventner_id', $eventner->id);
            if ($levelId) {
                $qReg->where('competition_category_id', $levelId);
            }
            $data['registrations'] = $qReg
                ->orderByRaw('COALESCE(urutan_tampil, 999999)')
                ->orderBy('nama_sekolah')
                ->get();
        }

        $pdf = Pdf::loadView('eventner.format-nilai.pdf_unduh', $data)
            ->setPaper('a4', 'portrait');

        $label = match ($mode) {
            'peserta' => 'Peserta_'.str_replace(['/', '\\', ' ', '—'], '_', $data['registration']->display_name),
            'daftar' => 'Daftar_Peserta',
            default => 'Format_Kosong',
        };
        $suffix = $levelId ? '_'.str_replace(['/', '\\', ' '], '_', $data['childName']) : '';
        $judgeSuffix = $judgeId ? '_'.str_replace(['/', '\\', ' '], '_', $data['judgeName']) : '';

        return $pdf->download('Lembar_'.$label.$suffix.$judgeSuffix.'.pdf');
    }

    public function copyForm($categoryId)
    {
        $eventner = $this->gatedEventner();

        $source = AssessmentCategory::with(['subCategories.criterias', 'deductionCategories.criterias'])
            ->where('eventner_id', $eventner->id)
            ->findOrFail($categoryId);

        // Tingkat tujuan: tingkat lomba milik eventner, beda dari tingkat sumber.
        // selectable() menyingkirkan induk yang punya anak — rubrik yang
        // ditempelkan ke induk tidak pernah tampil di tab mana pun, karena
        // Builder hanya menawarkan tingkat lomba.
        $targets = CompetitionCategory::where('eventner_id', $eventner->id)
            ->selectable()
            ->where('id', '!=', $source->competition_category_id)
            ->with('parent')
            ->orderBy('name')
            ->get();

        return view('eventner.format-nilai.copy-form', [
            'source' => $source,
            'targets' => $targets,
        ]);
    }

    public function copyExecute(Request $request, $categoryId)
    {
        $eventner = $this->gatedEventner();

        $request->validate([
            // exists polos menerima id tingkat milik event lain (lantas 404 dari
            // findOrFail di bawah) dan id induk ber-anak — induk bukan tujuan
            // sah, rubrik yang menempel di sana tidak pernah tampil.
            'target_competition_category_id' => [
                'required',
                Rule::exists('competition_categories', 'id')
                    ->where('eventner_id', $eventner->id)
                    ->where(function ($q) {
                        $q->whereNotNull('parent_id');
                        $q->orWhere(function ($sq) {
                            $sq->whereNull('parent_id')
                                ->whereNotExists(function ($sub) {
                                    $sub->select(DB::raw(1))
                                        ->from('competition_categories as anak')
                                        ->whereColumn('anak.parent_id', 'competition_categories.id');
                                });
                        });
                    }),
            ],
        ]);

        $source = AssessmentCategory::with(['subCategories.criterias'])
            ->where('eventner_id', $eventner->id)
            ->findOrFail($categoryId);

        $target = CompetitionCategory::where('eventner_id', $eventner->id)
            ->findOrFail($request->target_competition_category_id);

        $maxOrder = AssessmentCategory::where('eventner_id', $eventner->id)->max('sort_order') ?? 0;

        // Copy by rubrik: hanya sub-kategori + kriteria
        $newCategory = AssessmentCategory::create([
            'eventner_id' => $eventner->id,
            'competition_category_id' => $target->id,
            'name' => $source->name,
            'sort_order' => $maxOrder + 1,
        ]);

        foreach ($source->subCategories as $subIndex => $sub) {
            $newSub = AssessmentSubCategory::create([
                'assessment_category_id' => $newCategory->id,
                'name' => $sub->name,
                'sort_order' => $subIndex + 1,
            ]);

            foreach ($sub->criterias as $crit) {
                AssessmentCriteria::create([
                    'assessment_sub_category_id' => $newSub->id,
                    'name' => $crit->name,
                    'score_options' => $crit->score_options,
                    'weight' => $crit->weight ?? 1,
                    'sort_order' => $crit->sort_order,
                ]);
            }
        }

        return redirect()->route('eventner.format-nilai.builder')
            ->with('success', "Rubrik '{$source->name}' berhasil disalin ke {$target->full_name}.");
    }

    /**
     * Eventner pemilik sesi, sekaligus gerbang fitur Format Penilaian.
     *
     * Seluruh aksi di controller ini bagian dari fitur berbayar
     * "format_nilai". Halaman Builder sudah menjaga dirinya sendiri lewat
     * FeatureGatedComponent, tapi route unduh/template/copy bisa dibuka
     * langsung dengan URL, jadi gerbangnya harus ada di sini juga — sama
     * seperti CertificateController::downloadCertificateByToken.
     */
    private function gatedEventner()
    {
        $eventner = Auth::user()->eventner;

        if (! $eventner) {
            abort(403, 'Anda bukan Eventner yang sah.');
        }

        if (! $eventner->canAccessFeature('format_nilai')) {
            abort(403, 'Fitur Format Penilaian belum aktif untuk event ini.');
        }

        return $eventner;
    }
}
