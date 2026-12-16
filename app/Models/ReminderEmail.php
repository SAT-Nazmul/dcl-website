<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReminderEmail extends Model
{
    protected $fillable = [
        'compliance_item_id',
        'client_id',
        'reminder_rule_id',
        'email_template_id',
        'client_name',
        'recipient',
        'kind',
        'offset_days',
        'subject',
        'body',
        'status',
        'error',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(ComplianceItem::class, 'compliance_item_id');
    }
}
