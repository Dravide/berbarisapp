<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tiket {{ $ticket->order_code }}</title>
    <style>
        @font-face {
            font-family: 'PJ';
            src: url('{{ public_path('fonts/PlusJakartaSans-Regular.ttf') }}');
        }
        @font-face {
            font-family: 'PJ';
            src: url('{{ public_path('fonts/PlusJakartaSans-Bold.ttf') }}');
            font-weight: bold;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'PJ', sans-serif;
            margin: 0;
            padding: 0;
            color: #0f172a;
            background: #ffffff;
        }
        .card {
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            overflow: hidden;
            background: #ffffff;
        }
        .hero {
            background: #0f172a;
            color: #ffffff;
            padding: 18px 20px;
        }
        .hero-table {
            width: 100%;
            border-collapse: collapse;
        }
        .pill {
            display: inline-block;
            background: #2563eb;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 999px;
        }
        .status-pill {
            display: inline-block;
            background: #16a34a;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 999px;
        }
        .status-pill.used {
            background: #64748b;
        }
        .hero h1 {
            margin: 8px 0 2px;
            font-size: 16px;
            font-weight: bold;
            color: #ffffff;
            line-height: 1.25;
        }
        .hero p {
            margin: 0;
            font-size: 9.5px;
            color: #cbd5e1;
        }
        .qr-section {
            padding: 18px 20px 14px;
            text-align: center;
            background: #f8fafc;
            border-bottom: 2px dashed #cbd5e1;
        }
        .qr-box {
            display: inline-block;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px;
        }
        .qr-box img {
            width: 165px;
            height: 165px;
            display: block;
        }
        .qr-hint {
            margin: 8px 0 6px;
            font-size: 9px;
            color: #475569;
        }
        .code-pill {
            display: inline-block;
            background: #e2e8f0;
            color: #0f172a;
            font-family: 'Courier New', monospace;
            font-size: 8px;
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 6px;
            word-break: break-all;
            max-width: 100%;
        }
        .details {
            padding: 14px 20px 16px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5px;
        }
        .details-table td {
            padding: 7px 0;
            vertical-align: top;
            border-bottom: 1px solid #f1f5f9;
        }
        .details-table tr:last-child td {
            border-bottom: none;
        }
        .label {
            color: #64748b;
            width: 36%;
        }
        .value {
            text-align: right;
            font-weight: bold;
            color: #0f172a;
        }
        .foot {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 10px 20px;
            font-size: 8px;
            color: #64748b;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="hero">
            <table class="hero-table">
                <tr>
                    <td style="text-align: left; vertical-align: middle;">
                        <span class="pill">E-Ticket Resmi</span>
                    </td>
                    <td style="text-align: right; vertical-align: middle;">
                        <span class="status-pill {{ $ticket->status === 'CHECKED_IN' ? 'used' : '' }}">
                            {{ $ticket->status === 'CHECKED_IN' ? 'Sudah Check-in' : 'Tiket Aktif' }}
                        </span>
                    </td>
                </tr>
            </table>
            <h1>{{ $eventner->nama_event }}</h1>
            @if($eventner->diselenggarakan_oleh)
                <p>Diselenggarakan oleh {{ $eventner->diselenggarakan_oleh }}</p>
            @endif
        </div>

        <div class="qr-section">
            <div class="qr-box">
                <img src="{{ $qrPath }}" alt="QR Tiket">
            </div>
            <p class="qr-hint">Tunjukkan QR ini kepada panitia di gerbang masuk</p>
            <div class="code-pill">{{ $ticket->order_code }}</div>
        </div>

        <div class="details">
            <table class="details-table">
                <tr>
                    <td class="label">Nama Pemegang</td>
                    <td class="value">{{ $ticket->buyer_name }}</td>
                </tr>
                <tr>
                    <td class="label">Jumlah Tiket</td>
                    <td class="value">{{ $ticket->quantity }} Orang</td>
                </tr>
                <tr>
                    <td class="label">Total Pembayaran</td>
                    <td class="value">Rp {{ number_format($ticket->total_amount, 0, ',', '.') }}</td>
                </tr>
                @if($eventner->tanggal)
                    <tr>
                        <td class="label">Tanggal Event</td>
                        <td class="value">{{ \Carbon\Carbon::parse($eventner->tanggal)->translatedFormat('d F Y') }}</td>
                    </tr>
                @endif
                @php $pdfVenues = $ticket->venue ? collect([$ticket->venue]) : $eventner->activeVenues(); @endphp
                @if($ticket->venue)
                    <tr>
                        <td class="label">Gerbang / Lokasi</td>
                        <td class="value">
                            {{ $ticket->venue->label }}
                            <div style="font-size: 8px; color: #64748b; font-weight: normal; margin-top: 2px;">
                                Berlaku khusus di gerbang {{ $ticket->venue->name }}.
                            </div>
                        </td>
                    </tr>
                @elseif($pdfVenues->isNotEmpty())
                    <tr>
                        <td class="label">Lokasi Event</td>
                        <td class="value">
                            @foreach($pdfVenues as $venue)
                                {{ $venue->label }}@if(!$loop->last)<br>@endif
                            @endforeach
                        </td>
                    </tr>
                @elseif($eventner->lokasi)
                    <tr>
                        <td class="label">Lokasi</td>
                        <td class="value">{{ $eventner->lokasi }}</td>
                    </tr>
                @endif
            </table>
        </div>

        <div class="foot">
            Berlaku untuk {{ $ticket->quantity }} orang. Setiap QR Code hanya dapat dipindai satu kali di gerbang masuk.
        </div>
    </div>
</body>
</html>
