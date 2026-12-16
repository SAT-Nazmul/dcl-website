<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = ['user_id', 'action', 'subject_type', 'subject_id', 'summary', 'created_at'];

    public static function record(?int $userId, string $action, ?string $subjectType, ?int $subjectId, string $summary): void
    {
        static::query()->create([
            'user_id' => $userId,
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'summary' => $summary,
            'created_at' => now(),
        ]);
    }
}
