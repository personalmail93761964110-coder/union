<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class CitizenshipCertificate extends Model
{
    /**
     * User-editable fields only.
     * System-controlled fields are excluded.
     */
    protected $fillable = [
        'applicant_name',
        'applicant_name_bengali',

        'father_name',
        'father_name_bengali',
        'mother_name',
        'mother_name_bengali',

        'spouse_name',
        'spouse_name_bengali',

        'dob',
        'gender',
        'marital_status',
        'religion',
        'occupation',
        'nationality',

        'nid_number',
        'birth_reg_no',
        'mobile',
        'email',

        'division_code',
        'district_code',
        'upazila_code',
        'union_code',

        'ward',
        'village',
        'village_bengali',
        'post_office',
        'post_code',
        'holding_no',
        'present_address',
        'permanent_address',

        'remarks',
    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'issuance_date' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Admin who registered this certificate.
     */
    public function registrar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    /**
     * Automatically generate verification token.
     */
    protected static function booted(): void
    {
        static::creating(function (CitizenshipCertificate $certificate) {

            // Generate unique verification token.
            if (empty($certificate->verification_token)) {
                do {
                    $token = Str::random(64);
                } while (
                    static::where('verification_token', $token)->exists()
                );

                $certificate->verification_token = $token;
            }

            // Default status.
            if (empty($certificate->status)) {
                $certificate->status = 'registered';
            }
        });
    }
}