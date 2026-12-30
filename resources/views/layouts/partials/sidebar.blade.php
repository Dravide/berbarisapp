<!-- Sidebar Start -->
<aside class="left-sidebar with-vertical">
  <div>
    <!-- ---------------------------------- -->
    <!-- Start Vertical Layout Sidebar -->
    <!-- ---------------------------------- -->
    <div class="brand-logo d-flex align-items-center justify-content-between">
      <a href="{{ route('dashboard') }}" class="text-nowrap logo-img">
        @php
          $logoDark = get_setting('logo_dark') ? Storage::url(get_setting('logo_dark')) : asset('templates/assets/images/logos/dark-logo.svg');
          $logoLight = get_setting('logo_light') ? Storage::url(get_setting('logo_light')) : asset('templates/assets/images/logos/light-logo.svg');
        @endphp

        <img src="{{ $logoDark }}" class="dark-logo" width="180" alt="Logo-Dark" />
        <img src="{{ $logoLight }}" class="light-logo" width="180" alt="Logo-light" />
      </a>
      <a href="javascript:void(0)" class="sidebartoggler ms-auto text-decoration-none fs-5 d-block d-xl-none" aria-label="Tutup navigasi">
        <i class="ti ti-x"></i>
      </a>
    </div>

    <nav class="sidebar-nav scroll-sidebar" data-simplebar>
      <ul id="sidebarnav">
        <!-- ---------------------------------- -->
        <!-- Home -->
        <!-- ---------------------------------- -->
        <li class="nav-small-cap">
          <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
          <span class="hide-menu">Home</span>
        </li>
        <li class="sidebar-item">
          <a class="sidebar-link {{ request()->routeIs('dashboard') || request()->routeIs('eventner.dashboard') || request()->routeIs('admin.dashboard') ? 'active' : '' }}"
            href="{{ route('dashboard') }}" aria-expanded="false">
            <span>
              <i class="ti ti-aperture"></i>
            </span>
            <span class="hide-menu">Dashboard</span>
          </a>
        </li>

        @if(auth()->user()->role === 'Admin')
          {{-- ============================================ --}}
          {{-- MANAJEMEN UTAMA --}}
          {{-- ============================================ --}}
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Manajemen</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.health-monitor') ? 'active' : '' }}"
              href="{{ route('admin.health-monitor') }}" aria-expanded="false">
              <span>
                <i class="ti ti-activity-heartbeat"></i>
              </span>
              <span class="hide-menu">Radar Kesehatan</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.eventner.pending') ? 'active' : '' }}"
              href="{{ route('admin.eventner.pending') }}" aria-expanded="false">
              <span>
                <i class="ti ti-user-plus"></i>
              </span>
              <span class="hide-menu">Pendaftaran Eventner</span>
              @php $pendingCount = \App\Models\Eventner::where('status', 'pending')->count(); @endphp
              @if($pendingCount > 0)
                <span class="badge bg-danger rounded-pill ms-auto">{{ $pendingCount }}</span>
              @endif
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.eventner.index') || request()->routeIs('admin.eventner.show') || request()->routeIs('admin.eventner.penilaian') || request()->routeIs('admin.eventner.struktur') || request()->routeIs('admin.eventner.modul') ? 'active' : '' }}"
              href="{{ route('admin.eventner.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-building"></i>
              </span>
              <span class="hide-menu">Eventner Aktif</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
              href="{{ route('admin.users.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-user-circle"></i>
              </span>
              <span class="hide-menu">Manajemen User</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.schools.*') ? 'active' : '' }}"
              href="{{ route('admin.schools.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-school"></i>
              </span>
              <span class="hide-menu">Data Sekolah</span>
            </a>
          </li>

          {{-- ============================================ --}}
          {{-- BISNIS & KONTEN --}}
          {{-- ============================================ --}}
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Bisnis &amp; Konten</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.revenue') ? 'active' : '' }}"
              href="{{ route('admin.revenue') }}" aria-expanded="false">
              <span>
                <i class="ti ti-chart-arcs"></i>
              </span>
              <span class="hide-menu">Pendapatan Platform</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.pricing-settings') ? 'active' : '' }}"
              href="{{ route('admin.pricing-settings') }}" aria-expanded="false">
              <span>
                <i class="ti ti-cash"></i>
              </span>
              <span class="hide-menu">Harga &amp; Paket</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.vouchers') ? 'active' : '' }}"
              href="{{ route('admin.vouchers') }}" aria-expanded="false">
              <span>
                <i class="ti ti-ticket"></i>
              </span>
              <span class="hide-menu">Kode Promo</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.eo-inquiries') ? 'active' : '' }}"
              href="{{ route('admin.eo-inquiries') }}" aria-expanded="false">
              <span>
                <i class="ti ti-message-2"></i>
              </span>
              <span class="hide-menu">Pengajuan EO</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.settings.landing-page') ? 'active' : '' }}"
              href="{{ route('admin.settings.landing-page') }}" aria-expanded="false">
              <span>
                <i class="ti ti-layout"></i>
              </span>
              <span class="hide-menu">Landing Page</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.landing-partners') ? 'active' : '' }}"
              href="{{ route('admin.landing-partners') }}" aria-expanded="false">
              <span>
                <i class="ti ti-heart-handshake"></i>
              </span>
              <span class="hide-menu">Sponsor Landing</span>
            </a>
          </li>

          {{-- ============================================ --}}
          {{-- SISTEM & LOG --}}
          {{-- ============================================ --}}
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Sistem &amp; Log</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.settings.index') && !request()->routeIs('admin.settings.landing-page') ? 'active' : '' }}"
              href="{{ route('admin.settings.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-settings"></i>
              </span>
              <span class="hide-menu">Pengaturan Situs</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.audit-log') ? 'active' : '' }}"
              href="{{ route('admin.audit-log') }}" aria-expanded="false">
              <span>
                <i class="ti ti-history"></i>
              </span>
              <span class="hide-menu">Audit Log</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.error-log') ? 'active' : '' }}"
              href="{{ route('admin.error-log') }}" aria-expanded="false">
              <span>
                <i class="ti ti-bug"></i>
              </span>
              <span class="hide-menu">Log Error</span>
            </a>
          </li>
        @endif

        @if(auth()->user()->role === 'Eventner')
          @php $ev = auth()->user()->eventner; @endphp

          {{-- ============================================ --}}
          {{-- 1. PERSIAPAN EVENT --}}
          {{-- ============================================ --}}
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Persiapan Event</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.readiness.*') ? 'active' : '' }}"
              href="{{ route('eventner.readiness.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-list-check"></i>
              </span>
              <span class="hide-menu">Kesiapan Event</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.profile.*') ? 'active' : '' }}"
              href="{{ route('eventner.profile.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-home-cog"></i>
              </span>
              <span class="hide-menu">Profil Event</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.competition-categories.*') ? 'active' : '' }}"
              href="{{ route('eventner.competition-categories.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-layers-intersect"></i>
              </span>
              <span class="hide-menu">Kategori Lomba</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.venues.*') ? 'active' : '' }}"
              href="{{ route('eventner.venues.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-map-pin"></i>
              </span>
              <span class="hide-menu">Tempat Lomba</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.denah.*') ? 'active' : '' }}"
              href="{{ route('eventner.denah.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-layout-board-split"></i>
              </span>
              <span class="hide-menu">Denah Lapangan</span>
              @if($ev && !$ev->canAccessFeature('layout')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.registration-fields.*') ? 'active' : '' }}"
              href="{{ route('eventner.registration-fields.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-forms"></i>
              </span>
              <span class="hide-menu">Field Pendaftaran</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.judges.*') ? 'active' : '' }}"
              href="{{ route('eventner.judges.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-user-check"></i>
              </span>
              <span class="hide-menu">Daftar Juri</span>
            </a>
          </li>

          {{-- ============================================ --}}
          {{-- 2. PESERTA & HARI-H --}}
          {{-- ============================================ --}}
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Peserta &amp; Hari-H</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.command-center.*') ? 'active' : '' }}"
              href="{{ route('eventner.command-center.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-radar-2"></i>
              </span>
              <span class="hide-menu">Pusat Kendali Hari H</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.participants.*') ? 'active' : '' }}"
              href="{{ route('eventner.participants.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-users"></i>
              </span>
              <span class="hide-menu">Daftar Peserta</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.barracks.*') ? 'active' : '' }}"
              href="{{ route('eventner.barracks.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-home-2"></i>
              </span>
              <span class="hide-menu">Barak Peserta</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.daftar-ulang.*') ? 'active' : '' }}"
              href="{{ route('eventner.daftar-ulang.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-clipboard-check"></i>
              </span>
              <span class="hide-menu">Daftar Ulang</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.dp-absensi.*') ? 'active' : '' }}"
              href="{{ route('eventner.dp-absensi.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-camera"></i>
              </span>
              <span class="hide-menu">Pos DP &amp; Layar MC</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.drawing.*') ? 'active' : '' }}"
              href="{{ route('eventner.drawing.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-arrows-shuffle"></i>
              </span>
              <span class="hide-menu">Drawing / Undian</span>
              @if($ev && !$ev->canAccessFeature('drawing')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.schedule.*') ? 'active' : '' }}"
              href="{{ route('eventner.schedule.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-calendar-time"></i>
              </span>
              <span class="hide-menu">Jadwal Pertandingan</span>
              @if($ev && !$ev->canAccessFeature('schedule')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.rundown.*') ? 'active' : '' }}"
              href="{{ route('eventner.rundown.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-list-details"></i>
              </span>
              <span class="hide-menu">Rundown Acara</span>
              @if($ev && !$ev->canAccessFeature('rundown')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.magic-links.*') ? 'active' : '' }}"
              href="{{ route('eventner.magic-links.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-link"></i>
              </span>
              <span class="hide-menu">Pusat Magic Link</span>
            </a>
          </li>

          {{-- ============================================ --}}
          {{-- 3. PENILAIAN & JUARA --}}
          {{-- ============================================ --}}
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Penilaian &amp; Juara</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs(['eventner.format-nilai.builder','eventner.format-nilai.copy-form','eventner.format-nilai.copy-execute','eventner.format-nilai.pdf','eventner.format-nilai.pdf-child','eventner.format-nilai.download','eventner.format-nilai.download-pdf','eventner.format-nilai.template']) ? 'active' : '' }}"
              href="{{ route('eventner.format-nilai.builder') }}" aria-expanded="false">
              <span>
                <i class="ti ti-checklist"></i>
              </span>
              <span class="hide-menu">Format Penilaian</span>
              @if($ev && !$ev->canAccessFeature('format_nilai')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.scoring.*') ? 'active' : '' }}"
              href="{{ route('eventner.scoring.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-pencil"></i>
              </span>
              <span class="hide-menu">Input Nilai</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.score-recap.*') ? 'active' : '' }}"
              href="{{ route('eventner.score-recap.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-chart-bar"></i>
              </span>
              <span class="hide-menu">Rekap Nilai</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.champion-categories.*') ? 'active' : '' }}"
              href="{{ route('eventner.champion-categories.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-trophy"></i>
              </span>
              <span class="hide-menu">Kategori Juara</span>
              @if($ev && !$ev->canAccessFeature('champion_categories')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.certificate.*') ? 'active' : '' }}"
              href="{{ route('eventner.certificate.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-certificate"></i>
              </span>
              <span class="hide-menu">Sertifikat</span>
              @if($ev && !$ev->canAccessFeature('certificate')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>

          {{-- ============================================ --}}
          {{-- 4. KEUANGAN & TIKET --}}
          {{-- ============================================ --}}
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Keuangan &amp; Tiket</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.finance.*') ? 'active' : '' }}"
              href="{{ route('eventner.finance.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-wallet"></i>
              </span>
              <span class="hide-menu">Dashboard Keuangan</span>
              @php $paymentPendingCount = $ev ? \App\Models\RegistrationPayment::where('status', \App\Models\RegistrationPayment::STATUS_PENDING)->whereHas('registration', fn ($q) => $q->where('eventner_id', $ev->id))->count() : 0; @endphp
              @if($paymentPendingCount > 0)
                <span class="badge bg-warning rounded-pill ms-auto">{{ $paymentPendingCount }}</span>
              @endif
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.bank-accounts.*') ? 'active' : '' }}"
              href="{{ route('eventner.bank-accounts.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-building-bank"></i>
              </span>
              <span class="hide-menu">Rekening Bank</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.signatures.*') ? 'active' : '' }}"
              href="{{ route('eventner.signatures.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-signature"></i>
              </span>
              <span class="hide-menu">TTD &amp; Stempel</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.tickets.index') && !request()->routeIs('eventner.tickets.settings') ? 'active' : '' }}"
              href="{{ route('eventner.tickets.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-receipt"></i>
              </span>
              <span class="hide-menu">Daftar Tiket</span>
              @if($ev && !$ev->canAccessFeature('tickets')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.tickets.settings') ? 'active' : '' }}"
              href="{{ route('eventner.tickets.settings') }}" aria-expanded="false">
              <span>
                <i class="ti ti-ticket"></i>
              </span>
              <span class="hide-menu">Pengaturan Tiket</span>
              @if($ev && !$ev->canAccessFeature('ticket_settings')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>

          {{-- ============================================ --}}
          {{-- 5. VOTING --}}
          {{-- ============================================ --}}
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Voting</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.vote-results.*') ? 'active' : '' }}"
              href="{{ route('eventner.vote-results.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-chart-bar"></i>
              </span>
              <span class="hide-menu">Hasil Voting</span>
              @if($ev && !$ev->canAccessFeature('vote_results')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.vote-transactions.*') ? 'active' : '' }}"
              href="{{ route('eventner.vote-transactions.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-file-invoice"></i>
              </span>
              <span class="hide-menu">Transaksi Voting</span>
              @if($ev && !$ev->canAccessFeature('vote_transactions')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.vote-comments.*') ? 'active' : '' }}"
              href="{{ route('eventner.vote-comments.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-messages"></i>
              </span>
              <span class="hide-menu">Komentar Voting</span>
              @if($ev && !$ev->canAccessFeature('vote_comments')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.vote-booster.*') ? 'active' : '' }}"
              href="{{ route('eventner.vote-booster.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-bolt"></i>
              </span>
              <span class="hide-menu">Vote Booster</span>
              @if($ev && !$ev->canAccessFeature('vote_booster')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.vote-settings.*') ? 'active' : '' }}"
              href="{{ route('eventner.vote-settings.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-settings"></i>
              </span>
              <span class="hide-menu">Pengaturan Vote</span>
              @if($ev && !$ev->canAccessFeature('vote_settings')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>

          {{-- ============================================ --}}
          {{-- 6. PUBLIK & SIARAN --}}
          {{-- ============================================ --}}
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Publik &amp; Siaran</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.event-qr.*') ? 'active' : '' }}"
              href="{{ route('eventner.event-qr.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-qrcode"></i>
              </span>
              <span class="hide-menu">QR Link Event</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.documents.*') ? 'active' : '' }}"
              href="{{ route('eventner.documents.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-file-download"></i>
              </span>
              <span class="hide-menu">Juknis &amp; Dokumen</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.gallery.*') ? 'active' : '' }}"
              href="{{ route('eventner.gallery.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-photo"></i>
              </span>
              <span class="hide-menu">Galeri</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.faq.*') ? 'active' : '' }}"
              href="{{ route('eventner.faq.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-info-circle"></i>
              </span>
              <span class="hide-menu">FAQ</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.sponsors.*') ? 'active' : '' }}"
              href="{{ route('eventner.sponsors.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-affiliate"></i>
              </span>
              <span class="hide-menu">Sponsor &amp; Partner</span>
              @if($ev && !$ev->canAccessFeature('sponsors')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.tenants.*') ? 'active' : '' }}"
              href="{{ route('eventner.tenants.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-building-store"></i>
              </span>
              <span class="hide-menu">Tenant / Stand</span>
              @if($ev && !$ev->canAccessFeature('tenants')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.notification.*') ? 'active' : '' }}"
              href="{{ route('eventner.notification.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-bell"></i>
              </span>
              <span class="hide-menu">Kirim Notifikasi</span>
              @if($ev && !$ev->canAccessFeature('fcm_broadcast')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.livestream.*') ? 'active' : '' }}"
              href="{{ route('eventner.livestream.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-video"></i>
              </span>
              <span class="hide-menu">Livestream Overlay</span>
              @if($ev && !$ev->canAccessFeature('livestream')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link" href="{{ event_url($ev, 'videotron') }}?mode=loop" target="_blank" rel="noopener" aria-expanded="false">
              <span>
                <i class="ti ti-device-tv"></i>
              </span>
              <span class="hide-menu">Videotron Display</span>
            </a>
          </li>
          @if(auth()->user()->eventner && auth()->user()->eventner->scoring_code)
          <li class="sidebar-item">
            <a class="sidebar-link" href="{{ route('public.scoreboard', auth()->user()->eventner->scoring_code) }}" target="_blank" rel="noopener" aria-expanded="false">
              <span>
                <i class="ti ti-presentation"></i>
              </span>
              <span class="hide-menu">Live Scoreboard</span>
            </a>
          </li>
          @endif
          @if(auth()->user()->eventner && auth()->user()->eventner->scoring_code)
          <li class="sidebar-item">
            <a class="sidebar-link" href="{{ route('public.champions', auth()->user()->eventner->scoring_code) }}" target="_blank" rel="noopener" aria-expanded="false">
              <span>
                <i class="ti ti-trophy"></i>
              </span>
              <span class="hide-menu">Pengumuman Juara</span>
            </a>
          </li>
          @endif

          {{-- ============================================ --}}
          {{-- 7. AKUN & SISTEM --}}
          {{-- ============================================ --}}
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Akun &amp; Sistem</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.activity-log.*') ? 'active' : '' }}"
              href="{{ route('eventner.activity-log.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-history"></i>
              </span>
              <span class="hide-menu">Activity Log</span>
              @if($ev && !$ev->canAccessFeature('activity_log')) <i class="ti ti-lock text-muted ms-auto" style="font-size: 0.7rem;"></i> @endif
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('eventner.password.*') ? 'active' : '' }}"
              href="{{ route('eventner.password.index') }}" aria-expanded="false">
              <span>
                <i class="ti ti-lock"></i>
              </span>
              <span class="hide-menu">Ganti Password</span>
            </a>
          </li>
          @if($ev && $ev->registration_paid_at === null)
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('eventner.billing.*') ? 'active' : '' }}"
                href="{{ route('eventner.billing.upgrade') }}" aria-expanded="false">
                <span>
                  <i class="ti ti-credit-card"></i>
                </span>
                <span class="hide-menu">Upgrade Paket</span>
              </a>
            </li>
          @endif
        @endif
      </ul>
    </nav>

    <div class="fixed-profile p-3 mx-4 mb-2 bg-secondary-subtle rounded mt-3">
      <div class="hstack gap-3">
        <div class="john-img">
          <img src="{{ asset('templates/assets/images/profile/user-1.jpg') }}" class="rounded-circle" width="40"
            height="40" alt="user" />
        </div>
        <div class="john-title">
          <h6 class="mb-0 fs-4 fw-semibold">{{ auth()->user()->name }}</h6>
          <span class="fs-2">{{ auth()->user()->role }}</span>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="ms-auto">
          @csrf
          <button type="submit" class="border-0 bg-transparent text-primary" tabindex="0" aria-label="Logout"
            data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Logout">
            <i class="ti ti-power fs-6"></i>
          </button>
        </form>
      </div>
    </div>

    <!-- ---------------------------------- -->
    <!-- End Vertical Layout Sidebar -->
    <!-- ---------------------------------- -->
  </div>
</aside>
<!--  Sidebar End -->
