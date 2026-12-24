@php
    // Miniatur UI fitur — digambar kode, nol aset gambar. Bentuk dan alasan
    // tiap gambar ditulis di doc/landing-fitur-wireframe.html; aturan CSS-nya
    // di `@layer components` landing.css.
    //
    // Kunci miniatur = `icon` item, BUKAN judulnya: judul bisa disunting admin
    // kapan saja, dan memilih lewat judul berarti mengganti satu kata akan
    // mematikan miniatur kartu itu. `icon` sudah tersimpan di DB dan tidak
    // ikut berubah saat judul disunting.
    //
    // `miniature` (katalog /fitur, App\Support\ProductFeatures) menang atas
    // `icon` bila ada. Item landing tidak punya kunci itu sama sekali, jadi
    // sembilan item di DB menyelesaikan persis seperti sebelumnya. Sembilan
    // item katalog yang seninya sudah ada di laman depan menulis
    // `'miniature' => 'icon3.png'` dst. — nilai jelek, tapi nol duplikasi
    // cabang @case, dan yang penting: mode gagalnya tidak senyap (salah
    // ketik jatuh ke @default dan tertangkap tes).
    $judul = $item['title'] ?? 'Fitur';
    $kunci = $item['miniature'] ?? $item['icon'] ?? '';
@endphp

<div class="feat-mini" aria-hidden="true">
    @switch($kunci)
        @case('icon3.png'){{-- Tahap 01: Alur Manajemen Pendaftaran (SVG bergerak: Portal Sekolah -> Verifikasi -> QR Daftar Ulang). --}}
            <svg viewBox="0 0 600 290" preserveAspectRatio="xMidYMid meet" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-full w-full">
                <defs>
                    <filter id="fm1CardSh" x="-10%" y="-10%" width="120%" height="130%">
                        <feDropShadow dx="0" dy="6" stdDeviation="6" flood-color="#0f172a" flood-opacity="0.08"/>
                    </filter>
                    <linearGradient id="fm1ScanLine" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.1"/>
                        <stop offset="50%" stop-color="#0062ff" stop-opacity="1"/>
                        <stop offset="100%" stop-color="#38bdf8" stop-opacity="0.1"/>
                    </linearGradient>
                    <pattern id="fm1Dots" width="18" height="18" patternUnits="userSpaceOnUse">
                        <circle cx="2" cy="2" r="1" fill="#cbd5e1" opacity="0.55"/>
                    </pattern>
                </defs>
                <rect width="600" height="290" rx="10" fill="url(#fm1Dots)"/>

                <path d="M174 145 L220 145" stroke="#0062ff" stroke-width="2.5" stroke-dasharray="5 5" stroke-linecap="round">
                    <animate attributeName="stroke-dashoffset" values="20;0" dur="1.1s" repeatCount="indefinite"/>
                </path>
                <path d="M396 145 L436 145" stroke="#84cc16" stroke-width="2.5" stroke-dasharray="5 5" stroke-linecap="round">
                    <animate attributeName="stroke-dashoffset" values="20;0" dur="1.1s" repeatCount="indefinite"/>
                </path>

                {{-- Kartu 1: Portal Sekolah --}}
                <g transform="translate(18 44)" filter="url(#fm1CardSh)">
                    <animateTransform attributeName="transform" type="translate" values="18 44; 18 39; 18 44" dur="3.8s" repeatCount="indefinite"/>
                    <rect width="154" height="202" rx="14" fill="#ffffff" stroke="#e2e8f0" stroke-width="1.5"/>
                    <rect width="154" height="32" rx="14" fill="#0f172a"/>
                    <rect y="18" width="154" height="14" fill="#0f172a"/>
                    <circle cx="16" cy="16" r="4" fill="#a3e635"/>
                    <text x="27" y="20" fill="#ffffff" font-size="10.5" font-weight="700" font-family="Plus Jakarta Sans, sans-serif">Portal Sekolah</text>

                    <rect x="14" y="46" width="28" height="28" rx="8" fill="#eff6ff" stroke="#bfdbfe"/>
                    <circle cx="28" cy="57" r="5" fill="#0062ff"/>
                    <path d="M21 68 C21 63 35 63 35 68" stroke="#0062ff" stroke-width="2" stroke-linecap="round"/>
                    <rect x="50" y="50" width="82" height="7" rx="3.5" fill="#1e293b"/>
                    <rect x="50" y="62" width="54" height="5" rx="2.5" fill="#94a3b8"/>

                    <rect x="14" y="88" width="126" height="22" rx="6" fill="#f8fafc" stroke="#e2e8f0"/>
                    <rect x="22" y="96" width="76" height="6" rx="3" fill="#64748b"/>

                    <rect x="14" y="118" width="126" height="22" rx="6" fill="#f8fafc" stroke="#e2e8f0"/>
                    <rect x="22" y="126" width="58" height="6" rx="3" fill="#0062ff" opacity="0.7"/>
                    <rect x="92" y="123" width="40" height="12" rx="6" fill="#dcfce7"/>
                    <text x="102" y="132" fill="#166534" font-size="7.5" font-weight="700" font-family="Inter, sans-serif">PDF ✓</text>

                    <rect x="14" y="156" width="126" height="28" rx="8" fill="#a3e635">
                        <animate attributeName="opacity" values="1;0.78;1" dur="2.2s" repeatCount="indefinite"/>
                    </rect>
                    <text x="43" y="174" fill="#111827" font-size="10.5" font-weight="800" font-family="Plus Jakarta Sans, sans-serif">Kirim Berkas</text>
                </g>

                {{-- Kartu 2: Antrean Verifikasi --}}
                <g transform="translate(222 28)" filter="url(#fm1CardSh)">
                    <rect width="174" height="234" rx="14" fill="#ffffff" stroke="#cbd5e1" stroke-width="1.5"/>
                    <text x="16" y="26" fill="#0f172a" font-size="11.5" font-weight="800" font-family="Plus Jakarta Sans, sans-serif">Antrean Verifikasi</text>
                    <rect x="122" y="13" width="38" height="18" rx="9" fill="#eff6ff"/>
                    <text x="131" y="25" fill="#0062ff" font-size="9" font-weight="700" font-family="Inter, sans-serif">Live</text>

                    <rect x="14" y="42" width="146" height="36" rx="9" fill="#f8fafc" stroke="#e2e8f0"/>
                    <circle cx="30" cy="60" r="8" fill="#dcfce7"/>
                    <path d="M26.5 60 L29 62.5 L34 57.5" stroke="#16a34a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="46" y="53" width="62" height="6" rx="3" fill="#1e293b"/>
                    <rect x="46" y="63" width="38" height="4.5" rx="2" fill="#94a3b8"/>
                    <rect x="118" y="52" width="34" height="16" rx="8" fill="#a3e635"/>
                    <text x="128" y="63" fill="#111827" font-size="8.5" font-weight="800" font-family="Inter, sans-serif">OK</text>

                    <g>
                        <rect x="14" y="88" width="146" height="52" rx="10" fill="#eff6ff" stroke="#0062ff" stroke-width="1.6"/>
                        <circle cx="30" cy="108" r="8" fill="#0062ff">
                            <animate attributeName="fill" values="#0062ff;#0062ff;#16a34a;#16a34a;#0062ff" keyTimes="0;0.45;0.55;0.9;1" dur="3.6s" repeatCount="indefinite"/>
                        </circle>
                        <path d="M26.5 108 L29 110.5 L34 105.5" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="46" y="100" width="74" height="6.5" rx="3" fill="#0f172a"/>
                        <rect x="46" y="111" width="52" height="4.5" rx="2" fill="#64748b"/>
                        <rect x="18" y="92" width="138" height="2.5" rx="1.2" fill="url(#fm1ScanLine)">
                            <animate attributeName="y" values="92;134;92" dur="2.0s" repeatCount="indefinite"/>
                        </rect>
                        <rect x="46" y="121" width="66" height="14" rx="7" fill="#0062ff">
                            <animate attributeName="fill" values="#0062ff;#0062ff;#a3e635;#a3e635;#0062ff" keyTimes="0;0.45;0.55;0.9;1" dur="3.6s" repeatCount="indefinite"/>
                        </rect>
                        <text x="55" y="130.5" fill="#ffffff" font-size="8" font-weight="700" font-family="Inter, sans-serif">
                            Terverifikasi
                            <animate attributeName="fill" values="#ffffff;#ffffff;#111827;#111827;#ffffff" keyTimes="0;0.45;0.55;0.9;1" dur="3.6s" repeatCount="indefinite"/>
                        </text>
                    </g>

                    <rect x="14" y="150" width="146" height="32" rx="9" fill="#f8fafc" stroke="#e2e8f0"/>
                    <circle cx="30" cy="166" r="7" fill="#fef3c7"/>
                    <rect x="46" y="160" width="66" height="5.5" rx="2.5" fill="#475569"/>
                    <rect x="46" y="169" width="40" height="4" rx="2" fill="#94a3b8"/>
                    <rect x="116" y="159" width="36" height="14" rx="7" fill="#fef3c7"/>
                    <text x="122" y="168.5" fill="#92400e" font-size="7.5" font-weight="700" font-family="Inter, sans-serif">Antre</text>

                    <rect x="14" y="190" width="146" height="32" rx="9" fill="#f8fafc" stroke="#e2e8f0"/>
                    <circle cx="30" cy="206" r="7" fill="#dcfce7"/>
                    <path d="M27 206 L29.2 208 L33.5 204" stroke="#16a34a" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="46" y="200" width="58" height="5.5" rx="2.5" fill="#1e293b"/>
                    <rect x="46" y="209" width="36" height="4" rx="2" fill="#94a3b8"/>
                    <rect x="118" y="199" width="34" height="14" rx="7" fill="#a3e635"/>
                    <text x="128" y="208.5" fill="#111827" font-size="8" font-weight="800" font-family="Inter, sans-serif">OK</text>
                </g>

                {{-- Kartu 3: QR Daftar Ulang --}}
                <g transform="translate(438 56)" filter="url(#fm1CardSh)">
                    <animateTransform attributeName="transform" type="translate" values="438 56; 438 50; 438 56" begin="0.6s" dur="3.8s" repeatCount="indefinite"/>
                    <rect width="144" height="178" rx="14" fill="#ffffff" stroke="#e2e8f0" stroke-width="1.5"/>
                    <rect x="14" y="14" width="116" height="22" rx="8" fill="#ecfccb"/>
                    <text x="27" y="28.5" fill="#365314" font-size="9.5" font-weight="800" font-family="Plus Jakarta Sans, sans-serif">✓ QR Daftar Ulang</text>

                    <rect x="34" y="46" width="76" height="76" rx="10" fill="#f8fafc" stroke="#cbd5e1" stroke-width="1.5"/>
                    <rect x="44" y="56" width="18" height="18" rx="3" fill="#0f172a"/>
                    <rect x="48" y="60" width="10" height="10" rx="1.5" fill="#ffffff"/>
                    <rect x="51" y="63" width="4" height="4" fill="#0f172a"/>
                    <rect x="82" y="56" width="18" height="18" rx="3" fill="#0f172a"/>
                    <rect x="86" y="60" width="10" height="10" rx="1.5" fill="#ffffff"/>
                    <rect x="89" y="63" width="4" height="4" fill="#0f172a"/>
                    <rect x="44" y="94" width="18" height="18" rx="3" fill="#0f172a"/>
                    <rect x="48" y="98" width="10" height="10" rx="1.5" fill="#ffffff"/>
                    <rect x="51" y="101" width="4" height="4" fill="#0f172a"/>
                    <rect x="68" y="68" width="8" height="8" rx="1.5" fill="#0062ff"/>
                    <rect x="70" y="84" width="12" height="12" rx="2" fill="#0f172a"/>
                    <rect x="88" y="92" width="10" height="18" rx="2" fill="#0062ff"/>

                    <rect x="38" y="52" width="68" height="2.5" rx="1.2" fill="#0062ff" opacity="0.85">
                        <animate attributeName="y" values="52;114;52" dur="2.2s" repeatCount="indefinite"/>
                    </rect>

                    <rect x="24" y="134" width="96" height="7" rx="3.5" fill="#1e293b"/>
                    <rect x="38" y="147" width="68" height="5" rx="2.5" fill="#94a3b8"/>
                    <circle cx="122" cy="158" r="10" fill="#a3e635">
                        <animate attributeName="r" values="9;11;9" dur="1.8s" repeatCount="indefinite"/>
                    </circle>
                    <path d="M118 158 L121 161 L126.5 155" stroke="#0f172a" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
            </svg>
        @break

        @case('icon4.png'){{-- Tahap 02: Penilaian Juri Digital (SVG bergerak: Tablet Juri -> Kalkulasi Otomatis -> Rekap). --}}
            <svg viewBox="0 0 600 290" preserveAspectRatio="xMidYMid meet" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-full w-full">
                <defs>
                    <filter id="fm2CardSh" x="-10%" y="-10%" width="120%" height="130%">
                        <feDropShadow dx="0" dy="6" stdDeviation="6" flood-color="#0f172a" flood-opacity="0.08"/>
                    </filter>
                    <pattern id="fm2Dots" width="18" height="18" patternUnits="userSpaceOnUse">
                        <circle cx="2" cy="2" r="1" fill="#cbd5e1" opacity="0.55"/>
                    </pattern>
                </defs>
                <rect width="600" height="290" rx="10" fill="url(#fm2Dots)"/>

                <path d="M326 145 L388 145" stroke="#0062ff" stroke-width="2.5" stroke-dasharray="5 5" stroke-linecap="round">
                    <animate attributeName="stroke-dashoffset" values="20;0" dur="1.0s" repeatCount="indefinite"/>
                </path>

                {{-- Kiri: Tablet Input Nilai Juri --}}
                <g transform="translate(26 26)" filter="url(#fm2CardSh)">
                    <rect width="298" height="238" rx="16" fill="#0f172a"/>
                    <rect x="10" y="10" width="278" height="218" rx="10" fill="#ffffff"/>
                    <rect x="22" y="22" width="118" height="10" rx="5" fill="#1e293b"/>
                    <rect x="208" y="18" width="66" height="20" rx="10" fill="#eff6ff"/>
                    <text x="220" y="31.5" fill="#0062ff" font-size="9" font-weight="800" font-family="Inter, sans-serif">Peserta #05</text>

                    {{-- Kriteria 1 --}}
                    <rect x="22" y="52" width="252" height="44" rx="10" fill="#f8fafc" stroke="#e2e8f0"/>
                    <rect x="34" y="64" width="90" height="7" rx="3.5" fill="#334155"/>
                    <rect x="34" y="76" width="54" height="5" rx="2.5" fill="#94a3b8"/>
                    <rect x="150" y="61" width="34" height="26" rx="7" fill="#e2e8f0"/>
                    <text x="160" y="78" fill="#475569" font-size="10" font-weight="700" font-family="Inter, sans-serif">80</text>
                    <rect x="190" y="61" width="34" height="26" rx="7" fill="#0062ff">
                        <animate attributeName="opacity" values="1;0.65;1" dur="2.4s" repeatCount="indefinite"/>
                    </rect>
                    <text x="200" y="78" fill="#ffffff" font-size="10" font-weight="800" font-family="Inter, sans-serif">90</text>
                    <rect x="230" y="61" width="34" height="26" rx="7" fill="#e2e8f0"/>
                    <text x="240" y="78" fill="#475569" font-size="10" font-weight="700" font-family="Inter, sans-serif">95</text>

                    {{-- Kriteria 2 --}}
                    <rect x="22" y="106" width="252" height="44" rx="10" fill="#eff6ff" stroke="#93c5fd"/>
                    <rect x="34" y="118" width="102" height="7" rx="3.5" fill="#0f172a"/>
                    <rect x="34" y="130" width="60" height="5" rx="2.5" fill="#64748b"/>
                    <rect x="150" y="115" width="34" height="26" rx="7" fill="#ffffff" stroke="#cbd5e1"/>
                    <text x="160" y="132" fill="#475569" font-size="10" font-weight="700" font-family="Inter, sans-serif">85</text>
                    <rect x="190" y="115" width="34" height="26" rx="7" fill="#ffffff" stroke="#cbd5e1"/>
                    <text x="200" y="132" fill="#475569" font-size="10" font-weight="700" font-family="Inter, sans-serif">90</text>
                    <rect x="230" y="115" width="34" height="26" rx="7" fill="#a3e635">
                        <animate attributeName="opacity" values="0.7;1;0.7" begin="0.4s" dur="2.4s" repeatCount="indefinite"/>
                    </rect>
                    <text x="240" y="132" fill="#111827" font-size="10" font-weight="800" font-family="Inter, sans-serif">95</text>

                    {{-- Footer Simpan Nilai --}}
                    <rect x="22" y="166" width="136" height="44" rx="10" fill="#f8fafc"/>
                    <text x="34" y="182" fill="#64748b" font-size="9" font-weight="600" font-family="Inter, sans-serif">Total Juri 1</text>
                    <text x="34" y="201" fill="#0062ff" font-size="18" font-weight="800" font-family="Plus Jakarta Sans, sans-serif">92,5</text>
                    <rect x="168" y="172" width="106" height="32" rx="8" fill="#a3e635"/>
                    <text x="191" y="192" fill="#111827" font-size="10.5" font-weight="800" font-family="Plus Jakarta Sans, sans-serif">Kunci Nilai</text>
                </g>

                {{-- Kanan: Rekap Otomatis --}}
                <g transform="translate(390 48)" filter="url(#fm2CardSh)">
                    <animateTransform attributeName="transform" type="translate" values="390 48; 390 42; 390 48" dur="3.4s" repeatCount="indefinite"/>
                    <rect width="184" height="194" rx="14" fill="#ffffff" stroke="#cbd5e1" stroke-width="1.5"/>
                    <text x="18" y="28" fill="#0f172a" font-size="11.5" font-weight="800" font-family="Plus Jakarta Sans, sans-serif">Rekap Otomatis</text>
                    <rect x="18" y="42" width="148" height="24" rx="7" fill="#f8fafc"/>
                    <rect x="28" y="51" width="60" height="6" rx="3" fill="#475569"/>
                    <text x="128" y="58" fill="#0f172a" font-size="10" font-weight="800" font-family="Inter, sans-serif">92,5</text>

                    <rect x="18" y="74" width="148" height="24" rx="7" fill="#f8fafc"/>
                    <rect x="28" y="83" width="54" height="6" rx="3" fill="#475569"/>
                    <text x="128" y="90" fill="#0f172a" font-size="10" font-weight="800" font-family="Inter, sans-serif">91,0</text>

                    <rect x="18" y="106" width="148" height="24" rx="7" fill="#f8fafc"/>
                    <rect x="28" y="115" width="64" height="6" rx="3" fill="#475569"/>
                    <text x="128" y="122" fill="#0f172a" font-size="10" font-weight="800" font-family="Inter, sans-serif">94,0</text>

                    <rect x="18" y="144" width="148" height="34" rx="10" fill="#0062ff"/>
                    <text x="30" y="165" fill="#ffffff" font-size="10" font-weight="700" font-family="Inter, sans-serif">Skor Akhir</text>
                    <text x="116" y="166" fill="#a3e635" font-size="14" font-weight="800" font-family="Plus Jakarta Sans, sans-serif">277,5</text>
                </g>
            </svg>
        @break

        @case('icon5.png'){{-- Papan perolehan: panjang bar sengaja tidak rata supaya terbaca lomba. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-2/5"></span>
                <span class="feat-pill feat-pill-lime feat-end">Terkini</span>
            </div>
            <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-2/5"></span><span class="feat-ballot w-full"></span></div>
            <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-2/5"></span><span class="feat-ballot w-3/5"></span></div>
            <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-2/5"></span><span class="feat-ballot w-2/5"></span></div>
            <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-2/5"></span><span class="feat-ballot w-1/4"></span></div>
        @break

        @case('icon6.png'){{-- Kartu tiket: perforasi + QR. Bentuk ini sudah dikenali tanpa perlu dijelaskan. --}}
            <div class="feat-card">
                <div class="feat-mrow"><span class="feat-sq"></span><span class="feat-bar feat-bar-title w-3/5"></span></div>
                <span class="feat-bar feat-bar-sm w-2/5"></span>
                <span class="feat-perf"></span>
                <div class="feat-mrow">
                    <span class="feat-qr"></span>
                    <span class="feat-mcol">
                        <span class="feat-bar feat-bar-sm w-4/5"></span>
                        <span class="feat-bar feat-bar-sm w-1/2"></span>
                        <span class="feat-pill feat-pill-lime">Masuk</span>
                    </span>
                </div>
            </div>
        @break

        @case('icon7.png'){{-- Tahap 03: Live Scoreboard (SVG bergerak: Layar Papan Skor Proyektor Real-Time). --}}
            <svg viewBox="0 0 600 290" preserveAspectRatio="xMidYMid meet" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-full w-full">
                <defs>
                    <filter id="fm3CardSh" x="-10%" y="-10%" width="120%" height="130%">
                        <feDropShadow dx="0" dy="8" stdDeviation="8" flood-color="#0f172a" flood-opacity="0.16"/>
                    </filter>
                </defs>
                <g transform="translate(24 18)" filter="url(#fm3CardSh)">
                    <rect width="552" height="254" rx="16" fill="#0f172a" stroke="#334155" stroke-width="2"/>
                    <rect x="0" y="0" width="552" height="44" rx="16" fill="#1e293b"/>
                    <rect x="0" y="28" width="552" height="16" fill="#1e293b"/>
                    <circle cx="24" cy="22" r="5" fill="#ef4444">
                        <animate attributeName="opacity" values="1;0.25;1" dur="1.2s" repeatCount="indefinite"/>
                    </circle>
                    <text x="38" y="26" fill="#ffffff" font-size="12" font-weight="800" font-family="Plus Jakarta Sans, sans-serif">LIVE SCOREBOARD • PROYEKTOR ARENA</text>
                    <rect x="460" y="12" width="74" height="20" rx="10" fill="#a3e635"/>
                    <text x="477" y="25.5" fill="#111827" font-size="9.5" font-weight="800" font-family="Inter, sans-serif">REAL-TIME</text>

                    {{-- Rank 1 --}}
                    <rect x="20" y="60" width="512" height="42" rx="10" fill="#1e293b" stroke="#a3e635" stroke-width="1.5"/>
                    <rect x="30" y="69" width="24" height="24" rx="6" fill="#a3e635"/>
                    <text x="39" y="85" fill="#111827" font-size="12" font-weight="800" font-family="Plus Jakarta Sans, sans-serif">1</text>
                    <rect x="66" y="72" width="130" height="8" rx="4" fill="#ffffff"/>
                    <rect x="66" y="85" width="320" height="8" rx="4" fill="#334155"/>
                    <rect x="66" y="85" width="296" height="8" rx="4" fill="#a3e635">
                        <animate attributeName="width" values="250;305;296" dur="3.0s" repeatCount="indefinite"/>
                    </rect>
                    <text x="466" y="86" fill="#a3e635" font-size="15" font-weight="800" font-family="Plus Jakarta Sans, sans-serif">942,5</text>

                    {{-- Rank 2 --}}
                    <rect x="20" y="112" width="512" height="38" rx="10" fill="#1e293b"/>
                    <rect x="30" y="119" width="24" height="24" rx="6" fill="#38bdf8"/>
                    <text x="39" y="135" fill="#0f172a" font-size="12" font-weight="800" font-family="Plus Jakarta Sans, sans-serif">2</text>
                    <rect x="66" y="122" width="114" height="7" rx="3.5" fill="#e2e8f0"/>
                    <rect x="66" y="134" width="320" height="7" rx="3.5" fill="#334155"/>
                    <rect x="66" y="134" width="256" height="7" rx="3.5" fill="#38bdf8">
                        <animate attributeName="width" values="220;270;256" begin="0.3s" dur="3.0s" repeatCount="indefinite"/>
                    </rect>
                    <text x="466" y="136" fill="#38bdf8" font-size="14" font-weight="800" font-family="Plus Jakarta Sans, sans-serif">918,0</text>

                    {{-- Rank 3 --}}
                    <rect x="20" y="160" width="512" height="36" rx="10" fill="#1e293b"/>
                    <rect x="30" y="166" width="24" height="24" rx="6" fill="#475569"/>
                    <text x="39" y="182" fill="#ffffff" font-size="12" font-weight="800" font-family="Plus Jakarta Sans, sans-serif">3</text>
                    <rect x="66" y="170" width="102" height="7" rx="3.5" fill="#cbd5e1"/>
                    <rect x="66" y="182" width="320" height="6" rx="3" fill="#334155"/>
                    <rect x="66" y="182" width="218" height="6" rx="3" fill="#60a5fa">
                        <animate attributeName="width" values="190;230;218" begin="0.6s" dur="3.0s" repeatCount="indefinite"/>
                    </rect>
                    <text x="466" y="183" fill="#cbd5e1" font-size="13" font-weight="700" font-family="Plus Jakarta Sans, sans-serif">896,5</text>

                    {{-- Rank 4 --}}
                    <rect x="20" y="206" width="512" height="32" rx="10" fill="#1e293b" opacity="0.75"/>
                    <rect x="30" y="211" width="22" height="22" rx="6" fill="#334155"/>
                    <text x="38" y="226" fill="#94a3b8" font-size="11" font-weight="700" font-family="Plus Jakarta Sans, sans-serif">4</text>
                    <rect x="66" y="218" width="160" height="6" rx="3" fill="#64748b"/>
                    <text x="466" y="226" fill="#94a3b8" font-size="12" font-weight="700" font-family="Plus Jakarta Sans, sans-serif">874,0</text>
                </g>
            </svg>
        @break

        @case('icon8.png'){{-- Hasil undian, bukan prosesnya: roda berputar butuh animasi untuk berarti. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-2/5"></span>
                <span class="feat-pill feat-pill-accent feat-end">Urutan tampil</span>
            </div>
            <div class="feat-g3">
                <span class="feat-cellnum">01</span><span class="feat-cellnum">02</span><span class="feat-cellnum">03</span>
                <span class="feat-cellnum">04</span><span class="feat-cellnum feat-cellnum-sel">05</span><span class="feat-cellnum">06</span>
                <span class="feat-cellnum">07</span><span class="feat-cellnum">08</span><span class="feat-cellnum">09</span>
            </div>
        @break

        @case('icon9.png'){{-- Tahap 04: Sertifikat Digital (SVG bergerak: Piagam, Tanda Tangan Terlukis & Stempel). --}}
            <svg viewBox="0 0 600 290" preserveAspectRatio="xMidYMid meet" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-full w-full">
                <defs>
                    <filter id="fm4CardSh" x="-10%" y="-10%" width="120%" height="130%">
                        <feDropShadow dx="0" dy="8" stdDeviation="8" flood-color="#0f172a" flood-opacity="0.1"/>
                    </filter>
                    <pattern id="fm4Dots" width="18" height="18" patternUnits="userSpaceOnUse">
                        <circle cx="2" cy="2" r="1" fill="#cbd5e1" opacity="0.55"/>
                    </pattern>
                </defs>
                <rect width="600" height="290" rx="10" fill="url(#fm4Dots)"/>

                <g transform="translate(86 24)" filter="url(#fm4CardSh)">
                    <animateTransform attributeName="transform" type="translate" values="86 24; 86 18; 86 24" dur="4.0s" repeatCount="indefinite"/>
                    <rect width="428" height="242" rx="14" fill="#ffffff" stroke="#0062ff" stroke-width="2.5"/>
                    <rect x="10" y="10" width="408" height="222" rx="9" fill="none" stroke="#a3e635" stroke-width="1.5" stroke-dasharray="6 4"/>

                    <text x="214" y="44" text-anchor="middle" fill="#0062ff" font-size="11" font-weight="800" letter-spacing="2" font-family="Plus Jakarta Sans, sans-serif">SERTIFIKAT PENGHARGAAN</text>
                    <rect x="134" y="56" width="160" height="14" rx="7" fill="#0f172a"/>
                    <rect x="164" y="80" width="100" height="7" rx="3.5" fill="#94a3b8"/>

                    <rect x="76" y="106" width="276" height="8" rx="4" fill="#cbd5e1"/>
                    <rect x="112" y="122" width="204" height="8" rx="4" fill="#e2e8f0"/>

                    {{-- Tanda tangan digital terlukis otomatis --}}
                    <path d="M56 186 C74 162, 92 204, 112 174 C126 154, 144 196, 166 176" stroke="#0062ff" stroke-width="3" stroke-linecap="round" stroke-dasharray="180" stroke-dashoffset="180">
                        <animate attributeName="stroke-dashoffset" values="180;0;0;180" keyTimes="0;0.45;0.85;1" dur="3.6s" repeatCount="indefinite"/>
                    </path>
                    <line x1="48" y1="202" x2="178" y2="202" stroke="#94a3b8" stroke-width="1.5"/>
                    <text x="80" y="216" fill="#64748b" font-size="9" font-weight="600" font-family="Inter, sans-serif">Ketua Panitia</text>

                    {{-- Stempel / Medali Verifikasi Neon Lime --}}
                    <g transform="translate(316 150)">
                        <path d="M22 46 L14 74 L28 66 L36 74 L32 46 Z" fill="#0062ff"/>
                        <circle cx="28" cy="28" r="24" fill="#a3e635" stroke="#ffffff" stroke-width="3">
                            <animate attributeName="r" values="23;25.5;23" dur="2.2s" repeatCount="indefinite"/>
                        </circle>
                        <path d="M19 28 L25.5 34.5 L38 22" stroke="#0f172a" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>

                    {{-- Chip PDF Siap Unduh --}}
                    <rect x="164" y="192" width="100" height="22" rx="11" fill="#ecfccb"/>
                    <text x="180" y="206.5" fill="#365314" font-size="9.5" font-weight="800" font-family="Inter, sans-serif">PDF Otomatis ✓</text>
                </g>
            </svg>
        @break

        @case('icon10.png'){{-- Overlay siaran — satu-satunya berlatar gelap, karena siaran memang gelap. --}}
            <div class="feat-stage">
                <div class="feat-lw"><span class="feat-lw-nm"></span><span class="feat-lw-sc"></span></div>
            </div>
            <div class="feat-mrow">
                <span class="feat-pill feat-pill-lime">OBS</span>
                <span class="feat-pill">16:9</span>
                <span class="feat-bar feat-bar-sm w-2/5"></span>
            </div>
        @break

        @case('icon11.png'){{-- Dinding logo + peta stan. Enam kolom di kartu lebar, tiga di kartu sempit. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-1/4"></span>
                <span class="feat-pill feat-pill-accent feat-end">6 sponsor</span>
            </div>
            <div class="feat-wall">
                <span class="feat-logobox feat-logobox-hi"><i></i></span>
                <span class="feat-logobox"><i></i></span>
                <span class="feat-logobox"><i></i></span>
                <span class="feat-logobox"><i></i></span>
                <span class="feat-logobox"><i></i></span>
                <span class="feat-logobox"><i></i></span>
            </div>
            <div class="feat-mrow">
                <span class="feat-pill">Stan</span>
                <span class="feat-bar feat-bar-sm w-1/5"></span>
                <span class="feat-sq" style="width:calc(14*var(--u));height:calc(14*var(--u))"></span>
                <span class="feat-bar feat-bar-sm w-1/5"></span>
                <span class="feat-sq" style="width:calc(14*var(--u));height:calc(14*var(--u))"></span>
                <span class="feat-bar feat-bar-sm w-1/5"></span>
                <span class="feat-pill feat-pill-lime feat-end">A-01</span>
            </div>
        @break

        @case('form-daftar'){{-- Formulir bertahap. Pijakan langkah di atas, isian di bawah. --}}
            <div class="feat-card">
                <div class="feat-mrow">
                    <span class="feat-pill feat-pill-accent">Langkah 2/3</span>
                    <span class="feat-bar feat-bar-sm w-2/5 feat-end"></span>
                </div>
                <span class="feat-bar feat-bar-sm w-4/5"></span>
                <span class="feat-bar feat-bar-sm w-3/5"></span>
                <div class="feat-mrow"><span class="feat-pill feat-pill-lime feat-end">Lanjut</span></div>
            </div>
        @break

        @case('browser-publik'){{-- Magic link: peramban + daftar berkas yang bisa diunduh peserta. --}}
            <div class="feat-card">
                <div class="feat-mrow">
                    <span class="feat-av"></span><span class="feat-av"></span><span class="feat-av"></span>
                    <span class="feat-bar feat-bar-sm"></span>
                </div>
                <div class="feat-mrow"><span class="feat-sq"></span><span class="feat-pill feat-pill-lime feat-end">Tautan aktif</span></div>
                <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-3/5"></span><span class="feat-pill feat-pill-accent feat-end">Invoice</span></div>
                <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-2/5"></span><span class="feat-pill feat-pill-accent feat-end">Sertifikat</span></div>
            </div>
        @break

        @case('cari-nisn'){{-- Kotak NISN yang mengembalikan daftar lomba: satu baris siap diunduh, satu belum terbit. Dua keadaan itu yang membedakan halaman ini dari tombol unduh biasa. --}}
            <div class="feat-card">
                <div class="feat-mrow">
                    <span class="feat-bar feat-bar-sm w-1/3"></span>
                    <span class="feat-numbox feat-end"></span>
                </div>
                <div class="feat-mrow"><span class="feat-pill feat-pill-accent feat-end">Cari NISN</span></div>
            </div>
            <div class="feat-card feat-card-row">
                <span class="feat-sq"></span>
                <span class="feat-mcol"><span class="feat-bar feat-bar-title w-4/5"></span><span class="feat-bar feat-bar-sm w-2/5"></span></span>
                <span class="feat-pill feat-pill-lime">Unduh PDF</span>
            </div>
            <div class="feat-card feat-card-row">
                <span class="feat-sq"></span>
                <span class="feat-mcol"><span class="feat-bar feat-bar-sm w-3/5"></span><span class="feat-bar feat-bar-sm w-1/3"></span></span>
                <span class="feat-pill">Belum terbit</span>
            </div>
        @break

        @case('form-builder'){{-- Penyusun field: gagang seret, label, jenis isian. --}}
            <div class="feat-card">
                <div class="feat-mrow"><span class="feat-sq"></span><span class="feat-bar feat-bar-sm"></span><span class="feat-pill">Teks</span></div>
                <div class="feat-mrow"><span class="feat-sq"></span><span class="feat-bar feat-bar-sm"></span><span class="feat-pill">Pilih</span></div>
                <div class="feat-card feat-card-row feat-card-hi"><span class="feat-sq"></span><span class="feat-bar feat-bar-sm"></span><span class="feat-pill feat-pill-accent">Berkas</span></div>
            </div>
        @break

        @case('kategori-pohon'){{-- Kategori bertingkat: induk, lalu baris anak yang menjorok ke dalam kartu. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-1/2"></span>
                <span class="feat-pill feat-pill-lime feat-end">3 grup</span>
            </div>
            <div class="feat-mrow"><span class="feat-sq"></span><span class="feat-bar feat-bar-sm"></span></div>
            <div class="feat-card">
                <div class="feat-mrow"><span class="feat-sq"></span><span class="feat-bar feat-bar-sm"></span><span class="feat-pill">Seri A</span></div>
                <div class="feat-mrow"><span class="feat-sq"></span><span class="feat-bar feat-bar-sm w-3/5"></span></div>
            </div>
        @break

        @case('rekap-sekolah'){{-- Rekap per sekolah: satu baris satu sekolah, jumlah peserta di kanan. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-2/5"></span>
                <span class="feat-pill feat-pill-accent feat-end">12 sekolah</span>
            </div>
            <div class="feat-card feat-card-row"><span class="feat-av"></span><span class="feat-bar feat-bar-sm"></span><span class="feat-pill feat-pill-lime">18</span></div>
            <div class="feat-card feat-card-row"><span class="feat-av"></span><span class="feat-bar feat-bar-sm"></span><span class="feat-pill">14</span></div>
            <div class="feat-card feat-card-row"><span class="feat-av"></span><span class="feat-bar feat-bar-sm"></span><span class="feat-pill">11</span></div>
        @break

        @case('venue'){{-- Daftar venue: nama + alamat + kuota, dengan harganya di baris bawah. --}}
            <div class="feat-card">
                <div class="feat-mrow">
                    <span class="feat-sq"></span>
                    <span class="feat-mcol"><span class="feat-bar feat-bar-title w-3/5"></span><span class="feat-bar feat-bar-sm w-2/5"></span></span>
                    <span class="feat-pill feat-pill-lime feat-end">120</span>
                </div>
                <div class="feat-mrow">
                    <span class="feat-sq"></span>
                    <span class="feat-mcol"><span class="feat-bar feat-bar-title w-2/5"></span><span class="feat-bar feat-bar-sm w-1/2"></span></span>
                    <span class="feat-pill feat-end">80</span>
                </div>
            </div>
            <div class="feat-mrow"><span class="feat-pill feat-pill-accent">Rp45.000</span><span class="feat-bar feat-bar-sm w-1/3"></span></div>
        @break

        @case('denah-kunci'){{-- Kunci dua tingkat: satu kotak zona bergembok, kotak di bawahnya masih bebas digeser. Gemboknya ditulis, bukan digambar — ikon di dalam rangka butuh ukuran sendiri yang tak dimiliki .feat-*. --}}
            <div class="feat-card">
                <div class="feat-mrow">
                    <span class="feat-sq"></span>
                    <span class="feat-bar feat-bar-sm"></span>
                    <span class="feat-pill feat-pill-accent feat-end">Terkunci</span>
                </div>
                <div class="feat-mrow">
                    <span class="feat-sq"></span>
                    <span class="feat-bar feat-bar-sm w-2/5"></span>
                    <span class="feat-pill feat-pill-lime feat-end">Bebas</span>
                </div>
            </div>
            <div class="feat-mrow"><span class="feat-pill feat-pill-lime">Denah terkunci</span><span class="feat-bar feat-bar-sm w-1/3"></span></div>
        @break

        @case('denah-alur'){{-- Alur gerak pasukan: titik belok berderet di atas denah, disambung garis putus .feat-perf — satu-satunya elemen bergaris putus di rangka, jadi alurnya tidak tertukar dengan baris isi. --}}
            <div class="feat-card">
                <div class="feat-mrow">
                    <span class="feat-sq"></span>
                    <span class="feat-bar feat-bar-title w-2/5"></span>
                    <span class="feat-pill feat-pill-accent feat-end">Masuk</span>
                </div>
                <span class="feat-perf"></span>
                <div class="feat-mrow"><span class="feat-numbox"></span><span class="feat-bar feat-bar-sm w-1/2"></span></div>
                <span class="feat-perf"></span>
                <div class="feat-mrow"><span class="feat-numbox"></span><span class="feat-bar feat-bar-sm w-1/3"></span></div>
            </div>
        @break

        @case('denah-ukur'){{-- Ukuran meter: papan dan arena masing-masing membawa angka meterannya sendiri — denah berskala saja tidak menjawab "berapa meter", dan dua ukuran itu memang dipatok terpisah. --}}
            <div class="feat-card">
                <div class="feat-mrow">
                    <span class="feat-sq"></span>
                    <span class="feat-bar feat-bar-title w-2/5"></span>
                    <span class="feat-pill feat-pill-lime feat-end">60 × 40 m</span>
                </div>
                <div class="feat-mrow">
                    <span class="feat-sq"></span>
                    <span class="feat-bar feat-bar-sm w-3/5"></span>
                    <span class="feat-pill feat-pill-accent feat-end">14 × 9 m</span>
                </div>
            </div>
        @break

        @case('barak'){{-- Kartu pembagian barak peserta: 2 ruang dengan indikator kapasitas pasukan. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-2/5"></span>
                <span class="feat-pill feat-pill-lime feat-end">Barak</span>
            </div>
            <div class="feat-card">
                <div class="feat-mrow">
                    <span class="feat-bar feat-bar-sm w-2/5"></span>
                    <span class="feat-pill feat-pill-accent feat-end">3/3 Penuh</span>
                </div>
                <div class="feat-mrow"><span class="feat-av"></span><span class="feat-bar feat-bar-sm w-3/5"></span></div>
                <div class="feat-mrow"><span class="feat-av"></span><span class="feat-bar feat-bar-sm w-1/2"></span></div>
            </div>
            <div class="feat-card">
                <div class="feat-mrow">
                    <span class="feat-bar feat-bar-sm w-2/5"></span>
                    <span class="feat-pill feat-pill-lime feat-end">1/3 Tersedia</span>
                </div>
                <div class="feat-mrow"><span class="feat-av"></span><span class="feat-bar feat-bar-sm w-3/5"></span></div>
            </div>
        @break

        @case('daftar-ulang'){{-- Meja daftar ulang: kartu dipindai, peserta ditandai hadir. Satu-satunya miniatur yang memakai .feat-tick. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-2/5"></span>
                <span class="feat-pill feat-pill-lime feat-end">Hadir 24</span>
            </div>
            <div class="feat-mrow"><span class="feat-av"></span><span class="feat-bar feat-bar-sm"></span><span class="feat-tick"></span></div>
            <div class="feat-mrow"><span class="feat-av"></span><span class="feat-bar feat-bar-sm"></span><span class="feat-tick"></span></div>
            <div class="feat-card feat-card-row">
                <span class="feat-qr"></span>
                <span class="feat-mcol"><span class="feat-bar feat-bar-sm w-4/5"></span><span class="feat-bar feat-bar-sm w-1/2"></span></span>
            </div>
        @break

        @case('rundown'){{-- Linimasa: jam di kiri, acara di kanan. Baris yang sedang berjalan ditandai. --}}
            <div class="feat-mrow"><span class="feat-pill feat-pill-accent">08.00</span><span class="feat-bar feat-bar-sm"></span></div>
            <div class="feat-mrow"><span class="feat-pill feat-pill-accent">09.30</span><span class="feat-bar feat-bar-sm w-4/5"></span></div>
            <div class="feat-card feat-card-row feat-card-hi"><span class="feat-pill feat-pill-lime">10.15</span><span class="feat-bar feat-bar-sm"></span></div>
            <div class="feat-mrow"><span class="feat-pill">13.00</span><span class="feat-bar feat-bar-sm w-3/5"></span></div>
        @break

        @case('jadwal'){{-- Jadwal pertandingan: dua pihak di kedua sisi, "vs" di tengah. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-1/3"></span>
                <span class="feat-pill feat-pill-accent feat-end">Babak 1</span>
            </div>
            <div class="feat-card feat-card-row"><span class="feat-bar feat-bar-sm"></span><span class="feat-pill">vs</span><span class="feat-bar feat-bar-sm"></span></div>
            <div class="feat-card feat-card-row"><span class="feat-bar feat-bar-sm"></span><span class="feat-pill">vs</span><span class="feat-bar feat-bar-sm"></span></div>
            <div class="feat-mrow"><span class="feat-pill feat-pill-lime">Lapangan A</span><span class="feat-bar feat-bar-sm w-1/4"></span></div>
        @break

        @case('format-nilai'){{-- Rubrik: kriteria dengan panjang bar = bobotnya, persentase di kanan. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-2/5"></span>
                <span class="feat-pill feat-pill-accent feat-end">Bobot</span>
            </div>
            <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-2/5"></span><span class="feat-ballot w-3/5"></span><span class="feat-pill">30%</span></div>
            <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-2/5"></span><span class="feat-ballot w-1/2"></span><span class="feat-pill">25%</span></div>
            <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-2/5"></span><span class="feat-ballot w-1/4"></span><span class="feat-pill">15%</span></div>
        @break

        @case('perbandingan'){{-- Satu peserta, nilai tiga juri berdampingan. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-1/2"></span>
                <span class="feat-pill feat-pill-accent feat-end">3 juri</span>
            </div>
            <div class="feat-mrow"><span class="feat-pill">Juri 1</span><span class="feat-bar feat-bar-sm w-3/5"></span><span class="feat-numbox feat-end"></span></div>
            <div class="feat-mrow"><span class="feat-pill">Juri 2</span><span class="feat-bar feat-bar-sm w-2/5"></span><span class="feat-numbox feat-end"></span></div>
            <div class="feat-mrow"><span class="feat-pill feat-pill-accent">Juri 3</span><span class="feat-bar feat-bar-sm w-1/5"></span><span class="feat-numbox feat-end"></span></div>
        @break

        @case('rekap-nilai'){{-- Tabel nilai: kolom peserta, kotak angka per kriteria, ekspor di bawah. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-1/2"></span>
                <span class="feat-pill feat-pill-accent feat-end">21 peserta</span>
            </div>
            <div class="feat-card">
                <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-1/3"></span><span class="feat-numbox"></span><span class="feat-numbox"></span></div>
                <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-2/5"></span><span class="feat-numbox"></span><span class="feat-numbox"></span></div>
                <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-1/4"></span><span class="feat-numbox"></span><span class="feat-numbox"></span></div>
            </div>
            <div class="feat-mrow"><span class="feat-pill feat-pill-lime">Unduh PDF</span><span class="feat-pill">CSV</span></div>
        @break

        @case('podium'){{-- Kategori juara: peringkat ditetapkan dari data, bukan diketik ulang. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-1/3"></span>
                <span class="feat-pill feat-pill-lime feat-end">Final</span>
            </div>
            <div class="feat-card feat-card-row feat-card-hi"><span class="feat-rk">1</span><span class="feat-bar feat-bar-lg"></span><span class="feat-pill feat-pill-accent">Umum</span></div>
            <div class="feat-card feat-card-row"><span class="feat-rk">2</span><span class="feat-bar feat-bar-sm"></span><span class="feat-pill">Harapan</span></div>
            <div class="feat-card feat-card-row"><span class="feat-rk">3</span><span class="feat-bar feat-bar-sm w-3/5"></span><span class="feat-pill">Harapan</span></div>
        @break

        @case('hall-of-fame'){{-- Juara lintas event: arsip yang tetap berguna setelah acara selesai. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-2/5"></span>
                <span class="feat-pill feat-pill-accent feat-end">2026</span>
            </div>
            <div class="feat-card">
                <div class="feat-mrow"><span class="feat-av"></span><span class="feat-bar feat-bar-sm"></span><span class="feat-pill feat-pill-lime">Juara 1</span></div>
                <div class="feat-mrow"><span class="feat-av"></span><span class="feat-bar feat-bar-sm w-3/5"></span><span class="feat-pill">Juara 2</span></div>
            </div>
            <div class="feat-mrow"><span class="feat-pill">2025</span><span class="feat-bar feat-bar-sm w-1/3"></span></div>
        @break

        @case('videotron'){{-- Layar venue: satu panggung besar, sponsor berputar di bawahnya. --}}
            <div class="feat-stage">
                <div class="feat-lw"><span class="feat-lw-nm"></span><span class="feat-lw-sc"></span></div>
            </div>
            <div class="feat-wall">
                <span class="feat-logobox feat-logobox-hi"><i></i></span>
                <span class="feat-logobox"><i></i></span>
                <span class="feat-logobox"><i></i></span>
            </div>
        @break

        @case('booster'){{-- Paket suara tambahan: makin besar paketnya, makin panjang bilahnya. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-1/3"></span>
                <span class="feat-pill feat-pill-lime feat-end">Booster</span>
            </div>
            <div class="feat-card feat-card-row feat-card-hi"><span class="feat-pill feat-pill-accent">10 suara</span><span class="feat-bar feat-bar-sm"></span></div>
            <div class="feat-card feat-card-row"><span class="feat-pill">25 suara</span><span class="feat-bar feat-bar-sm w-2/3"></span></div>
            <div class="feat-card feat-card-row"><span class="feat-pill">50 suara</span><span class="feat-bar feat-bar-sm w-1/3"></span></div>
        @break

        @case('hasil-voting'){{-- Perolehan suara bertumpuk dengan daftar transaksinya. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-2/5"></span>
                <span class="feat-pill feat-pill-accent feat-end">Rp 1,2 jt</span>
            </div>
            <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-1/3"></span><span class="feat-ballot w-4/5"></span><span class="feat-pill feat-pill-lime">420</span></div>
            <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-1/3"></span><span class="feat-ballot w-3/5"></span><span class="feat-pill">310</span></div>
            <div class="feat-card feat-card-row"><span class="feat-av"></span><span class="feat-bar feat-bar-sm"></span><span class="feat-pill">Sukses</span></div>
        @break

        @case('komentar'){{-- Moderasi: tiap komentar menunggu setuju atau sembunyi. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-2/5"></span>
                <span class="feat-pill feat-pill-accent feat-end">Tunggu 3</span>
            </div>
            <div class="feat-card feat-card-row">
                <span class="feat-av"></span>
                <span class="feat-mcol"><span class="feat-bar feat-bar-sm w-4/5"></span><span class="feat-bar feat-bar-sm w-1/2"></span></span>
                <span class="feat-pill feat-pill-lime">Setuju</span>
            </div>
            <div class="feat-card feat-card-row">
                <span class="feat-av"></span>
                <span class="feat-mcol"><span class="feat-bar feat-bar-sm w-3/5"></span><span class="feat-bar feat-bar-sm w-1/3"></span></span>
                <span class="feat-pill">Sembunyi</span>
            </div>
        @break

        @case('checkin'){{-- Pintu masuk: QR dipindai, tiket ditandai terpakai. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-1/2"></span>
                <span class="feat-pill feat-pill-lime feat-end">Masuk</span>
            </div>
            <div class="feat-card">
                <div class="feat-mrow">
                    <span class="feat-qr"></span>
                    <span class="feat-mcol">
                        <span class="feat-bar feat-bar-title w-4/5"></span>
                        <span class="feat-bar feat-bar-sm w-3/5"></span>
                        <span class="feat-pill feat-pill-lime">Valid</span>
                    </span>
                </div>
            </div>
            <div class="feat-mrow"><span class="feat-pill">Sudah dipakai</span><span class="feat-bar feat-bar-sm w-1/4"></span></div>
        @break

        @case('dokumen'){{-- Juknis: baris berkas dengan jenis dan tombol unduhnya. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-2/5"></span>
                <span class="feat-pill feat-pill-accent feat-end">Juknis</span>
            </div>
            <div class="feat-mrow"><span class="feat-sq"></span><span class="feat-mcol"><span class="feat-bar feat-bar-sm w-4/5"></span><span class="feat-bar feat-bar-sm w-1/3"></span></span><span class="feat-pill feat-pill-lime">PDF</span></div>
            <div class="feat-mrow"><span class="feat-sq"></span><span class="feat-mcol"><span class="feat-bar feat-bar-sm w-3/5"></span><span class="feat-bar feat-bar-sm w-1/4"></span></span><span class="feat-pill">PDF</span></div>
            <div class="feat-card feat-card-row feat-card-hi"><span class="feat-sq"></span><span class="feat-bar feat-bar-sm"></span><span class="feat-pill feat-pill-accent">Unduh</span></div>
        @break

        @case('galeri'){{-- Galeri foto event — kotak 3:2, satu ditandai sebagai yang sedang dibuka. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-1/3"></span>
                <span class="feat-pill feat-pill-accent feat-end">48 foto</span>
            </div>
            <div class="feat-wall">
                <span class="feat-logobox feat-logobox-hi"><i></i></span>
                <span class="feat-logobox"><i></i></span>
                <span class="feat-logobox"><i></i></span>
                <span class="feat-logobox"><i></i></span>
                <span class="feat-logobox"><i></i></span>
                <span class="feat-logobox"><i></i></span>
            </div>
        @break

        @case('faq'){{-- Akordeon: satu pertanyaan terbuka, sisanya menunggu diklik. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-2/5"></span>
                <span class="feat-pill feat-pill-lime feat-end">FAQ</span>
            </div>
            <div class="feat-card">
                <span class="feat-bar feat-bar-sm w-4/5"></span>
                <span class="feat-bar feat-bar-sm w-3/5"></span>
            </div>
            <div class="feat-card feat-card-row"><span class="feat-bar feat-bar-sm"></span><span class="feat-pill">+</span></div>
            <div class="feat-card feat-card-row"><span class="feat-bar feat-bar-sm w-2/3"></span><span class="feat-pill">+</span></div>
        @break

        @case('notifikasi'){{-- Pengumuman: satu pesan, dua sasaran, status terkirim di bawah. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-1/2"></span>
                <span class="feat-pill feat-pill-accent feat-end">Kirim</span>
            </div>
            <div class="feat-card">
                <span class="feat-bar feat-bar-sm w-4/5"></span>
                <span class="feat-bar feat-bar-sm w-3/5"></span>
                <div class="feat-mrow"><span class="feat-pill">Semua peserta</span><span class="feat-pill feat-pill-lime">Juara</span></div>
            </div>
            <div class="feat-mrow"><span class="feat-av"></span><span class="feat-bar feat-bar-sm"></span><span class="feat-pill feat-pill-lime">Terkirim</span></div>
        @break

        @case('log'){{-- Activity log: siapa mengubah apa, jamnya di kanan. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-2/5"></span>
                <span class="feat-pill feat-pill-accent feat-end">Hari ini</span>
            </div>
            <div class="feat-mrow"><span class="feat-av"></span><span class="feat-bar feat-bar-sm"></span><span class="feat-pill feat-pill-lime">09.14</span></div>
            <div class="feat-mrow"><span class="feat-av"></span><span class="feat-bar feat-bar-sm w-4/5"></span><span class="feat-pill">09.02</span></div>
            <div class="feat-mrow"><span class="feat-av"></span><span class="feat-bar feat-bar-sm w-3/5"></span><span class="feat-pill">08.47</span></div>
        @break

        @case('tenant'){{-- Stan tenant: nomor, nama, dan siapa yang sudah mengisi. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-1/4"></span>
                <span class="feat-pill feat-pill-accent feat-end">24 stan</span>
            </div>
            <div class="feat-mrow"><span class="feat-pill">A-01</span><span class="feat-bar feat-bar-sm w-1/3"></span><span class="feat-pill feat-pill-lime feat-end">Terisi</span></div>
            <div class="feat-mrow"><span class="feat-pill">A-02</span><span class="feat-bar feat-bar-sm w-1/4"></span></div>
            <div class="feat-card feat-card-row feat-card-hi"><span class="feat-sq"></span><span class="feat-bar feat-bar-sm"></span><span class="feat-pill feat-pill-accent">A-03</span></div>
        @break

        @case('keuangan'){{-- Tiga sumber pemasukan, panjang bilah = besarnya. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-1/3"></span>
                <span class="feat-pill feat-pill-lime feat-end">Rp 8,4 jt</span>
            </div>
            <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-1/4"></span><span class="feat-ballot w-full"></span></div>
            <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-1/4"></span><span class="feat-ballot w-2/3"></span></div>
            <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-1/4"></span><span class="feat-ballot w-1/3"></span></div>
            <div class="feat-mrow"><span class="feat-pill feat-pill-accent">Laporan PDF</span></div>
        @break

        @case('ttd'){{-- Dokumen resmi: tanda tangan dan cap, plus rekening penerimaannya. --}}
            <div class="feat-card items-center text-center">
                <span class="feat-bar feat-bar-title w-1/2"></span>
                <span class="feat-bar feat-bar-sm w-3/5"></span>
                <div class="feat-mrow mt-2 w-full"><span class="feat-sign"></span><span class="feat-seal"></span></div>
            </div>
            <div class="feat-mrow"><span class="feat-pill">Bank BCA</span><span class="feat-bar feat-bar-sm w-1/3"></span></div>
        @break

        @case('paket'){{-- Feature gating: yang aktif dicentang lime, yang terkunci biru dan menunggu dibuka. --}}
            <div class="feat-mrow">
                <span class="feat-bar feat-bar-title w-1/3"></span>
                <span class="feat-pill feat-pill-lime feat-end">Gratis</span>
            </div>
            <div class="feat-card">
                <div class="feat-mrow"><span class="feat-bar feat-bar-sm"></span><span class="feat-pill feat-pill-lime">Aktif</span></div>
                <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-3/5"></span><span class="feat-pill feat-pill-accent">Buka</span></div>
                <div class="feat-mrow"><span class="feat-bar feat-bar-sm w-2/5"></span><span class="feat-pill feat-pill-accent">Buka</span></div>
            </div>
            <div class="feat-mrow"><span class="feat-pill feat-pill-accent">Bayar sekali</span><span class="feat-bar feat-bar-sm w-1/4"></span></div>
        @break

        @default{{-- Fitur yang ditambahkan admin sendiri: ikon generik, miniatur generik. --}}
            <div class="feat-card">
                <div class="feat-mrow"><span class="feat-sq"></span><span class="feat-bar feat-bar-title w-3/5"></span></div>
                <span class="feat-bar feat-bar-sm w-4/5"></span>
                <span class="feat-bar feat-bar-sm w-3/5"></span>
                <div class="feat-mrow"><span class="feat-pill feat-pill-accent">{{ $judul }}</span></div>
            </div>
    @endswitch
</div>
