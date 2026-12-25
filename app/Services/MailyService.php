<?php

namespace App\Services;

use App\Models\Ticket;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class MailyService
{
    private string $from;
    private string $endpoint;
    private ?string $apiKey;

    public function __construct()
    {
        $configuredFrom = config('maily.from') ?: config('mail.from.address');
        $this->from = ($configuredFrom && $configuredFrom !== 'hello@example.com')
            ? (string) $configuredFrom
            : 'noreply@berbaris.app';
        $this->endpoint = (string) config('maily.endpoint', 'https://maily.id/api/v1/emails/send');
        $this->apiKey = config('maily.api_key') ? (string) config('maily.api_key') : null;
    }

    public function sendBookingConfirmation(
        string $toEmail,
        string $schoolName,
        string $eventName,
        string $magicLink,
        array  $categories,
        string $npsn,
        string $noHp
    ): bool {
        $categoryList = implode('', array_map(fn($cat) => "
            <tr>
                <td style='padding:8px 12px;border-bottom:1px solid #f0f0f0;font-weight:600;'>{$cat['name']}</td>
                <td style='padding:8px 12px;border-bottom:1px solid #f0f0f0;text-align:center;'>{$cat['teams']}</td>
            </tr>
        ", $categories));

        $html = "
        <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);'>
            <div style='background:linear-gradient(135deg,#0062FF,#004dcc);padding:32px 24px;text-align:center;'>
                <h1 style='color:#fff;margin:0;font-size:22px;font-weight:700;'>Booking Berhasil!</h1>
                <p style='color:rgba(255,255,255,0.85);margin:8px 0 0;font-size:14px;'>{$eventName}</p>
            </div>
            <div style='padding:28px 24px;'>
                <p style='color:#374151;font-size:15px;line-height:1.6;margin:0 0 16px;'>
                    Yth. <strong>{$schoolName}</strong>,
                </p>
                <p style='color:#6b7280;font-size:14px;line-height:1.6;margin:0 0 20px;'>
                    Booking pendaftaran Anda telah berhasil dicatat. Berikut ringkasan data pendaftaran Anda:
                </p>

                <div style='background:#f8fafc;border-radius:10px;padding:16px;margin-bottom:20px;'>
                    <table style='width:100%;font-size:14px;color:#374151;'>
                        <tr><td style='padding:4px 0;color:#9ca3af;'>NPSN</td><td style='padding:4px 0;font-weight:600;text-align:right;'>{$npsn}</td></tr>
                        <tr><td style='padding:4px 0;color:#9ca3af;'>No HP</td><td style='padding:4px 0;font-weight:600;text-align:right;'>{$noHp}</td></tr>
                        <tr><td style='padding:4px 0;color:#9ca3af;'>Email</td><td style='padding:4px 0;font-weight:600;text-align:right;'>{$toEmail}</td></tr>
                    </table>
                </div>

                <h3 style='color:#111827;font-size:15px;margin:0 0 10px;font-weight:600;'>Kategori Terdaftar</h3>
                <table style='width:100%;border-collapse:collapse;margin-bottom:20px;font-size:14px;'>
                    <thead>
                        <tr style='background:#f8fafc;'>
                            <th style='padding:8px 12px;text-align:left;font-weight:600;color:#374151;border-bottom:2px solid #e5e7eb;'>Kategori</th>
                            <th style='padding:8px 12px;text-align:center;font-weight:600;color:#374151;border-bottom:2px solid #e5e7eb;'>Jml Tim</th>
                        </tr>
                    </thead>
                    <tbody>
                        {$categoryList}
                    </tbody>
                </table>

                <div style='background:rgba(0,98,255,0.06);border:1px solid rgba(0,98,255,0.15);border-radius:10px;padding:16px;margin-bottom:24px;'>
                    <p style='font-weight:600;color:#0062FF;margin:0 0 8px;font-size:14px;'>Langkah Selanjutnya:</p>
                    <ol style='color:#374151;font-size:13px;line-height:1.7;margin:0;padding-left:18px;'>
                        <li>Klik tombol <strong>Kelola Pendaftaran</strong> di bawah untuk masuk ke halaman manajemen pasukan.</li>
                        <li>Upload berkas yang diperlukan: logo sekolah, surat tugas, foto pelatih, dan foto peserta.</li>
                        <li>Isi data peserta (danton & anggota) secara lengkap.</li>
                        <li>Setelah semua data lengkap, klik <strong>Finalisasi & Kirim</strong> untuk mengirim data ke panitia.</li>
                    </ol>
                </div>

                <div style='text-align:center;margin-bottom:24px;'>
                    <a href='{$magicLink}' style='display:inline-block;background:linear-gradient(135deg,#0062FF,#004dcc);color:#ffffff;text-decoration:none;padding:14px 36px;border-radius:10px;font-weight:700;font-size:15px;box-shadow:0 4px 14px rgba(0,98,255,0.3);'>
                        Kelola Pendaftaran
                    </a>
                    <p style='color:#9ca3af;font-size:12px;margin:10px 0 0;'>Simpan email ini untuk akses kapan saja ke halaman manajemen pasukan Anda.</p>
                </div>

                <div style='border-top:1px solid #f0f0f0;padding-top:16px;text-align:center;'>
                    <p style='color:#9ca3af;font-size:12px;margin:0;'>
                        Link di atas bersifat rahasia. Jangan bagikan kepada pihak yang tidak berkepentingan.
                    </p>
                </div>
            </div>
        </div>";

        return $this->send($toEmail, "Booking {$eventName} - {$schoolName}", $html);
    }

    /**
     * Kirim email notifikasi tiket ke buyer.
     * Idempoten: jika sudah pernah dikirim, skip.
     *
     * @return bool true jika email benar-benar terkirim
     */
    public function sendTicketConfirmation(Ticket $ticket): bool
    {
        $cacheKey = 'ticket:email_sent:' . $ticket->id;
        if (Cache::has($cacheKey)) {
            return false;
        }

        $eventner = $ticket->eventner;
        $eventName = htmlspecialchars($eventner->nama_event ?? 'Event', ENT_QUOTES);
        $url = $eventner->publicUrl('ticket', ['confirmOrder' => $ticket->order_code]);
        $pdfUrl = $eventner->publicUrl('ticket.pdf', ['orderCode' => $ticket->order_code]);

        if (!$ticket->qr_code_path || !Storage::disk('public')->exists($ticket->qr_code_path)) {
            try {
                $ticket->qr_code_path = $ticket->generateEntryQr();
                $ticket->save();
            } catch (\Throwable $e) {
                Log::warning('MailyService: generateEntryQr failed', ['error' => $e->getMessage()]);
            }
        }

        $pdfBinary = null;
        if ($ticket->qr_code_path && Storage::disk('public')->exists($ticket->qr_code_path)) {
            try {
                $pdfBinary = Pdf::loadView('livewire.public.partials.pdf.ticket', [
                    'eventner' => $eventner,
                    'ticket' => $ticket,
                    'qrPath' => public_path('storage/' . $ticket->qr_code_path),
                ])
                    ->setPaper('A5', 'portrait')
                    ->setOption('margin-top', '10mm')
                    ->setOption('margin-bottom', '10mm')
                    ->setOption('margin-left', '10mm')
                    ->setOption('margin-right', '10mm')
                    ->output();
            } catch (\Throwable $e) {
                Log::warning('MailyService: PDF generation failed for email attachment', [
                    'order' => $ticket->order_code,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $total = number_format($ticket->total_amount, 0, ',', '.');
        $paidAt = optional($ticket->paid_at)->translatedFormat('d F Y, H:i') ?? '-';
        $pricePer = number_format($ticket->price_per_ticket, 0, ',', '.');
        $qty = (int) $ticket->quantity;
        $orderCode = htmlspecialchars($ticket->order_code, ENT_QUOTES);
        $buyerName = htmlspecialchars($ticket->buyer_name, ENT_QUOTES);

        // Tempat yang dibeli — tiket hanya berlaku di gerbang ini. Dicetak
        // sebagai baris tersendiri supaya pembeli tidak salah datang ke lokasi lain.
        $venueRow = '';
        $gateStep = 'Datang ke lokasi event pada hari H.';
        if ($ticket->venue) {
            $venueName = htmlspecialchars($ticket->venue->name, ENT_QUOTES);
            $venueAlamat = $ticket->venue->alamat
                ? '<span style="color:#9ca3af;font-weight:400;"> &mdash; ' . htmlspecialchars($ticket->venue->alamat, ENT_QUOTES) . '</span>'
                : '';

            $venueRow = "<tr><td style='padding:6px 0;color:#9ca3af;'>Tempat Pelaksanaan</td><td style='padding:6px 0;font-weight:600;text-align:right;'>{$venueName}{$venueAlamat}</td></tr>";
            $gateStep = "Datang ke <strong>{$venueName}</strong> pada hari H &mdash; tiket ini hanya berlaku di gerbang tersebut.";
        }

        $html = "
        <div style='background:#f1f5f9;padding:32px 16px;font-family:Inter,Arial,sans-serif;'>
            <div style='max-width:600px;margin:0 auto;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e2e8f0;box-shadow:0 8px 24px rgba(15,23,42,0.06);'>
                <div style='background:#0f172a;padding:32px 28px;text-align:center;'>
                    <span style='display:inline-block;background:#16a34a;color:#ffffff;font-size:11px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;padding:5px 12px;border-radius:999px;margin-bottom:12px;'>Pembayaran Berhasil</span>
                    <h1 style='color:#ffffff;margin:0;font-size:22px;font-weight:800;line-height:1.3;'>E-Ticket Anda Sudah Aktif</h1>
                    <p style='color:#cbd5e1;margin:6px 0 0;font-size:14px;'>{$eventName}</p>
                </div>

                <div style='padding:28px;'>
                    <p style='color:#0f172a;font-size:15px;line-height:1.6;margin:0 0 8px;'>
                        Halo, <strong>{$buyerName}</strong>
                    </p>
                    <p style='color:#475569;font-size:14px;line-height:1.6;margin:0 0 22px;'>
                        Terima kasih! Pembayaran tiket Anda telah kami terima. Berkas <strong>E-Ticket PDF</strong> sudah kami lampirkan pada email ini.
                    </p>

                    <div style='background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:18px;margin-bottom:22px;'>
                        <table style='width:100%;border-collapse:collapse;font-size:13.5px;color:#0f172a;'>
                            <tr>
                                <td style='padding:7px 0;color:#64748b;border-bottom:1px solid #e2e8f0;'>Kode Tiket</td>
                                <td style='padding:7px 0;font-weight:700;text-align:right;font-family:monospace;font-size:12px;word-break:break-all;border-bottom:1px solid #e2e8f0;'>{$orderCode}</td>
                            </tr>
                            {$venueRow}
                            <tr>
                                <td style='padding:7px 0;color:#64748b;border-bottom:1px solid #e2e8f0;'>Pemegang Tiket</td>
                                <td style='padding:7px 0;font-weight:600;text-align:right;border-bottom:1px solid #e2e8f0;'>{$buyerName}</td>
                            </tr>
                            <tr>
                                <td style='padding:7px 0;color:#64748b;border-bottom:1px solid #e2e8f0;'>Jumlah</td>
                                <td style='padding:7px 0;font-weight:600;text-align:right;border-bottom:1px solid #e2e8f0;'>{$qty} tiket</td>
                            </tr>
                            <tr>
                                <td style='padding:7px 0;color:#64748b;border-bottom:1px solid #e2e8f0;'>Harga Satuan</td>
                                <td style='padding:7px 0;font-weight:600;text-align:right;border-bottom:1px solid #e2e8f0;'>Rp {$pricePer}</td>
                            </tr>
                            <tr>
                                <td style='padding:7px 0;color:#64748b;border-bottom:1px solid #e2e8f0;'>Total Pembayaran</td>
                                <td style='padding:7px 0;font-weight:800;text-align:right;color:#2563eb;border-bottom:1px solid #e2e8f0;'>Rp {$total}</td>
                            </tr>
                            <tr>
                                <td style='padding:7px 0;color:#64748b;'>Waktu Bayar</td>
                                <td style='padding:7px 0;font-weight:600;text-align:right;'>{$paidAt}</td>
                            </tr>
                        </table>
                    </div>

                    <div style='background:#eff6ff;border:1px solid #bfdbfe;border-radius:12px;padding:16px 18px;margin-bottom:24px;'>
                        <p style='font-weight:700;color:#1d4ed8;margin:0 0 8px;font-size:13.5px;'>Cara Menggunakan E-Ticket:</p>
                        <ol style='color:#1e293b;font-size:13px;line-height:1.7;margin:0;padding-left:18px;'>
                            <li>Unduh dan simpan lampiran <strong>tiket-{$orderCode}.pdf</strong> di email ini.</li>
                            <li>{$gateStep}</li>
                            <li>Tunjukkan QR Code yang ada di dalam file PDF kepada panitia di gerbang.</li>
                        </ol>
                    </div>

                    <div style='text-align:center;margin-bottom:24px;'>
                        <a href='{$url}' style='display:inline-block;background:#2563eb;color:#ffffff;text-decoration:none;padding:13px 32px;border-radius:10px;font-weight:700;font-size:14px;'>
                            Lihat Tiket Online
                        </a>
                        <p style='color:#64748b;font-size:12.5px;margin:14px 0 0;'>
                            Atau <a href='{$pdfUrl}' style='color:#2563eb;font-weight:600;text-decoration:none;'>unduh ulang PDF tiket di sini</a>.
                        </p>
                    </div>

                    <div style='border-top:1px solid #e2e8f0;padding-top:16px;text-align:center;'>
                        <p style='color:#94a3b8;font-size:12px;margin:0;'>
                            Jika Anda tidak merasa melakukan pembelian ini, silakan abaikan email ini.
                        </p>
                    </div>
                </div>
            </div>
        </div>";

        $sent = $this->sendWithAttachment(
            $ticket->buyer_email,
            "E-Ticket {$eventName} - {$ticket->order_code}",
            $html,
            $pdfBinary,
            'tiket-' . $ticket->order_code . '.pdf'
        );

        if ($sent) {
            Cache::forever($cacheKey, true);
        }

        return $sent;
    }

    /**
     * Kirim notifikasi ke eventner bahwa pendaftaran disetujui.
     */
    public function sendEventnerApproved(string $toEmail, string $name, string $eventName): bool
    {
        $loginUrl = route('login');

        $html = "
        <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);'>
            <div style='background:linear-gradient(135deg,#0062FF,#004dcc);padding:32px 24px;text-align:center;'>
                <h1 style='color:#fff;margin:0;font-size:22px;font-weight:700;'>Pendaftaran Disetujui!</h1>
                <p style='color:rgba(255,255,255,0.85);margin:8px 0 0;font-size:14px;'>{$eventName}</p>
            </div>
            <div style='padding:28px 24px;'>
                <p style='color:#374151;font-size:15px;line-height:1.6;margin:0 0 16px;'>
                    Yth. <strong>{$name}</strong>,
                </p>
                <p style='color:#6b7280;font-size:14px;line-height:1.6;margin:0 0 20px;'>
                    Selamat! Pendaftaran event <strong>{$eventName}</strong> Anda telah disetujui oleh admin.
                    Anda sekarang dapat masuk ke dashboard dan mulai mengelola event Anda.
                </p>
                <div style='text-align:center;margin-bottom:24px;'>
                    <a href='{$loginUrl}' style='display:inline-block;background:linear-gradient(135deg,#0062FF,#004dcc);color:#ffffff;text-decoration:none;padding:14px 36px;border-radius:10px;font-weight:700;font-size:15px;box-shadow:0 4px 14px rgba(0,98,255,0.3);'>
                        Masuk ke Dashboard
                    </a>
                </div>
            </div>
        </div>";

        return $this->send($toEmail, "Pendaftaran {$eventName} Disetujui", $html);
    }

    /**
     * Kirim notifikasi ke eventner bahwa pendaftaran ditolak.
     */
    public function sendEventnerRejected(string $toEmail, string $name, string $eventName, string $reason): bool
    {
        $html = "
        <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);'>
            <div style='background:linear-gradient(135deg,#dc3545,#b02a37);padding:32px 24px;text-align:center;'>
                <h1 style='color:#fff;margin:0;font-size:22px;font-weight:700;'>Pendaftaran Ditolak</h1>
                <p style='color:rgba(255,255,255,0.85);margin:8px 0 0;font-size:14px;'>{$eventName}</p>
            </div>
            <div style='padding:28px 24px;'>
                <p style='color:#374151;font-size:15px;line-height:1.6;margin:0 0 16px;'>
                    Yth. <strong>{$name}</strong>,
                </p>
                <p style='color:#6b7280;font-size:14px;line-height:1.6;margin:0 0 20px;'>
                    Mohon maaf, pendaftaran event <strong>{$eventName}</strong> Anda ditolak dengan alasan:
                </p>
                <div style='background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:16px;margin-bottom:20px;'>
                    <p style='color:#dc2626;font-size:14px;margin:0;'>{$reason}</p>
                </div>
                <p style='color:#6b7280;font-size:14px;line-height:1.6;'>
                    Silakan daftar kembali dengan data yang benar atau hubungi admin jika ada pertanyaan.
                </p>
            </div>
        </div>";

        return $this->send($toEmail, "Pendaftaran {$eventName} Ditolak", $html);
    }

    /**
     * Kirim peringatan trial akan berakhir.
     */
    public function sendTrialExpiring(string $toEmail, string $name, string $eventName, int $daysLeft): bool
    {
        $dashboardUrl = route('dashboard');

        $html = "
        <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);'>
            <div style='background:linear-gradient(135deg,#f59e0b,#d97706);padding:32px 24px;text-align:center;'>
                <h1 style='color:#fff;margin:0;font-size:22px;font-weight:700;'>Masa Trial Hampir Berakhir</h1>
                <p style='color:rgba(255,255,255,0.85);margin:8px 0 0;font-size:14px;'>{$eventName}</p>
            </div>
            <div style='padding:28px 24px;'>
                <p style='color:#374151;font-size:15px;line-height:1.6;margin:0 0 16px;'>
                    Yth. <strong>{$name}</strong>,
                </p>
                <p style='color:#6b7280;font-size:14px;line-height:1.6;margin:0 0 20px;'>
                    Masa trial akun <strong>{$eventName}</strong> Anda akan berakhir dalam <strong>{$daysLeft} hari</strong>.
                    Setelah masa trial berakhir, beberapa fitur premium akan terkunci.
                </p>
                <p style='color:#6b7280;font-size:14px;line-height:1.6;margin:0 0 20px;'>
                    Upgrade ke paket berbayar untuk menikmati semua fitur tanpa batasan.
                </p>
                <div style='text-align:center;margin-bottom:24px;'>
                    <a href='{$dashboardUrl}' style='display:inline-block;background:linear-gradient(135deg,#0062FF,#004dcc);color:#ffffff;text-decoration:none;padding:14px 36px;border-radius:10px;font-weight:700;font-size:15px;box-shadow:0 4px 14px rgba(0,98,255,0.3);'>
                        Ke Dashboard
                    </a>
                </div>
            </div>
        </div>";

        return $this->send($toEmail, "Masa Trial {$eventName} Akan Berakhir", $html);
    }

    /**
     * Maily.id API belum mendukung lampiran biner (attachment), jadi tiket
     * dikirim dengan tautan unduh PDF langsung di dalam isi email HTML & teks.
     */
    private function sendWithAttachment(string $toEmail, string $subject, string $html, ?string $pdfBinary, string $filename): bool
    {
        return $this->send($toEmail, $subject, $html);
    }

    /**
     * Helper — kirim email transaksional melalui HTTP API Maily.id (Amazon SES).
     */
    private function send(string $toEmail, string $subject, string $html): bool
    {
        // Jangan kirim email sungguhan saat testing / dinonaktifkan.
        if (! config('maily.enabled')) {
            Log::info("Maily: suppressed (disabled) — {$toEmail} — {$subject}");
            return false;
        }

        if (! $this->apiKey) {
            Log::warning("Maily: API key belum dikonfigurasi (MAILY_API_KEY kosong) — {$toEmail} — {$subject}");
            return false;
        }

        try {
            $fromName = $this->resolveFromName();
            $fromHeader = "{$fromName} <{$this->from}>";
            $replyTo = $this->resolveReplyTo();

            $payload = [
                'from' => $fromHeader,
                'to' => trim($toEmail),
                'subject' => $subject,
                'html' => $this->wrapHtmlDocument($html, $subject),
                'text' => $this->htmlToPlainText($html),
            ];

            if ($replyTo) {
                $payload['reply_to'] = $replyTo;
            }

            $response = Http::timeout(15)
                ->withHeaders([
                    'X-API-Key' => $this->apiKey,
                    'Accept' => 'application/json',
                ])
                ->post($this->endpoint, $payload);

            if ($response->successful()) {
                Log::info("Maily API: Email queued to {$toEmail} — {$subject}", [
                    'id' => $response->json('id'),
                    'status' => $response->json('status'),
                ]);
                return true;
            }

            Log::error("Maily API: Failed sending email to {$toEmail}", [
                'status' => $response->status(),
                'code' => $response->json('code'),
                'error' => $response->json('error'),
                'details' => $response->json('details'),
            ]);
            return false;
        } catch (\Throwable $e) {
            Log::error("Maily API: Exception sending email to {$toEmail}", [
                'subject' => $subject,
                'message' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Pastikan nama pengirim selalu nama brand (bukan "Laravel" / "Example").
     */
    private function resolveFromName(): string
    {
        $configured = trim((string) config('mail.from.name', ''));
        if ($configured !== '' && ! in_array(strtolower($configured), ['laravel', 'example'], true)) {
            return $configured;
        }

        if (function_exists('app_name')) {
            $brand = trim((string) app_name());
            if ($brand !== '' && ! in_array(strtolower($brand), ['laravel', 'example'], true)) {
                return $brand;
            }
        }

        return 'Berbaris App';
    }

    /**
     * Alamat Reply-To polos (tanpa display name, sesuai spesifikasi Maily API).
     */
    private function resolveReplyTo(): ?string
    {
        $configured = trim((string) config('mail.reply_to.address', ''));
        if ($configured !== '' && filter_var($configured, FILTER_VALIDATE_EMAIL)) {
            return $configured;
        }

        try {
            if (function_exists('get_setting')) {
                $contact = json_decode((string) get_setting('landing_contact', ''), true);
                $email = trim((string) ($contact['email'] ?? ''));
                if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    return $email;
                }
            }
        } catch (\Throwable) {
            // Abaikan bila tabel settings belum tersedia di konteks CLI/testing
        }

        return null;
    }

    /**
     * Bungkus fragmen HTML ke dokumen HTML5 lengkap agar lolos filter spam.
     */
    private function wrapHtmlDocument(string $html, string $subject): string
    {
        if (stripos($html, '<html') !== false) {
            return $html;
        }

        $safeTitle = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');

        return "<!DOCTYPE html><html lang=\"id\"><head><meta charset=\"UTF-8\"><meta name=\"viewport\" content=\"width=device-width,initial-scale=1.0\"><title>{$safeTitle}</title></head><body style=\"margin:0;padding:16px;background-color:#f3f4f6;\">{$html}</body></html>";
    }

    /**
     * Turunkan versi teks polos (text/plain) agar email dikirim sebagai multipart/alternative.
     */
    private function htmlToPlainText(string $html): string
    {
        // Pertahankan URL tautan dalam format "Teks (https://...)"
        $text = preg_replace_callback(
            '/<a\b[^>]*href=["\']([^"\']+)["\'][^>]*>(.*?)<\/a>/is',
            fn (array $m) => trim(strip_tags($m[2])) . ' (' . $m[1] . ')',
            $html
        ) ?? $html;

        $text = preg_replace('/<(br|\/p|\/div|\/tr|\/li|\/h[1-6])\b[^>]*>/i', "\n", $text) ?? $text;
        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace("/[ \t]+/", ' ', $text) ?? $text;
        $text = preg_replace("/\n{3,}/", "\n\n", $text) ?? $text;

        return trim($text);
    }
}
