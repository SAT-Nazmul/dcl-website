<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmailTemplate extends Model
{
    protected $fillable = ['name', 'subject', 'body'];

    public function rules(): HasMany
    {
        return $this->hasMany(ReminderRule::class);
    }
}
