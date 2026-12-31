<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Format tunggal untuk definisi field pendaftaran dinamis (field builder).
 * Dipakai bersama oleh GET /events/{slug}/registration-form dan
 * RegistrationResource (/portal/registration, /qr/scan, /register) agar
 * aplikasi mobile menerima struktur custom_fields yang 100% identik.
 */
class RegistrationFieldResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isFile = $this->isFile();

        return [
            'id' => $this->id,
            'field_key' => $this->field_key,
            'label' => $this->label,
            'type' => $this->type,
            'section' => $this->section ?: 'umum',
            'is_required' => (bool) $this->is_required,
            'is_builtin' => (bool) $this->is_builtin,
            'builtin_source' => $this->builtin_source,
            'is_file' => $isFile,
            'options' => $this->options,
            'default_value' => $this->default_value,
            'help_text' => $this->help_text,
            'max_length' => $isFile ? null : $this->maxLength(),
            'max_kb' => $isFile ? ($this->max_kb ?: 5120) : null,
            'wilayah_level' => $this->type === 'wilayah' ? ($this->wilayah_level ?: 'auto') : null,
            'wilayah_depth' => $this->type === 'wilayah' ? $this->kedalamanWilayah() : null,
            'sort_order' => (int) $this->sort_order,
        ];
    }
}
