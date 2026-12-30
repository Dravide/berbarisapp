<?php

use Illuminate\Support\Facades\Route;

Route::get('dashboard', App\Livewire\Eventner\Dashboard::class)->name('eventner.dashboard');
Route::get('readiness', App\Livewire\Eventner\Readiness\Index::class)->name('eventner.readiness.index');
Route::get('command-center', App\Livewire\Eventner\CommandCenter\Index::class)->name('eventner.command-center.index');
Route::get('magic-links', App\Livewire\Eventner\MagicLinks\Index::class)->name('eventner.magic-links.index');
Route::get('format-nilai', App\Livewire\Eventner\FormatNilai\Builder::class)->name('eventner.format-nilai.builder');
Route::get('format-nilai/unduh', App\Livewire\Eventner\FormatNilai\Download::class)->name('eventner.format-nilai.download');
Route::get('format-nilai/template', [App\Http\Controllers\Eventner\FormatNilaiController::class, 'downloadTemplate'])->name('eventner.format-nilai.template');
Route::get('format-nilai/unduh/pdf', [App\Http\Controllers\Eventner\FormatNilaiController::class, 'unduhPdf'])->name('eventner.format-nilai.download-pdf');
Route::get('format-nilai/copy/{categoryId}', [App\Http\Controllers\Eventner\FormatNilaiController::class, 'copyForm'])->name('eventner.format-nilai.copy-form');
Route::post('format-nilai/copy/{categoryId}', [App\Http\Controllers\Eventner\FormatNilaiController::class, 'copyExecute'])->name('eventner.format-nilai.copy-execute');
Route::get('format-nilai/pdf', [App\Http\Controllers\Eventner\FormatNilaiController::class, 'downloadPdf'])->name('eventner.format-nilai.pdf');
Route::get('format-nilai/pdf/{competitionCategoryId}', [App\Http\Controllers\Eventner\FormatNilaiController::class, 'downloadPdfByChild'])->name('eventner.format-nilai.pdf-child');
Route::get('judges', App\Livewire\Eventner\Judge\Index::class)->name('eventner.judges.index');
// Kartu akses juri (2 lembar: identitas + instruksi, lalu QR). Tanpa
// {judge} = kartu semua juri, satu juri per dua halaman.
Route::get('judges/kartu-akses/{judge?}', [App\Http\Controllers\Eventner\JudgeCardController::class, 'download'])->name('eventner.judges.kartu-akses');
// Kartu akses entry panitia — satu lembar: link, QR, dan PIN. Token & PIN
// dibaca dari event milik pengguna, jadi tidak ada parameter yang bisa dipalsukan.
Route::get('judges/kartu-panitia', [App\Http\Controllers\Eventner\PanitiaCardController::class, 'download'])->name('eventner.judges.kartu-panitia');
Route::get('judges/{judge}/format-pdf/{competitionCategoryId?}', [App\Http\Controllers\Eventner\FormatNilaiController::class, 'downloadPdfByJudge'])->name('eventner.judges.format-pdf');
Route::get('venues', App\Livewire\Eventner\Venue\Index::class)->name('eventner.venues.index');
Route::get('competition-categories', App\Livewire\Eventner\CompetitionCategory\Index::class)->name('eventner.competition-categories.index');
// Atur satu tingkat lomba (Grup & Juri, Seri, Babak) di halamannya sendiri —
// pengganti modal tiga-seksi yang menumpuk.
Route::get('competition-categories/{category}', App\Livewire\Eventner\CompetitionCategory\Show::class)->name('eventner.competition-categories.show');
Route::get('participants', App\Livewire\Eventner\Participant\Index::class)->name('eventner.participants.index');
Route::get('barak', App\Livewire\Eventner\Barrack\Index::class)->name('eventner.barracks.index');
Route::get('barak/papan-pintu', [App\Http\Controllers\Eventner\BarrackController::class, 'doorSigns'])->name('eventner.barracks.door-signs');
Route::get('barak/rekap', [App\Http\Controllers\Eventner\BarrackController::class, 'recap'])->name('eventner.barracks.recap');
// Meja daftar ulang — hadir, grup, seri, nomor undian dalam satu layar.
Route::get('daftar-ulang', App\Livewire\Eventner\DaftarUlang\Index::class)->name('eventner.daftar-ulang.index');
// Scan QR kartu peserta di meja yang sama — pengganti mencari manual di tabel.
Route::get('daftar-ulang/scan', App\Livewire\Eventner\DaftarUlang\Scan::class)->name('eventner.daftar-ulang.scan');
Route::get('dp-absensi', App\Livewire\Eventner\DpAbsensi\Index::class)->name('eventner.dp-absensi.index');
// Didaftarkan SEBELUM rute {registration} — kalau tidak, "daftar-ulang" akan
// ditangkap sebagai id registrasi dan berakhir 404.
Route::get('participants/daftar-ulang', [App\Http\Controllers\Eventner\ParticipantController::class, 'downloadDaftarUlang'])->name('eventner.participants.daftar-ulang');
// Satu segmen, jadi harus didaftarkan SEBELUM rute {registration} di bawah —
// kalau tidak, "template" ditangkap sebagai id registrasi dan berakhir 404.
Route::get('participants/template', [App\Http\Controllers\Eventner\ParticipantController::class, 'downloadTemplate'])->name('eventner.participants.template');
// Rekap sekolah (tabel) & kartu akses sekolah (QR magic link). Satu segmen juga,
// jadi alasannya sama dengan dua rute di atas.
Route::get('participants/data-sekolah', [App\Http\Controllers\Eventner\ParticipantController::class, 'downloadDataSekolah'])->name('eventner.participants.data-sekolah');
Route::get('participants/kartu-sekolah', [App\Http\Controllers\Eventner\ParticipantController::class, 'downloadKartuSekolah'])->name('eventner.participants.kartu-sekolah');
Route::get('participants/{registration}/pdf', [App\Http\Controllers\Eventner\ParticipantController::class, 'downloadPdf'])->name('eventner.participants.pdf');
Route::get('participants/{registration}/invoice', [App\Http\Controllers\Eventner\ParticipantController::class, 'downloadInvoice'])->name('eventner.participants.invoice');
Route::get('participants/{registration}/qr', [App\Http\Controllers\Eventner\ParticipantController::class, 'qrCode'])->name('eventner.participants.qr');
Route::get('participants/qr-batch', [App\Http\Controllers\Eventner\ParticipantController::class, 'qrCodeBatch'])->name('eventner.participants.qr-batch');
Route::get('vote-settings', App\Livewire\Eventner\VoteSettings\Index::class)->name('eventner.vote-settings.index');
Route::get('vote-booster', App\Livewire\Eventner\VoteBooster\Index::class)->name('eventner.vote-booster.index');
Route::get('vote-results', App\Livewire\Eventner\VoteResults\Index::class)->name('eventner.vote-results.index');
Route::get('vote-results/pdf', [App\Http\Controllers\Eventner\VoteResultsController::class, 'downloadPdf'])->name('eventner.vote-results.pdf');
Route::get('berita-acara-serah-terima/pdf', [App\Http\Controllers\Eventner\HandoverBeritaAcaraController::class, 'downloadPdf'])->name('eventner.handover.berita-acara-pdf');
Route::get('vote-results/{registration}/pdf', [App\Http\Controllers\Eventner\VoteResultsController::class, 'downloadDetailPdf'])->name('eventner.vote-results.detail-pdf');
Route::get('vote-results/{registration}', App\Livewire\Eventner\VoteResults\Show::class)->name('eventner.vote-results.show');
Route::get('vote-transactions', App\Livewire\Eventner\VoteTransaction\Index::class)->name('eventner.vote-transactions.index');
Route::get('vote-transactions/csv', [App\Http\Controllers\Eventner\VoteTransactionController::class, 'downloadCsv'])->name('eventner.vote-transactions.csv');
Route::get('vote-comments', App\Livewire\Eventner\VoteComment\Index::class)->name('eventner.vote-comments.index');
Route::get('vote-comments/csv', [App\Http\Controllers\Eventner\VoteCommentController::class, 'downloadCsv'])->name('eventner.vote-comments.csv');
Route::get('profile', App\Livewire\Eventner\Settings\Profile::class)->name('eventner.profile.index');
// Akun (baris `users`), bukan profil event (baris `eventners`) — halaman
// terpisah karena izinnya beda: admin boleh menyunting profil event siapa pun,
// tapi hanya pemilik akun yang boleh mengganti password-nya.
Route::get('password', App\Livewire\Eventner\Settings\Password::class)->name('eventner.password.index');
Route::get('registration-fields', App\Livewire\Eventner\RegistrationField\Index::class)->name('eventner.registration-fields.index');
Route::get('bank-accounts', App\Livewire\Eventner\Settings\BankAccount::class)->name('eventner.bank-accounts.index');
Route::get('signatures', App\Livewire\Eventner\Settings\Signature::class)->name('eventner.signatures.index');
Route::get('score-recap', App\Livewire\Eventner\ScoreRecap\Index::class)->name('eventner.score-recap.index');
// Rekap keseluruhan tingkat terpilih (?category_id=) — seluruh grup & babaknya
// dalam satu berkas. Terpisah dari scoring/pdf-participant yang mencetak SATU
// peserta untuk dipegang juri/pelatih.
Route::get('score-recap/pdf', [App\Http\Controllers\Eventner\ScoringController::class, 'downloadRecapPdf'])->name('eventner.score-recap.pdf');
Route::get('score-recap/berita-acara-pdf', function (\Illuminate\Http\Request $request) {
    return redirect()->route('eventner.champion-categories.berita-acara-pdf', array_filter([
        'competition_category_id' => $request->query('category_id'),
    ]));
})->name('eventner.score-recap.berita-acara-pdf');
Route::get('scoring/csv', [App\Http\Controllers\Eventner\ScoringController::class, 'downloadCsv'])->name('eventner.scoring.csv');
Route::get('scoring/pdf-participant', [App\Http\Controllers\Eventner\ScoringController::class, 'downloadParticipantPdf'])->name('eventner.scoring.pdf-participant');
// Perbandingan nilai antar juri. Didaftarkan SEBELUM baris `scoring` supaya
// `scoring` tidak menelan `scoring/perbandingan` sebagai parameter.
Route::get('scoring/perbandingan', App\Livewire\Eventner\Scoring\Perbandingan::class)->name('eventner.scoring.perbandingan');
Route::get('scoring', App\Livewire\Eventner\Scoring\Index::class)->name('eventner.scoring.index');
Route::get('champion-categories', App\Livewire\Eventner\ChampionCategory\Index::class)->name('eventner.champion-categories.index');
Route::get('champion-categories/videotron', App\Livewire\Eventner\ChampionCategory\VideotronOperator::class)->name('eventner.champion-categories.videotron');
Route::get('champion-categories/pdf', [App\Http\Controllers\Eventner\ChampionCategoryController::class, 'downloadPdf'])->name('eventner.champion-categories.pdf');
Route::get('champion-categories/berita-acara-pdf', [App\Http\Controllers\Eventner\ChampionCategoryController::class, 'downloadBeritaAcaraPdf'])->name('eventner.champion-categories.berita-acara-pdf');
Route::get('tickets', App\Livewire\Eventner\Ticket\Index::class)->name('eventner.tickets.index');
Route::get('tickets/csv', [App\Http\Controllers\Eventner\TicketController::class, 'downloadCsv'])->name('eventner.tickets.csv');
Route::get('tickets/settings', App\Livewire\Eventner\Ticket\Settings::class)->name('eventner.tickets.settings');
Route::get('activity-log', App\Livewire\Eventner\ActivityLog\Index::class)->name('eventner.activity-log.index');
Route::get('drawing', App\Livewire\Eventner\Drawing\Index::class)->name('eventner.drawing.index');
Route::get('drawing/print', [App\Http\Controllers\Eventner\DrawingController::class, 'print'])->name('eventner.drawing.print');
Route::get('rundown', App\Livewire\Eventner\Rundown\Index::class)->name('eventner.rundown.index');
Route::get('rundown/print', [App\Http\Controllers\Eventner\RundownController::class, 'print'])->name('eventner.rundown.print');
// Jadwal pertandingan — pertemuan per tingkat/grup/babak/venue; tampil di
// halaman rundown publik di atas rundown acara.
Route::get('schedule', App\Livewire\Eventner\Schedule\Index::class)->name('eventner.schedule.index');
Route::get('livestream', App\Livewire\Eventner\Livestream\Manage::class)->name('eventner.livestream.index');
Route::get('faq', App\Livewire\Eventner\Faq\Index::class)->name('eventner.faq.index');
Route::get('gallery', App\Livewire\Eventner\Gallery\Index::class)->name('eventner.gallery.index');
Route::get('documents', App\Livewire\Eventner\Document\Index::class)->name('eventner.documents.index');
// Denah lapangan per kategori lomba: daftar + editor kanvas, plus PDF yang
// dicetak dari zona yang sama supaya denah layar & kertas tak berbeda isi.
Route::get('denah', App\Livewire\Eventner\Layout\Index::class)->name('eventner.denah.index');
Route::get('denah/{layout}', App\Livewire\Eventner\Layout\Show::class)->name('eventner.denah.show');
Route::get('denah/{layout}/pdf', [App\Http\Controllers\Eventner\LayoutController::class, 'cetakPdf'])->name('eventner.denah.pdf');
Route::get('sponsors', App\Livewire\Eventner\Sponsor\Index::class)->name('eventner.sponsors.index');
Route::get('tenants', App\Livewire\Eventner\Tenant\Index::class)->name('eventner.tenants.index');
Route::get('finance', App\Livewire\Eventner\FinanceDashboard::class)->name('eventner.finance.index');
Route::get('finance/pdf', [App\Http\Controllers\Eventner\FinanceDashboardController::class, 'downloadPdf'])->name('eventner.finance.pdf');
Route::get('event-qr', App\Livewire\Eventner\EventQr::class)->name('eventner.event-qr.index');
Route::get('certificate', App\Livewire\Eventner\Certificate\Templates::class)->name('eventner.certificate.index');
Route::get('notifications', App\Livewire\Eventner\Notification\Index::class)->name('eventner.notification.index');
Route::get('certificate/{template}/editor', App\Livewire\Eventner\Certificate\Editor::class)->name('eventner.certificate.editor');
Route::get('certificate/pdf', [App\Http\Controllers\Eventner\CertificateController::class, 'downloadPdf'])->name('eventner.certificate.pdf');
