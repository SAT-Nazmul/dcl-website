<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'eyebrow',
        'headline',
        'body',
        'primary_label',
        'primary_path',
        'secondary_label',
        'secondary_path',
        'image_path',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function adminPayload(): array
    {
        return [
            'id' => $this->id,
            'eyebrow' => $this->eyebrow,
            'headline' => $this->headline,
            'body' => $this->body,
            'primary_label' => $this->primary_label,
            'primary_path' => $this->primary_path,
            'secondary_label' => $this->secondary_label ?? '',
            'secondary_path' => $this->secondary_path ?? '',
            'image_url' => Setting::publicUrl($this->image_path),
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function publicPayload(): array
    {
        return [
            'eyebrow' => $this->eyebrow,
            'headline' => $this->headline,
            'body' => $this->body,
            'primary_label' => $this->primary_label,
            'primary_path' => $this->primary_path,
            'secondary_label' => $this->secondary_label ?? '',
            'secondary_path' => $this->secondary_path ?? '',
            'image_url' => Setting::publicUrl($this->image_path),
        ];
    }
}
