<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReminderRule extends Model
{
    protected $fillable = [
        'name',
        'applies_to',
        'send_time',
        'email_template_id',
        'offsets',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'offsets' => 'array',
        ];
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(EmailTemplate::class, 'email_template_id');
    }
}
