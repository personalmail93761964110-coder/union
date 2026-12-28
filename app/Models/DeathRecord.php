<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeathRecord extends Model
{
    public const CREATED_AT = 'registration_date';

    protected $fillable = [
        'deceased_name', 'dod', 'gender', 'age', 'cause_of_death', 'family_contact',
        'next_of_kin', 'village', 'sector', 'registered_by',
    ];

    protected function casts(): array
    {
        return [
            'dod' => 'date',
            'registration_date' => 'datetime',
        ];
    }

    public function registrar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }
}
