<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Pembagian Barak - {{ $eventner->nama_event }}</title>
    <style>
        @page { margin: 15mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 16px; margin: 0 0 3px; }
        .sub { color: #64748b; margin: 0 0 14px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; vertical-align: top; text-align: left; }
        th { background: #f1f5f9; font-weight: bold; }
        .badge { font-size: 10px; color: #1e40af; }
        .section-title { font-size: 13px; font-weight: bold; margin: 14px 0 6px; }
    </style>
</head>
<body>
    <h1>Rekap Pembagian Barak Peserta</h1>
    <p class="sub">{{ $eventner->nama_event }} &bull; Dicetak {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 18%;">Barak</th>
                <th style="width: 17%;">Lokasi &amp; LO</th>
                <th style="width: 12%;">Kapasitas</th>
                <th style="width: 48%;">Kontingen Penghuni</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barracks as $idx => $barak)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>
                        <strong>{{ $barak->name }}</strong>
                        @if($barak->competitionCategory)
                            <div class="badge">{{ $barak->competitionCategory->full_name }}</div>
                        @endif
                    </td>
                    <td>
                        {{ $barak->location_label ?: '-' }}<br>
                        @if($barak->pic_name)
                            <span style="color:#475569;">LO: {{ $barak->pic_name }} {{ $barak->pic_phone ? '(' . $barak->pic_phone . ')' : '' }}</span>
                        @endif
                    </td>
                    <td>{{ $barak->registrations->count() }} / {{ $barak->capacity_teams }} Pasukan</td>
                    <td>
                        @forelse($barak->registrations as $r)
                            <div>&bull; <strong>{{ $r->display_name }}</strong> ({{ $r->competitionCategory?->name ?? '-' }}, {{ $r->participants_count }} org)</div>
                        @empty
                            <span style="color:#94a3b8;">Kosong</span>
                        @endforelse
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #64748b;">Belum ada barak yang dibuat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($unassigned->isNotEmpty())
        <div class="section-title">Peserta Belum Mendapatkan Barak ({{ $unassigned->count() }} Pasukan)</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 6%;">#</th>
                    <th style="width: 46%;">Sekolah / Pasukan</th>
                    <th style="width: 30%;">Kategori</th>
                    <th style="width: 18%;">Anggota</th>
                </tr>
            </thead>
            <tbody>
                @foreach($unassigned as $i => $reg)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $reg->display_name }}</td>
                        <td>{{ $reg->competitionCategory?->full_name ?? '-' }}</td>
                        <td>{{ $reg->participants_count }} orang</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
