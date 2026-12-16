<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OverlaySetting extends Model
{
    protected $fillable = [
        'eventner_id',
        'active_category_id',
        'active_registration_id',
        'stage_status',
        'stage_break_label',
        'enable_vote_fancam',
        'components',
        'show_header',
        'show_vote_leaderboard',
        'show_kegiatan',
        'show_footer',
        'marquee_text',
    ];

    protected $casts = [
        'components' => 'array',
        'enable_vote_fancam' => 'boolean',
        'show_header' => 'boolean',
        'show_vote_leaderboard' => 'boolean',
        'show_kegiatan' => 'boolean',
        'show_footer' => 'boolean',
    ];

    public function eventner()
    {
        return $this->belongsTo(Eventner::class);
    }

    public function activeCategory()
    {
        return $this->belongsTo(CompetitionCategory::class, 'active_category_id');
    }

    public function activeRegistration()
    {
        return $this->belongsTo(Registration::class, 'active_registration_id');
    }
}
