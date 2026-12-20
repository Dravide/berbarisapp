<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Serah Terima Hasil Voting &amp; Tiket — {{ $eventner->nama_event }}</title>
    <style>
        @font-face {
            font-family: 'PJ';
            src: url('{{ public_path('fonts/PlusJakartaSans-Regular.ttf') }}');
        }
        @font-face {
            font-family: 'PJ';
            src: url('{{ public_path('fonts/PlusJakartaSans-SemiBold.ttf') }}');
            font-weight: bold;
        }
        body {
            font-family: 'PJ', sans-serif;
            font-size: 9px;
            color: #222;
            margin: 0;
            padding: 0;
            line-height: 1.45;
        }

        /* KOP SURAT */
        .kop {
            border-bottom: 3px double #222;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        .kop table { width: 100%; border: none; border-collapse: collapse; }
        .kop td { border: none; vertical-align: middle; padding: 0; }
        .kop-logo { width: 48px; height: 48px; border-radius: 6px; border: 1px solid #ccc; object-fit: cover; }
        .kop-title { font-size: 14px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.8px; color: #1a1a2e; }
        .kop-sub { font-size: 8.5px; color: #555; }

        /* JUDUL BANNER */
        .judul {
            background: #1a1a2e;
            color: #fff;
            text-align: center;
            padding: 6px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }
        .judul-sub {
            background: #2c3e50;
            color: #f1c40f;
            text-align: center;
            padding: 5px;
            font-size: 9.5px;
            font-weight: bold;
            letter-spacing: 0.8px;
            margin-bottom: 10px;
        }

        /* INFO BOX */
        .info-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .info-grid td {
            padding: 3px 6px;
            font-size: 8.5px;
            vertical-align: top;
            border: 1px solid #e2e8f0;
        }
        .info-label {
            width: 24%;
            background: #f8fafc;
            font-weight: bold;
            color: #334155;
        }

        .legal-box {
            background: #f8fafc;
            border-left: 3px solid #2c3e50;
            padding: 6px 10px;
            margin: 8px 0 10px;
            font-size: 8.5px;
            line-height: 1.5;
            color: #334155;
            text-align: justify;
        }

        .judul-bagian {
            background: #ecf0f1;
            border-left: 4px solid #2c3e50;
            color: #2c3e50;
            font-size: 9.5px;
            font-weight: bold;
            letter-spacing: 0.5px;
            padding: 5px 8px;
            margin: 12px 0 6px;
            text-transform: uppercase;
        }
        .sub-label {
            font-size: 8.5px;
            font-weight: bold;
            color: #2c3e50;
            margin: 8px 0 3px;
            background: #f1f5f9;
            padding: 3px 6px;
            border-left: 3px solid #f1c40f;
        }

        /* KPI SUMMARY */
        .kpi-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        .kpi-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            background: #ffffff;
            width: 25%;
        }
        .kpi-label { font-size: 7.5px; color: #64748b; text-transform: uppercase; font-weight: bold; }
        .kpi-val { font-size: 11px; font-weight: bold; color: #1a1a2e; margin-top: 2px; }

        /* TABEL REKAP RESMI */
        table.rekap {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        table.rekap th {
            background: #1a1a2e;
            color: #fff;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 5px 6px;
            border: 1px solid #1a1a2e;
            text-align: left;
        }
        table.rekap td {
            padding: 4px 6px;
            border: 1px solid #cbd5e1;
            font-size: 8.5px;
        }
        table.rekap tr:nth-child(even) td {
            background: #f8fafc;
        }
        .text-right { text-align: right !important; }
        .text-center { text-align: center !important; }
        .fw-bold { font-weight: bold; }

        .total-row td {
            background: #eef2ff !important;
            font-weight: bold;
            color: #1a1a2e;
            border-top: 2px solid #1a1a2e;
        }

        .legal-closing {
            font-size: 8.5px;
            color: #334155;
            margin: 10px 0 12px;
            text-align: justify;
            line-height: 1.5;
        }

        /* TANDA TANGAN */
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            page-break-inside: avoid;
        }
        .ttd-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 4px 12px;
        }
        .ttd-role { font-size: 8.5px; color: #475569; }
        .ttd-org { font-size: 9px; font-weight: bold; color: #1a1a2e; margin-bottom: 6px; }
        .ttd-space { height: 54px; }
        .ttd-img { max-height: 50px; max-width: 140px; }
        .ttd-name {
            font-size: 9px;
            font-weight: bold;
            color: #1a1a2e;
            border-top: 1px solid #334155;
            display: inline-block;
            padding-top: 3px;
            min-width: 160px;
        }
        .footer-note {
            margin-top: 12px;
            border-top: 1px dashed #cbd5e1;
            padding-top: 5px;
            font-size: 7.5px;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
    {{-- KOP SURAT --}}
    <div class="kop">
        <table>
            <tr>
                <td style="width: 58px;">
                    @php
                        $logoPath = null;
                        if ($eventner->logo_event) {
                            $publicLogo = public_path('storage/' . $eventner->logo_event);
                            $storageLogo = storage_path('app/public/' . $eventner->logo_event);
                            $logoPath = file_exists($publicLogo) ? $publicLogo : (file_exists($storageLogo) ? $storageLogo : null);
                        }
                    @endphp
                    @if($logoPath)
                        <img src="{{ $logoPath }}" class="kop-logo" alt="Logo">
                    @else
                        <div style="width:48px;height:48px;border-radius:6px;background:#1a1a2e;color:#f1c40f;font-weight:bold;font-size:14px;text-align:center;line-height:48px;">B</div>
                    @endif
                </td>
                <td>
                    <div class="kop-title">{{ $eventner->nama_event }}</div>
                    <div class="kop-sub">
                        Sistem Manajemen Kompetisi, Voting &amp; Tiket Digital — <strong>Berbaris.app</strong><br>
                        Dicetak pada: {{ $printedAt->translatedFormat('d F Y, H:i') }} WIB
                    </div>
                </td>
                <td style="text-align: right; width: 150px;">
                    <div style="font-size: 8px; color: #64748b;">No. Dokumen</div>
                    <div style="font-size: 9.5px; font-weight: bold; color: #1a1a2e;">{{ $docNumber }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="judul">Berita Acara Serah Terima</div>
    <div class="judul-sub">Hasil Voting &amp; Penjualan Tiket dari Berbaris.app kepada Penyelenggara Acara</div>

    <div class="legal-box">
        Pada hari ini, <strong>{{ $printedAt->translatedFormat('l') }}</strong> tanggal <strong>{{ $printedAt->translatedFormat('d F Y') }}</strong> pukul <strong>{{ $printedAt->format('H:i') }} WIB</strong>, telah dilaksanakan serah terima laporan resmi hasil <strong>Voting Digital</strong> dan <strong>Penjualan Tiket Masuk</strong> yang tercatat secara otomatis pada sistem <strong>Berbaris.app</strong> antara Pengelola Aplikasi Berbaris.app (<strong>Pihak Pertama</strong>) dan Penyelenggara Acara <strong>{{ $eventner->nama_event }}</strong> (<strong>Pihak Kedua</strong>).
    </div>

    <table class="info-grid">
        <tr>
            <td class="info-label">Nama Acara / Event</td>
            <td>{{ $eventner->nama_event }}</td>
            <td class="info-label">Pihak Pertama</td>
            <td>Pengelola Platform Berbaris.app</td>
        </tr>
        <tr>
            <td class="info-label">Lokasi / Kota</td>
            <td>{{ $eventner->lokasi ?? $eventner->kota ?? '-' }}</td>
            <td class="info-label">Pihak Kedua (PIC)</td>
            <td>{{ $picName }}</td>
        </tr>
    </table>

    {{-- BAGIAN I: HASIL VOTING --}}
    <div class="judul-bagian">I. Rekapitulasi Hasil Voting Digital (Status Terverifikasi / PAID)</div>

    <table class="kpi-table">
        <tr>
            <td>
                <div class="kpi-label">Transaksi Sukses</div>
                <div class="kpi-val">{{ number_format((int) ($voteSummary->trx_count ?? 0), 0, ',', '.') }} Trx</div>
            </td>
            <td>
                <div class="kpi-label">Total Perolehan Vote</div>
                <div class="kpi-val">{{ number_format((int) ($voteSummary->total_votes ?? 0), 0, ',', '.') }} Vote</div>
            </td>
            <td>
                <div class="kpi-label">Harga Dasar / Vote</div>
                <div class="kpi-val">Rp {{ number_format((int) $pricePerVote, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="kpi-label">Total Nominal Voting</div>
                <div class="kpi-val">Rp {{ number_format((int) ($voteSummary->total_amount ?? 0), 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    @forelse($categories as $category)
        @php $rows = $voteRankings[$category->id] ?? collect(); @endphp
        @if($rows->isNotEmpty())
            <div class="sub-label">Kategori: {{ $category->full_name }}</div>
            <table class="rekap">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 30px;">No</th>
                        <th>Nama Sekolah / Pasukan</th>
                        <th class="text-right" style="width: 90px;">Total Vote</th>
                        <th class="text-right" style="width: 120px;">Total Nominal (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as $idx => $reg)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td class="fw-bold">{{ $reg->display_name }}</td>
                            <td class="text-right">{{ number_format((int) ($reg->total_votes ?? 0), 0, ',', '.') }}</td>
                            <td class="text-right">Rp {{ number_format((int) ($reg->total_amount ?? 0), 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @empty
        <p style="font-size: 8.5px; color: #64748b;">Belum ada kategori voting yang tercatat.</p>
    @endforelse

    {{-- BAGIAN II: PENJUALAN TIKET --}}
    <div class="judul-bagian">II. Rekapitulasi Penjualan Tiket (Status PAID &amp; CHECKED_IN)</div>

    <table class="kpi-table">
        <tr>
            <td>
                <div class="kpi-label">Total Order Lunas</div>
                <div class="kpi-val">{{ number_format((int) ($ticketSummary->order_count ?? 0), 0, ',', '.') }} Order</div>
            </td>
            <td>
                <div class="kpi-label">Total Tiket Terjual</div>
                <div class="kpi-val">{{ number_format((int) ($ticketSummary->total_qty ?? 0), 0, ',', '.') }} Tiket</div>
            </td>
            <td>
                <div class="kpi-label">Sudah Check-In</div>
                <div class="kpi-val">{{ number_format($ticketCheckedInQty, 0, ',', '.') }} Tiket</div>
            </td>
            <td>
                <div class="kpi-label">Total Nominal Tiket</div>
                <div class="kpi-val">Rp {{ number_format((int) ($ticketSummary->total_amount ?? 0), 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    @if($ticketByVenue->isNotEmpty())
        <table class="rekap">
            <thead>
                <tr>
                    <th class="text-center" style="width: 30px;">No</th>
                    <th>Tempat Pelaksanaan / Gerbang</th>
                    <th class="text-right" style="width: 75px;">Order</th>
                    <th class="text-right" style="width: 85px;">Tiket Terjual</th>
                    <th class="text-right" style="width: 85px;">Check-In</th>
                    <th class="text-right" style="width: 120px;">Total Nominal (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ticketByVenue as $idx => $venueRow)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="fw-bold">{{ $venueRow->venue_name }}</td>
                        <td class="text-right">{{ number_format($venueRow->order_count, 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($venueRow->total_qty, 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($venueRow->checked_in_qty, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($venueRow->total_amount, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- BAGIAN III: RINGKASAN GABUNGAN --}}
    <div class="judul-bagian">III. Ringkasan Keuangan &amp; Potongan Serah Terima</div>

    <table class="rekap">
        <thead>
            <tr>
                <th>Uraian</th>
                <th class="text-right" style="width: 140px;">Keterangan / Volume</th>
                <th class="text-right" style="width: 150px;">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="fw-bold">1. Pendapatan Voting Digital (PAID)</td>
                <td class="text-right">{{ number_format((int) ($voteSummary->total_votes ?? 0), 0, ',', '.') }} Vote</td>
                <td class="text-right">Rp {{ number_format((int) ($voteSummary->total_amount ?? 0), 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="fw-bold">2. Pendapatan Penjualan Tiket (PAID &amp; CHECKED_IN)</td>
                <td class="text-right">{{ number_format((int) ($ticketSummary->total_qty ?? 0), 0, ',', '.') }} Tiket</td>
                <td class="text-right">Rp {{ number_format((int) ($ticketSummary->total_amount ?? 0), 0, ',', '.') }}</td>
            </tr>
            <tr style="background: #f1f5f9;">
                <td colspan="2" class="fw-bold">TOTAL PENDAPATAN BRUTO (VOTING + TIKET)</td>
                <td class="text-right fw-bold">Rp {{ number_format($grandTotalAmount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>
                    <strong>3. {{ $taxLabel }}</strong>
                    @if($taxType === 'percent' && $taxValue > 0)
                        <span style="color:#64748b;">({{ rtrim(rtrim(number_format($taxValue, 2, ',', '.'), '0'), ',') }}%)</span>
                    @endif
                </td>
                <td class="text-right" style="color:#64748b;">
                    {{ $taxType === 'percent' ? rtrim(rtrim(number_format($taxValue, 2, ',', '.'), '0'), ',') . '%' : 'Nominal Tetap' }}
                </td>
                <td class="text-right" style="color:#b91c1c;">- Rp {{ number_format($taxAmount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>
                    <strong>4. {{ $appFeeLabel }}</strong>
                    @if($appFeeType === 'percent' && $appFeeValue > 0)
                        <span style="color:#64748b;">({{ rtrim(rtrim(number_format($appFeeValue, 2, ',', '.'), '0'), ',') }}%)</span>
                    @endif
                </td>
                <td class="text-right" style="color:#64748b;">
                    {{ $appFeeType === 'percent' ? rtrim(rtrim(number_format($appFeeValue, 2, ',', '.'), '0'), ',') . '%' : 'Nominal Tetap' }}
                </td>
                <td class="text-right" style="color:#b91c1c;">- Rp {{ number_format($appFeeAmount, 0, ',', '.') }}</td>
            </tr>
            <tr class="total-row">
                <td colspan="2">TOTAL BERSIH DITERIMA PENYELENGGARA (NETTO)</td>
                <td class="text-right">Rp {{ number_format($netTotalAmount, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    @if(!empty($customNotes))
        <div class="legal-box" style="margin-top: 6px;">
            <strong>Catatan Tambahan:</strong> {{ $customNotes }}
        </div>
    @endif

    <div class="legal-closing">
        Demikian Berita Acara Serah Terima ini dibuat dengan sebenar-benarnya berdasarkan data transaksi riil yang tercatat pada sistem <strong>Berbaris.app</strong> beserta rincian potongan pajak dan biaya aplikasi yang telah disepakati oleh kedua belah pihak.
    </div>

    {{-- TANDA TANGAN --}}
    <table class="ttd-table">
        <tr>
            <td>
                <div class="ttd-role">Yang Menyerahkan (Pihak Pertama),</div>
                <div class="ttd-org">Pengelola Aplikasi Berbaris.app</div>
                <div class="ttd-space"></div>
                <div class="ttd-name">{{ $firstPartyName }}</div>
            </td>
            <td>
                <div class="ttd-role">Yang Menerima (Pihak Kedua),</div>
                <div class="ttd-org">Penyelenggara {{ $eventner->nama_event }}</div>
                <div class="ttd-space">
                    @php
                        $sigPath = null;
                        if ($signature && $signature->image) {
                            $publicSig = public_path('storage/' . $signature->image);
                            $storageSig = storage_path('app/public/' . $signature->image);
                            $sigPath = file_exists($publicSig) ? $publicSig : (file_exists($storageSig) ? $storageSig : null);
                        }
                    @endphp
                    @if($sigPath)
                        <img src="{{ $sigPath }}" class="ttd-img" alt="TTD">
                    @endif
                </div>
                <div class="ttd-name">{{ $signature?->name ?: $picName }}</div>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        Dokumen ini diterbitkan secara otomatis oleh sistem Berbaris.app ({{ $docNumber }}) pada {{ $printedAt->format('d/m/Y H:i:s') }} WIB.
    </div>
</body>
</html>
