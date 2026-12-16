<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'client_code',
        'type',
        'name',
        'image',
        'contact_person',
        'designation',
        'country',
        'city',
        'address',
        'preferred_language',
        'time_zone',
        'status',
        'tin',
        'bin',
        'company_registration',
        'license_references',
        'notes',
    ];

    public function contacts(): HasMany
    {
        return $this->hasMany(ClientContact::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ClientImage::class);
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class)
            ->withPivot(['id', 'start_date', 'end_date', 'status', 'notes']);
    }
}
