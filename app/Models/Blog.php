<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Blog extends Model
{
    protected $fillable = [
        'blog_category_id',
        'author_id',
        'slug',
        'title',
        'excerpt',
        'body',
        'image',
        'status',
        'published_at',
        'seo_title',
        'seo_description',
        'source_url',
        'issuing_authority',
        'reference',
        'effective_on',
        'verification_note',
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? url('/storage/'.$this->image) : null;
    }

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'effective_on' => 'date',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }
}
