<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventnerWaitlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'eventner_id',
        'school_name',
        'whatsapp',
        'category_interest',
        'ip_address',
        'notified_at',
    ];

    protected $casts = [
        'notified_at' => 'datetime',
    ];

    public function eventner(): BelongsTo
    {
        return $this->belongsTo(Eventner::class);
    }

    /**
     * Normalisasi nomor WhatsApp ke format angka 62xxx agar duplikasi
     * antara "0812..." dan "+62812..." terdeteksi konsisten.
     */
    public static function normalizeWhatsapp(string $raw): string
    {
        $digits = preg_replace('/[^0-9]/', '', trim($raw)) ?? '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }
}
