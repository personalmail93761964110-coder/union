<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class BirthRecord extends Model
{
    public const CREATED_AT = 'registration_date';

    protected $fillable = [
        'child_name',
        'name_bengali',
        'dob',
        'gender',

        'mother_name',
        'mother_name_bengali',
        'mother_nationality',

        'father_name',
        'father_name_bengali',
        'father_nationality',

        'village',
        'village_bengali',
        'sector',
        'ward',
        'address',
        'address_bengali',

        'division_code',
        'district_code',
        'upazila_code',
        'union_code',

        'hospital_name',
        'attendant_name',
        'registration_office',
        'issuance_date',

        'birth_reg_no',
        'serial_no',
        'registered_by',
    ];

    /**
     * Model attribute casting.
     */
    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'issuance_date' => 'date',
            'registration_date' => 'datetime',
        ];
    }

    /**
     * Registered user relationship.
     */
    public function registrar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    /**
     * Generate unique verification token automatically.
     */
    protected static function booted(): void
    {
        static::creating(function (BirthRecord $birth) {
            if (empty($birth->verification_token)) {
                do {
                    $token = Str::random(64);
                } while (
                    static::where('verification_token', $token)->exists()
                );

                $birth->verification_token = $token;
            }
        });
    }
}