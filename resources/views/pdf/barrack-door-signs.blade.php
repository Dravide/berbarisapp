<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Papan Nama Barak - {{ $eventner->nama_event }}</title>
    <style>
        @page { margin: 18mm; }
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; margin: 0; }
        .page {
            border: 3px solid #0f172a;
            border-radius: 10px;
            padding: 26px 32px;
            height: 162mm;
            position: relative;
            page-break-after: always;
        }
        .page:last-child { page-break-after: auto; }
        .header {
            text-align: center;
            border-bottom: 3px solid #0f172a;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }
        .event-title {
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #475569;
        }
        .room-name {
            font-size: 52px;
            font-weight: bold;
            margin: 6px 0 4px;
            line-height: 1.05;
        }
        .room-loc {
            font-size: 16px;
            color: #334155;
            font-weight: bold;
        }
        .occ-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .occ-table td {
            border: 1.5px solid #cbd5e1;
            padding: 11px 14px;
            font-size: 17px;
        }
        .occ-name { font-weight: bold; }
        .occ-meta {
            text-align: right;
            font-size: 13px;
            color: #1e40af;
            font-weight: bold;
            width: 34%;
        }
        .empty-box {
            text-align: center;
            color: #64748b;
            font-size: 16px;
            padding: 36px 0;
            border: 1.5px dashed #cbd5e1;
        }
        .footer {
            position: absolute;
            bottom: 20px;
            left: 32px;
            right: 32px;
            border-top: 1.5px dashed #94a3b8;
            padding-top: 10px;
            font-size: 12px;
            color: #475569;
        }
        .footer-table { width: 100%; border-collapse: collapse; }
    </style>
</head>
<body>
@foreach($barracks as $barak)
    <div class="page">
        <div class="header">
            <div class="event-title">{{ $eventner->nama_event }} &bull; RUANG ISTIRAHAT PESERTA</div>
            <div class="room-name">{{ strtoupper($barak->name) }}</div>
            <div class="room-loc">
                {{ $barak->location_label ?: 'Area Barak Peserta' }}
                @if($barak->competitionCategory)
                    &bull; {{ $barak->competitionCategory->full_name }}
                @endif
            </div>
        </div>

        @if($barak->registrations->isNotEmpty())
            <table class="occ-table">
                @foreach($barak->registrations as $idx => $reg)
                    <tr>
                        <td class="occ-name">{{ $idx + 1 }}. {{ $reg->display_name }}</td>
                        <td class="occ-meta">
                            {{ $reg->competitionCategory?->name ?? '-' }}
                            @if($reg->urutan_tampil)
                                &bull; Undian #{{ str_pad((string) $reg->urutan_tampil, 2, '0', STR_PAD_LEFT) }}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>
        @else
            <div class="empty-box">Belum ada kontingen ditempatkan di barak ini.</div>
        @endif

        <div class="footer">
            <table class="footer-table">
                <tr>
                    <td><strong>Fasilitas / Catatan:</strong> {{ $barak->notes ?: '-' }}</td>
                    <td style="text-align: right;">
                        <strong>LO Barak:</strong>
                        {{ $barak->pic_name ?: '-' }}
                        @if($barak->pic_phone) ({{ $barak->pic_phone }}) @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>
@endforeach
</body>
</html>
