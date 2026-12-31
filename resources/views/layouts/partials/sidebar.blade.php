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
          @php
            $ev = auth()->user()->eventner;
            $paymentPendingCount = $ev
                ? \App\Models\RegistrationPayment::where('status', \App\Models\RegistrationPayment::STATUS_PENDING)
                    ->whereHas('registration', fn ($q) => $q->where('eventner_id', $ev->id))
                    ->count()
                : 0;

            $isHariHRoute = request()->routeIs([
                'eventner.command-center.*',
                'eventner.participants.*',
                'eventner.barracks.*',
                'eventner.daftar-ulang.*',
                'eventner.dp-absensi.*',
                'eventner.drawing.*',
                'eventner.schedule.*',
                'eventner.rundown.*',
                'eventner.magic-links.*',
                'eventner.judges.*',
                'eventner.format-nilai.*',
                'eventner.scoring.*',
                'eventner.score-recap.*',
                'eventner.champion-categories.*',
                'eventner.certificate.*',
                'eventner.livestream.*',
            ]);

            $isPublikRoute = request()->routeIs([
                'eventner.tickets.*',
                'eventner.vote-results.*',
                'eventner.vote-transactions.*',
                'eventner.vote-comments.*',
                'eventner.vote-booster.*',
                'eventner.vote-settings.*',
                'eventner.event-qr.*',
                'eventner.documents.*',
                'eventner.gallery.*',
                'eventner.faq.*',
                'eventner.sponsors.*',
                'eventner.tenants.*',
                'eventner.notification.*',
            ]);

            $activePhase = $isHariHRoute ? 'harih' : ($isPublikRoute ? 'publik' : 'pra');
          @endphp

          {{-- Kotak Cari Menu Cepat (lintas semua fase) --}}
          <li class="ev-sb-search-item px-2 pt-2 pb-1">
            <div class="ev-sb-search-box">
              <i class="ti ti-search ev-sb-search-ico" aria-hidden="true"></i>
              <input type="text"
                     id="evSidebarSearch"
                     class="form-control form-control-sm ev-sb-search-input"
                     placeholder="Cari menu (mis. barak, juri, vote)..."
                     autocomplete="off"
                     aria-label="Cari menu sidebar Eventner">
              <button type="button" id="evSidebarSearchClear" class="ev-sb-search-clear" aria-label="Hapus pencarian menu" hidden>
                <i class="ti ti-x" aria-hidden="true"></i>
              </button>
            </div>
            <div id="evSidebarSearchEmpty" class="ev-sb-search-empty small text-muted px-2 pt-2" hidden>
              Menu tidak ditemukan.
            </div>
          </li>

          {{-- Tab Fase Kerja (Opsi B: ikon dengan tooltip) --}}
          <li class="ev-sb-phase-item px-2 py-2" data-sb-phase-bar>
            <div class="ev-sb-phase-tabs" role="tablist" aria-label="Pilih fase kerja sidebar">
              <button type="button"
                      role="tab"
                      class="ev-sb-phase-btn {{ $activePhase === 'pra' ? 'is-active' : '' }}"
                      aria-selected="{{ $activePhase === 'pra' ? 'true' : 'false' }}"
                      aria-label="Pra-Lomba: Persiapan dan Keuangan"
                      data-bs-toggle="tooltip"
                      data-bs-placement="bottom"
                      data-bs-title="Pra-Lomba"
                      data-sb-phase-tab="pra">
                <i class="ti ti-clipboard-list ev-sb-phase-ico" aria-hidden="true"></i>
                @if($paymentPendingCount > 0)
                  <span class="ev-sb-phase-dot" aria-label="{{ $paymentPendingCount }} pembayaran menunggu"></span>
                @endif
              </button>
              <button type="button"
                      role="tab"
                      class="ev-sb-phase-btn {{ $activePhase === 'harih' ? 'is-active' : '' }}"
                      aria-selected="{{ $activePhase === 'harih' ? 'true' : 'false' }}"
                      aria-label="Hari-H: Operasional, Penilaian, dan Siaran"
                      data-bs-toggle="tooltip"
                      data-bs-placement="bottom"
                      data-bs-title="Hari-H"
                      data-sb-phase-tab="harih">
                <i class="ti ti-flag ev-sb-phase-ico" aria-hidden="true"></i>
              </button>
              <button type="button"
                      role="tab"
                      class="ev-sb-phase-btn {{ $activePhase === 'publik' ? 'is-active' : '' }}"
                      aria-selected="{{ $activePhase === 'publik' ? 'true' : 'false' }}"
                      aria-label="Publik: Tiket, Voting, dan Promosi"
                      data-bs-toggle="tooltip"
                      data-bs-placement="bottom"
                      data-bs-title="Publik"
                      data-sb-phase-tab="publik">
                <i class="ti ti-world ev-sb-phase-ico" aria-hidden="true"></i>
              </button>
            </div>
          </li>

          {{-- ============================================ --}}
          {{-- FASE 1: PRA-LOMBA (PERSIAPAN & KEUANGAN) --}}
          {{-- ============================================ --}}
          <li class="nav-small-cap" data-sb-phase="pra" data-sb-cap {{ $activePhase === 'pra' ? '' : 'hidden' }}>
            <i class="ti ti-dots nav-small-cap-icon fs-4" aria-hidden="true"></i>
            <span class="hide-menu">Persiapan Event</span>
          </li>
          <li class="sidebar-item" data-sb-phase="pra" data-sb-item data-sb-label="kesiapan event readiness checklist" {{ $activePhase === 'pra' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.readiness.*') ? 'active' : '' }}" href="{{ route('eventner.readiness.index') }}">
              <span><i class="ti ti-list-check" aria-hidden="true"></i></span>
              <span class="hide-menu">Kesiapan Event</span>
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="pra" data-sb-item data-sb-label="profil event pengaturan tema coming soon waitlist" {{ $activePhase === 'pra' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.profile.*') ? 'active' : '' }}" href="{{ route('eventner.profile.index') }}">
              <span><i class="ti ti-home-cog" aria-hidden="true"></i></span>
              <span class="hide-menu">Profil Event</span>
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="pra" data-sb-item data-sb-label="kategori lomba tingkat grup seri kuota biaya" {{ $activePhase === 'pra' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.competition-categories.*') ? 'active' : '' }}" href="{{ route('eventner.competition-categories.index') }}">
              <span><i class="ti ti-layers-intersect" aria-hidden="true"></i></span>
              <span class="hide-menu">Kategori Lomba</span>
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="pra" data-sb-item data-sb-label="tempat lomba venue lokasi" {{ $activePhase === 'pra' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.venues.*') ? 'active' : '' }}" href="{{ route('eventner.venues.index') }}">
              <span><i class="ti ti-map-pin" aria-hidden="true"></i></span>
              <span class="hide-menu">Tempat Lomba</span>
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="pra" data-sb-item data-sb-label="denah lapangan layout arena" {{ $activePhase === 'pra' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.denah.*') ? 'active' : '' }}" href="{{ route('eventner.denah.index') }}">
              <span><i class="ti ti-layout-board-split" aria-hidden="true"></i></span>
              <span class="hide-menu">Denah Lapangan</span>
              @if($ev && !$ev->canAccessFeature('layout')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="pra" data-sb-item data-sb-label="field pendaftaran formulir builder" {{ $activePhase === 'pra' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.registration-fields.*') ? 'active' : '' }}" href="{{ route('eventner.registration-fields.index') }}">
              <span><i class="ti ti-forms" aria-hidden="true"></i></span>
              <span class="hide-menu">Field Pendaftaran</span>
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="pra" data-sb-item data-sb-label="ttd stempel tanda tangan" {{ $activePhase === 'pra' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.signatures.*') ? 'active' : '' }}" href="{{ route('eventner.signatures.index') }}">
              <span><i class="ti ti-signature" aria-hidden="true"></i></span>
              <span class="hide-menu">TTD &amp; Stempel</span>
            </a>
          </li>

          <li class="nav-small-cap" data-sb-phase="pra" data-sb-cap {{ $activePhase === 'pra' ? '' : 'hidden' }}>
            <i class="ti ti-dots nav-small-cap-icon fs-4" aria-hidden="true"></i>
            <span class="hide-menu">Keuangan &amp; Akun</span>
          </li>
          <li class="sidebar-item" data-sb-phase="pra" data-sb-item data-sb-label="dashboard keuangan pembayaran verifikasi dp lunas" {{ $activePhase === 'pra' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.finance.*') ? 'active' : '' }}" href="{{ route('eventner.finance.index') }}">
              <span><i class="ti ti-wallet" aria-hidden="true"></i></span>
              <span class="hide-menu">Dashboard Keuangan</span>
              @if($paymentPendingCount > 0)
                <span class="badge bg-warning text-dark rounded-pill ms-auto">{{ $paymentPendingCount }}</span>
              @endif
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="pra" data-sb-item data-sb-label="rekening bank transfer" {{ $activePhase === 'pra' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.bank-accounts.*') ? 'active' : '' }}" href="{{ route('eventner.bank-accounts.index') }}">
              <span><i class="ti ti-building-bank" aria-hidden="true"></i></span>
              <span class="hide-menu">Rekening Bank</span>
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="pra" data-sb-item data-sb-label="activity log riwayat aktivitas" {{ $activePhase === 'pra' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.activity-log.*') ? 'active' : '' }}" href="{{ route('eventner.activity-log.index') }}">
              <span><i class="ti ti-history" aria-hidden="true"></i></span>
              <span class="hide-menu">Activity Log</span>
              @if($ev && !$ev->canAccessFeature('activity_log')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>
          @if($ev && $ev->registration_paid_at === null)
            <li class="sidebar-item" data-sb-phase="pra" data-sb-item data-sb-label="upgrade paket billing langganan" {{ $activePhase === 'pra' ? '' : 'hidden' }}>
              <a class="sidebar-link {{ request()->routeIs('eventner.billing.*') ? 'active' : '' }}" href="{{ route('eventner.billing.upgrade') }}">
                <span><i class="ti ti-credit-card" aria-hidden="true"></i></span>
                <span class="hide-menu">Upgrade Paket</span>
              </a>
            </li>
          @endif

          {{-- ============================================ --}}
          {{-- FASE 2: HARI-H (LAPANGAN, PENILAIAN, SIARAN) --}}
          {{-- ============================================ --}}
          <li class="nav-small-cap" data-sb-phase="harih" data-sb-cap {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <i class="ti ti-dots nav-small-cap-icon fs-4" aria-hidden="true"></i>
            <span class="hide-menu">Operasional Lapangan</span>
          </li>
          <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="pusat kendali hari h command center" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.command-center.*') ? 'active' : '' }}" href="{{ route('eventner.command-center.index') }}">
              <span><i class="ti ti-radar-2" aria-hidden="true"></i></span>
              <span class="hide-menu">Pusat Kendali Hari H</span>
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="daftar peserta pasukan sekolah berkas" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.participants.*') ? 'active' : '' }}" href="{{ route('eventner.participants.index') }}">
              <span><i class="ti ti-users" aria-hidden="true"></i></span>
              <span class="hide-menu">Daftar Peserta</span>
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="barak peserta ruang istirahat" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.barracks.*') ? 'active' : '' }}" href="{{ route('eventner.barracks.index') }}">
              <span><i class="ti ti-home-2" aria-hidden="true"></i></span>
              <span class="hide-menu">Barak Peserta</span>
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="daftar ulang meja kehadiran scan qr" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.daftar-ulang.*') ? 'active' : '' }}" href="{{ route('eventner.daftar-ulang.index') }}">
              <span><i class="ti ti-clipboard-check" aria-hidden="true"></i></span>
              <span class="hide-menu">Daftar Ulang</span>
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="pos dp absensi layar mc dp1 dp2" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.dp-absensi.*') ? 'active' : '' }}" href="{{ route('eventner.dp-absensi.index') }}">
              <span><i class="ti ti-camera" aria-hidden="true"></i></span>
              <span class="hide-menu">Pos DP &amp; Layar MC</span>
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="drawing undian nomor tampil" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.drawing.*') ? 'active' : '' }}" href="{{ route('eventner.drawing.index') }}">
              <span><i class="ti ti-arrows-shuffle" aria-hidden="true"></i></span>
              <span class="hide-menu">Drawing / Undian</span>
              @if($ev && !$ev->canAccessFeature('drawing')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="jadwal pertandingan schedule" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.schedule.*') ? 'active' : '' }}" href="{{ route('eventner.schedule.index') }}">
              <span><i class="ti ti-calendar-time" aria-hidden="true"></i></span>
              <span class="hide-menu">Jadwal Pertandingan</span>
              @if($ev && !$ev->canAccessFeature('schedule')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="rundown acara susunan waktu" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.rundown.*') ? 'active' : '' }}" href="{{ route('eventner.rundown.index') }}">
              <span><i class="ti ti-list-details" aria-hidden="true"></i></span>
              <span class="hide-menu">Rundown Acara</span>
              @if($ev && !$ev->canAccessFeature('rundown')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="pusat magic link tautan petugas juri" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.magic-links.*') ? 'active' : '' }}" href="{{ route('eventner.magic-links.index') }}">
              <span><i class="ti ti-link" aria-hidden="true"></i></span>
              <span class="hide-menu">Pusat Magic Link</span>
            </a>
          </li>

          <li class="nav-small-cap" data-sb-phase="harih" data-sb-cap {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <i class="ti ti-dots nav-small-cap-icon fs-4" aria-hidden="true"></i>
            <span class="hide-menu">Penilaian &amp; Juara</span>
          </li>
          <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="daftar juri kartu akses" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.judges.*') ? 'active' : '' }}" href="{{ route('eventner.judges.index') }}">
              <span><i class="ti ti-user-check" aria-hidden="true"></i></span>
              <span class="hide-menu">Daftar Juri</span>
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="format penilaian rubrik kriteria pengurangan" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs(['eventner.format-nilai.builder','eventner.format-nilai.copy-form','eventner.format-nilai.copy-execute','eventner.format-nilai.pdf','eventner.format-nilai.pdf-child','eventner.format-nilai.download','eventner.format-nilai.download-pdf','eventner.format-nilai.template']) ? 'active' : '' }}" href="{{ route('eventner.format-nilai.builder') }}">
              <span><i class="ti ti-checklist" aria-hidden="true"></i></span>
              <span class="hide-menu">Format Penilaian</span>
              @if($ev && !$ev->canAccessFeature('format_nilai')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="input nilai scoring perbandingan juri" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.scoring.*') ? 'active' : '' }}" href="{{ route('eventner.scoring.index') }}">
              <span><i class="ti ti-pencil" aria-hidden="true"></i></span>
              <span class="hide-menu">Input Nilai</span>
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="rekap nilai skor peringkat" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.score-recap.*') ? 'active' : '' }}" href="{{ route('eventner.score-recap.index') }}">
              <span><i class="ti ti-chart-bar" aria-hidden="true"></i></span>
              <span class="hide-menu">Rekap Nilai</span>
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="kategori juara piala berita acara" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.champion-categories.*') ? 'active' : '' }}" href="{{ route('eventner.champion-categories.index') }}">
              <span><i class="ti ti-trophy" aria-hidden="true"></i></span>
              <span class="hide-menu">Kategori Juara</span>
              @if($ev && !$ev->canAccessFeature('champion_categories')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="sertifikat e-sertifikat piagam template" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.certificate.*') ? 'active' : '' }}" href="{{ route('eventner.certificate.index') }}">
              <span><i class="ti ti-certificate" aria-hidden="true"></i></span>
              <span class="hide-menu">Sertifikat</span>
              @if($ev && !$ev->canAccessFeature('certificate')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>

          <li class="nav-small-cap" data-sb-phase="harih" data-sb-cap {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <i class="ti ti-dots nav-small-cap-icon fs-4" aria-hidden="true"></i>
            <span class="hide-menu">Layar &amp; Siaran</span>
          </li>
          <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="livestream overlay obs youtube" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.livestream.*') ? 'active' : '' }}" href="{{ route('eventner.livestream.index') }}">
              <span><i class="ti ti-video" aria-hidden="true"></i></span>
              <span class="hide-menu">Livestream Overlay</span>
              @if($ev && !$ev->canAccessFeature('livestream')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="videotron display layar panggung" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
            <a class="sidebar-link" href="{{ event_url($ev, 'videotron') }}?mode=loop" target="_blank" rel="noopener">
              <span><i class="ti ti-device-tv" aria-hidden="true"></i></span>
              <span class="hide-menu">Videotron Display</span>
              <i class="ti ti-external-link ms-auto text-muted ev-sb-ext" aria-hidden="true"></i>
            </a>
          </li>
          @if($ev && $ev->scoring_code)
            <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="live scoreboard papan skor" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
              <a class="sidebar-link" href="{{ route('public.scoreboard', $ev->scoring_code) }}" target="_blank" rel="noopener">
                <span><i class="ti ti-presentation" aria-hidden="true"></i></span>
                <span class="hide-menu">Live Scoreboard</span>
                <i class="ti ti-external-link ms-auto text-muted ev-sb-ext" aria-hidden="true"></i>
              </a>
            </li>
            <li class="sidebar-item" data-sb-phase="harih" data-sb-item data-sb-label="pengumuman juara hasil akhir" {{ $activePhase === 'harih' ? '' : 'hidden' }}>
              <a class="sidebar-link" href="{{ route('public.champions', $ev->scoring_code) }}" target="_blank" rel="noopener">
                <span><i class="ti ti-award" aria-hidden="true"></i></span>
                <span class="hide-menu">Pengumuman Juara</span>
                <i class="ti ti-external-link ms-auto text-muted ev-sb-ext" aria-hidden="true"></i>
              </a>
            </li>
          @endif

          {{-- ============================================ --}}
          {{-- FASE 3: PUBLIK (TIKET, VOTING, PROMOSI) --}}
          {{-- ============================================ --}}
          <li class="nav-small-cap" data-sb-phase="publik" data-sb-cap {{ $activePhase === 'publik' ? '' : 'hidden' }}>
            <i class="ti ti-dots nav-small-cap-icon fs-4" aria-hidden="true"></i>
            <span class="hide-menu">Tiket &amp; Voting</span>
          </li>
          <li class="sidebar-item" data-sb-phase="publik" data-sb-item data-sb-label="daftar tiket penonton checkin" {{ $activePhase === 'publik' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.tickets.index') && !request()->routeIs('eventner.tickets.settings') ? 'active' : '' }}" href="{{ route('eventner.tickets.index') }}">
              <span><i class="ti ti-receipt" aria-hidden="true"></i></span>
              <span class="hide-menu">Daftar Tiket</span>
              @if($ev && !$ev->canAccessFeature('tickets')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="publik" data-sb-item data-sb-label="pengaturan tiket harga kuota" {{ $activePhase === 'publik' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.tickets.settings') ? 'active' : '' }}" href="{{ route('eventner.tickets.settings') }}">
              <span><i class="ti ti-ticket" aria-hidden="true"></i></span>
              <span class="hide-menu">Pengaturan Tiket</span>
              @if($ev && !$ev->canAccessFeature('ticket_settings')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="publik" data-sb-item data-sb-label="hasil voting suara terfavorit" {{ $activePhase === 'publik' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.vote-results.*') ? 'active' : '' }}" href="{{ route('eventner.vote-results.index') }}">
              <span><i class="ti ti-chart-bar" aria-hidden="true"></i></span>
              <span class="hide-menu">Hasil Voting</span>
              @if($ev && !$ev->canAccessFeature('vote_results')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="publik" data-sb-item data-sb-label="transaksi voting pembayaran qris" {{ $activePhase === 'publik' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.vote-transactions.*') ? 'active' : '' }}" href="{{ route('eventner.vote-transactions.index') }}">
              <span><i class="ti ti-file-invoice" aria-hidden="true"></i></span>
              <span class="hide-menu">Transaksi Voting</span>
              @if($ev && !$ev->canAccessFeature('vote_transactions')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="publik" data-sb-item data-sb-label="komentar voting dukungan" {{ $activePhase === 'publik' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.vote-comments.*') ? 'active' : '' }}" href="{{ route('eventner.vote-comments.index') }}">
              <span><i class="ti ti-messages" aria-hidden="true"></i></span>
              <span class="hide-menu">Komentar Voting</span>
              @if($ev && !$ev->canAccessFeature('vote_comments')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="publik" data-sb-item data-sb-label="vote booster pengali suara" {{ $activePhase === 'publik' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.vote-booster.*') ? 'active' : '' }}" href="{{ route('eventner.vote-booster.index') }}">
              <span><i class="ti ti-bolt" aria-hidden="true"></i></span>
              <span class="hide-menu">Vote Booster</span>
              @if($ev && !$ev->canAccessFeature('vote_booster')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="publik" data-sb-item data-sb-label="pengaturan vote jadwal tarif" {{ $activePhase === 'publik' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.vote-settings.*') ? 'active' : '' }}" href="{{ route('eventner.vote-settings.index') }}">
              <span><i class="ti ti-settings" aria-hidden="true"></i></span>
              <span class="hide-menu">Pengaturan Vote</span>
              @if($ev && !$ev->canAccessFeature('vote_settings')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>

          <li class="nav-small-cap" data-sb-phase="publik" data-sb-cap {{ $activePhase === 'publik' ? '' : 'hidden' }}>
            <i class="ti ti-dots nav-small-cap-icon fs-4" aria-hidden="true"></i>
            <span class="hide-menu">Publik &amp; Promosi</span>
          </li>
          <li class="sidebar-item" data-sb-phase="publik" data-sb-item data-sb-label="qr link event barcode publik" {{ $activePhase === 'publik' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.event-qr.*') ? 'active' : '' }}" href="{{ route('eventner.event-qr.index') }}">
              <span><i class="ti ti-qrcode" aria-hidden="true"></i></span>
              <span class="hide-menu">QR Link Event</span>
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="publik" data-sb-item data-sb-label="juknis dokumen pdf unduhan" {{ $activePhase === 'publik' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.documents.*') ? 'active' : '' }}" href="{{ route('eventner.documents.index') }}">
              <span><i class="ti ti-file-download" aria-hidden="true"></i></span>
              <span class="hide-menu">Juknis &amp; Dokumen</span>
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="publik" data-sb-item data-sb-label="galeri foto dokumentasi" {{ $activePhase === 'publik' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.gallery.*') ? 'active' : '' }}" href="{{ route('eventner.gallery.index') }}">
              <span><i class="ti ti-photo" aria-hidden="true"></i></span>
              <span class="hide-menu">Galeri</span>
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="publik" data-sb-item data-sb-label="faq tanya jawab informasi" {{ $activePhase === 'publik' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.faq.*') ? 'active' : '' }}" href="{{ route('eventner.faq.index') }}">
              <span><i class="ti ti-info-circle" aria-hidden="true"></i></span>
              <span class="hide-menu">FAQ</span>
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="publik" data-sb-item data-sb-label="sponsor partner media" {{ $activePhase === 'publik' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.sponsors.*') ? 'active' : '' }}" href="{{ route('eventner.sponsors.index') }}">
              <span><i class="ti ti-affiliate" aria-hidden="true"></i></span>
              <span class="hide-menu">Sponsor &amp; Partner</span>
              @if($ev && !$ev->canAccessFeature('sponsors')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="publik" data-sb-item data-sb-label="tenant stand bazaar" {{ $activePhase === 'publik' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.tenants.*') ? 'active' : '' }}" href="{{ route('eventner.tenants.index') }}">
              <span><i class="ti ti-building-store" aria-hidden="true"></i></span>
              <span class="hide-menu">Tenant / Stand</span>
              @if($ev && !$ev->canAccessFeature('tenants')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>
          <li class="sidebar-item" data-sb-phase="publik" data-sb-item data-sb-label="kirim notifikasi broadcast push fcm" {{ $activePhase === 'publik' ? '' : 'hidden' }}>
            <a class="sidebar-link {{ request()->routeIs('eventner.notification.*') ? 'active' : '' }}" href="{{ route('eventner.notification.index') }}">
              <span><i class="ti ti-bell" aria-hidden="true"></i></span>
              <span class="hide-menu">Kirim Notifikasi</span>
              @if($ev && !$ev->canAccessFeature('fcm_broadcast')) <i class="ti ti-lock text-muted ms-auto ev-sb-lock" aria-hidden="true"></i> @endif
            </a>
          </li>
        @endif
      </ul>
    </nav>

    <div class="fixed-profile p-3 mx-4 mb-2 bg-secondary-subtle rounded mt-3">
      <div class="hstack gap-2">
        <div class="john-img flex-shrink-0">
          <img src="{{ asset('templates/assets/images/profile/user-1.jpg') }}" class="rounded-circle" width="40"
            height="40" alt="user" />
        </div>
        <div class="john-title min-w-0">
          <h6 class="mb-0 fs-4 fw-semibold text-truncate">{{ auth()->user()->name }}</h6>
          <span class="fs-2">{{ auth()->user()->role }}</span>
        </div>
        <div class="ms-auto d-flex align-items-center gap-1 flex-shrink-0">
          @if(auth()->user()->role === 'Eventner')
            <a href="{{ route('eventner.password.index') }}"
               class="btn btn-sm border-0 bg-transparent text-secondary p-1 {{ request()->routeIs('eventner.password.*') ? 'text-primary' : '' }}"
               aria-label="Ganti Password"
               data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Ganti Password">
              <i class="ti ti-lock fs-6" aria-hidden="true"></i>
            </a>
          @endif
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="border-0 bg-transparent text-primary p-1" tabindex="0" aria-label="Logout"
              data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Logout">
              <i class="ti ti-power fs-6" aria-hidden="true"></i>
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- ---------------------------------- -->
    <!-- End Vertical Layout Sidebar -->
    <!-- ---------------------------------- -->
  </div>
</aside>
<!--  Sidebar End -->
