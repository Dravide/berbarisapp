<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventnerBarrack extends Model
{
    use HasFactory;

    protected $fillable = [
        'eventner_id',
        'competition_category_id',
        'name',
        'building',
        'floor',
        'capacity_teams',
        'pic_name',
        'pic_phone',
        'notes',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'capacity_teams' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function eventner()
    {
        return $this->belongsTo(Eventner::class);
    }

    public function competitionCategory()
    {
        return $this->belongsTo(CompetitionCategory::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class, 'barrack_id');
    }

    public function getLocationLabelAttribute(): string
    {
        return collect([$this->building, $this->floor])
            ->filter(fn ($v) => filled($v))
            ->implode(' — ');
    }

    /** Daftar tag fasilitas yang dipisahkan koma dari kolom notes. */
    public function getFacilityTagsAttribute(): array
    {
        if (! filled($this->notes)) {
            return [];
        }

        return array_values(array_filter(
            array_map('trim', explode(',', (string) $this->notes)),
            fn ($v) => $v !== ''
        ));
    }

    /** Nomor WA siap pakai untuk tautan wa.me (62...). */
    public function getWhatsappUrlAttribute(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->pic_phone);
        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return 'https://wa.me/' . $digits;
    }
}
