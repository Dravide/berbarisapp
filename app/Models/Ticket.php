<?php

namespace App\Models;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Output\QRGdImagePNG;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'eventner_id',
        'venue_id',
        'order_code',
        'buyer_name',
        'buyer_email',
        'buyer_phone',
        'quantity',
        'price_per_ticket',
        'total_amount',
        'autogopay_transaction_id',
        'qr_url',
        'qr_code_path',
        'status',
        'paid_at',
        'checked_in_at',
        'checked_in_by',
        'expires_at',
        'payable_until',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->order_code) {
                $model->order_code = 'tkt-' . strtolower(Str::random(40));
            }
        });

        static::updated(function (self $ticket) {
            if ($ticket->wasChanged('status') && strtoupper((string) $ticket->status) === 'PAID') {
                $pembeli = $ticket->buyer_name ?: 'Penonton';
                \App\Support\InAppNotifier::notifyEventner(
                    $ticket->eventner,
                    'E-Tiket Penonton Lunas',
                    "{$pembeli} membeli {$ticket->quantity} e-tiket (Rp " . number_format((float) $ticket->total_amount, 0, ',', '.') . ').',
                    route('eventner.tickets.index'),
                    'ti-ticket',
                    'info',
                    'ticket',
                );
            }
        });
    }

    protected $casts = [
        'paid_at' => 'datetime',
        'checked_in_at' => 'datetime',
        'expires_at' => 'datetime',
        'payable_until' => 'datetime',
    ];

    public function eventner()
    {
        return $this->belongsTo(Eventner::class);
    }

    /** Tempat yang dibeli. null = tiket berlaku di semua gerbang. */
    public function venue()
    {
        return $this->belongsTo(EventnerVenue::class, 'venue_id');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'PAID');
    }

    public function scopeCheckedIn($query)
    {
        return $query->where('status', 'CHECKED_IN');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'PENDING');
    }

    /**
     * Klaim atomik PENDING → PAID, sekaligus memastikan QR masuk ikut terbuat.
     *
     * WAJIB dipakai semua jalur konfirmasi pembayaran tiket (webhook, job polling,
     * command, tombol konfirmasi manual). `Ticket::where(...)->update([...])` di
     * luar method ini tidak memicu model event, jadi tiket bisa jadi PAID tanpa
     * qr_code_path dan QR-nya tidak muncul di halaman pembeli.
     *
     * Menerima PENDING **dan** EXPIRED. QRIS bisa kedaluwarsa di sisi
     * AutoGoPay sementara pembeli tetap menyelesaikan pembayarannya (QR
     * sudah terlanjur discan, atau webhook kedaluwarsanya telat sampai).
     * Kalau hanya PENDING yang diterima, tiket yang sudah dibayar tidak
     * pernah terbit QR-nya dan uangnya nyangkut.
     *
     * Return false kalau barisnya sudah PAID/FAILED — artinya jalur lain
     * (webhook vs polling) sudah lebih dulu mengklaim, jadi jangan kirim email.
     */
    public function claimPaid(): bool
    {
        return (bool) static::where('id', $this->id)
            ->whereIn('status', ['PENDING', 'EXPIRED'])
            ->update([
                'status' => 'PAID',
                'paid_at' => now(),
                'qr_code_path' => $this->qr_code_path ?: $this->generateEntryQr(),
            ]);
    }

    /**
     * Generate QR tiket masuk (PNG di disk public) dan kembalikan path-nya.
     * Idempoten: menulis ke path yang sama untuk order_code yang sama.
     */
    public function generateEntryQr(): string
    {
        $options = new QROptions;
        $options->outputInterface = QRGdImagePNG::class;
        $options->outputBase64 = false;
        $options->scale = 6;

        $path = 'tickets/' . $this->order_code . '.png';
        Storage::disk('public')->put($path, (new QRCode($options))->render($this->order_code));

        return $path;
    }
}
