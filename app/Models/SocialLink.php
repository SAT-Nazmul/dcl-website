<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    protected $fillable = ['platform', 'url', 'sort_order', 'is_visible'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function adminPayload(): array
    {
        return [
            'id' => $this->id,
            'platform' => $this->platform,
            'url' => $this->url ?? '',
            'sort_order' => $this->sort_order,
            'is_visible' => $this->is_visible,
        ];
    }

    /**
     * @return array{platform: string, url: string}
     */
    public function publicPayload(): array
    {
        return [
            'platform' => $this->platform,
            'url' => (string) $this->url,
        ];
    }
}
