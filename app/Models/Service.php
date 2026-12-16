<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'summary',
        'body',
        'group_slug',
        'group_name',
        'group_summary',
        'display_order',
        'status',
        'seo_title',
        'seo_description',
    ];

    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(Client::class)
            ->withPivot(['start_date', 'end_date', 'status', 'notes']);
    }
}
