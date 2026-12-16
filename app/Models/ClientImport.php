<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientImport extends Model
{
    protected $fillable = ['user_id', 'filename', 'status', 'rows', 'summary'];

    protected function casts(): array
    {
        return [
            'rows' => 'array',
            'summary' => 'array',
        ];
    }
}
