<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/.well-known/assetlinks.json', App\Http\Controllers\Public\AssetLinksController::class)
    ->name('well-known.assetlinks');

Route::get('/', App\Livewire\Public\LandingPage::class)->name('landing');
Route::get('/pricing', App\Livewire\Public\PricingPage::class)->name('pricing');
// Katalog fitur lengkap. Landing hanya menampilkan sembilan ringkasannya;
// daftar penuhnya hidup di sini (pola yang sama dengan /eventner).
Route::get('/fitur', App\Livewire\Public\FeaturesPage::class)->name('public.features');
// Daftar lengkap penyelenggara — tujuan "Lihat Semua" di section #eventners landing.
Route::get('/eventner', App\Livewire\Public\EventnerList::class)->name('public.eventners');
Route::get('/sitemap.xml', [App\Http\Controllers\Public\SitemapController::class, 'index'])->name('sitemap');

Route::middleware('guest')->group(function () {
    Route::get('login', App\Livewire\Auth\Login::class)->name('login');
    Route::get('register/eventner', App\Livewire\Public\EventnerRegister::class)->name('register.eventner');
});

Route::get('/event/{slug}', App\Livewire\Public\EventDetail::class)->name('event.detail');
Route::get('/event/{slug}/participant', App\Livewire\Public\EventParticipant::class)->name('event.participant');
Route::get('/event/{slug}/rundown', App\Livewire\Public\EventRundown::class)->name('event.rundown');
// Denah lapangan yang sudah diterbitkan panitia; draf ditolak oleh komponennya.
Route::get('/event/{slug}/denah', App\Livewire\Public\EventLayout::class)->name('event.denah');
// Tautan langsung ke satu denah, mis. dari grup WA panitia.
Route::get('/event/{slug}/denah/{layout}', App\Livewire\Public\EventLayout::class)->name('event.denah.satu');
Route::get('/event/{slug}/results', App\Livewire\Public\EventResult::class)->name('event.results');
Route::get('/event/{slug}/results/{registration}', App\Livewire\Public\EventResultDetail::class)->name('event.results.detail');

// Hall of Fame — rekap juara lintas event satu penyelenggara (host utama
// saja: subdomain melayani satu event, rekap lintas event tak relevan).
Route::get('/hall-of-fame/{penyelenggara}', App\Livewire\Public\HallOfFame::class)->name('public.hall-of-fame');

// Voting Routes
Route::get('/event/{slug}/vote', App\Livewire\Public\EventVote::class)->name('event.vote');
Route::post('/webhook/autogopay', [App\Http\Controllers\Webhook\AutoGoPayWebhookController::class, 'handle']);
Route::get('/event/{slug}/ticket', App\Livewire\Public\EventTicket::class)->name('event.ticket');
Route::get('/event/{slug}/ticket/{orderCode}/pdf', [App\Http\Controllers\Public\TicketPdfController::class, 'download'])->name('event.ticket.pdf');
Route::get('/scan/{token}', App\Livewire\Public\Checkin\Scan::class)->name('event.checkin.scan');
Route::get('/daftar-ulang/scan/{token}', App\Livewire\Public\DaftarUlang\Scan::class)->name('daftar-ulang.scan');
Route::get('/dp-pos/{pos}/{token}', App\Livewire\Public\Dp\Pos::class)->name('dp.pos');
Route::get('/dp-mc/{token}', App\Livewire\Public\Dp\McBoard::class)->name('dp.mc');
Route::get('/event/{slug}/register', App\Livewire\Public\Registration\Create::class)->name('event.register');
Route::get('/event/{slug}/drawing', App\Livewire\Eventner\Drawing\Spin::class)->name('event.drawing.spin');
Route::get('/event/{slug}/drawing-results', App\Livewire\Eventner\Drawing\Results::class)->name('event.drawing.results');

// Penilaian juri via tablet. Token = secret, tanpa login (pola sama /scan/{token}).
// Halaman sebenarnya hidup di host entry (routes/entry.php, nama route
// 'judge.scoring'); dua alamat di bawah ini hanya jalur masuk lama supaya
// link/QR yang sudah dicetak tetap bekerja — di-redirect 301 ke host entry.
Route::middleware(App\Http\Middleware\RedirectJudgeEntryHost::class)->group(function () {
    Route::get('/juri/{token}', App\Livewire\Public\JudgeScoring\Index::class)->name('judge.scoring.legacy');
    Route::get('/juri/{token}/voice', App\Livewire\Public\JudgeScoring\Index::class)->name('judge.scoring.voice.legacy');
    Route::get('/voice-note/{token}', App\Livewire\Public\JudgeScoring\Index::class)->name('judge.voice.legacy');
    Route::get('/event/{slug}/juri/{token}', App\Livewire\Public\JudgeScoring\Index::class)->name('judge.scoring.legacy.slug');
    Route::get('/event/{slug}/juri/{token}/voice', App\Livewire\Public\JudgeScoring\Index::class)->name('judge.scoring.voice.legacy.slug');
});

Route::get('/reg/{token}', App\Livewire\Public\MagicLink\Registration::class)->name('magic.link');
Route::get('/reg/{token}/pdf', [App\Http\Controllers\Eventner\ParticipantController::class, 'downloadFormulir'])->name('magic.link.formulir');
Route::get('/reg/{token}/invoice', [App\Http\Controllers\Eventner\ParticipantController::class, 'downloadInvoiceByToken'])->name('magic.link.invoice');
Route::get('/reg/{token}/certificate', [App\Http\Controllers\Eventner\CertificateController::class, 'downloadCertificateByToken'])->name('magic.link.certificate');
// Unggah/batal berkas field pendaftaran (field builder). Endpoint HTTP, bukan
// Livewire: properti upload Livewire harus ada saat compile sedangkan field
// berkas jumlahnya dinamis. Kredensialnya magic_token di URL.
Route::post('/reg/{token}/field/{fieldId}', [App\Http\Controllers\Public\RegistrationFieldUploadController::class, 'store'])->name('magic.link.field.upload');
Route::delete('/reg/{token}/field/{fieldId}', [App\Http\Controllers\Public\RegistrationFieldUploadController::class, 'destroy'])->name('magic.link.field.destroy');
// Sertifikat per mata lomba: sertifikat HANYA untuk satu registrasi ini
// (tanpa perlu token registrasi pasukan juara tsb).
Route::get('/reg/{token}/{competitionCategory}/certificate', [App\Http\Controllers\Eventner\CertificateController::class, 'downloadCertificateByToken'])->name('magic.link.certificate.category');
// Laman & endpoint terpisah per pasukan (/reg/{token}/A, /reg/{token}/B, …)
// agar state & unggahan antar pasukan terisolasi penuh. Ditaruh setelah rute
// literal (/pdf, /invoice, /certificate) agar tidak menimpa segmen tetapnya.
Route::get('/reg/{token}/{pasukan}/pdf', [App\Http\Controllers\Eventner\ParticipantController::class, 'downloadFormulir'])
    ->where('pasukan', '[A-Za-z0-9_-]+')
    ->name('magic.link.pasukan.formulir');
Route::post('/reg/{token}/{pasukan}/field/{fieldId}', [App\Http\Controllers\Public\RegistrationFieldUploadController::class, 'storeForPasukan'])
    ->where('pasukan', '[A-Za-z0-9_-]+')
    ->name('magic.link.pasukan.field.upload');
Route::delete('/reg/{token}/{pasukan}/field/{fieldId}', [App\Http\Controllers\Public\RegistrationFieldUploadController::class, 'destroyForPasukan'])
    ->where('pasukan', '[A-Za-z0-9_-]+')
    ->name('magic.link.pasukan.field.destroy');
Route::get('/reg/{token}/{pasukan}', App\Livewire\Public\MagicLink\Registration::class)
    ->where('pasukan', '[A-Za-z0-9_-]+')
    ->name('magic.link.pasukan');
Route::get('/scoreboard/{scoringCode}', App\Livewire\Public\Scoreboard\Index::class)->name('public.scoreboard');
Route::get('/scoreboard/{scoringCode}/category/{competitionCategoryId}', App\Livewire\Public\Scoreboard\Index::class)->name('public.scoreboard.category');
Route::get('/scoreboard/{scoringCode}/champion/{championCategoryId}', App\Livewire\Public\Scoreboard\Index::class)->name('public.scoreboard.champion');
Route::get('/champions/{scoringCode}', App\Livewire\Public\Champions\Index::class)->name('public.champions');

// Livestream Overlay
Route::get('/event/{slug}/overlay', App\Livewire\Public\LivestreamOverlay::class)->name('event.overlay');

// Videotron Display — layar big-screen venue (beda kasus dari overlay OBS)
Route::get('/event/{slug}/videotron', App\Livewire\Public\VideotronDisplay::class)->name('event.videotron');
Route::get('/event/{slug}/videotron-juara', App\Livewire\Public\ChampionVideotron::class)->name('event.videotron-juara');

// Legal & Support Pages
Route::get('/privacy', App\Livewire\Public\PrivacyPolicy::class)->name('privacy');
Route::get('/terms', App\Livewire\Public\TermsConditions::class)->name('terms');
Route::get('/help', App\Livewire\Public\HelpSupport::class)->name('help');

Route::middleware(['auth:web'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('dashboard', App\Livewire\Dashboard\Index::class)->name('dashboard');
    Route::get('upgrade', App\Livewire\Eventner\Settings\Billing\Upgrade::class)->name('eventner.billing.upgrade');
});

// Juknis Download
Route::get('/event/{slug}/juknis', [App\Http\Controllers\Public\PublicJuknisController::class, 'downloadJuknis'])->name('event.juknis');

// Unduh dokumen unggahan panitia. Lewat controller, bukan asset('storage/...'),
// karena .doc/.xlsx harus diunduh sebagai lampiran — URL storage langsung akan
// dirender browser dan gagal.
Route::get('/event/{slug}/dokumen/{document}', [App\Http\Controllers\Public\PublicJuknisController::class, 'downloadDocument'])->name('event.documents.download');

// Dokumentasi REST API interaktif (Swagger UI + OpenAPI 3.0.3 JSON)
Route::get('/api/docs', [App\Http\Controllers\Api\SwaggerController::class, 'ui'])->name('api.docs.ui');
Route::get('/api/docs/openapi.json', [App\Http\Controllers\Api\SwaggerController::class, 'spec'])->name('api.docs.spec');
