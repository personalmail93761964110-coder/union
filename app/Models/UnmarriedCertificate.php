<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class UnmarriedCertificate extends Model
{
    /**
     * Only user-editable fields.
     */
    protected $fillable = [
        'applicant_name',
        'applicant_name_bn',

        'father_name',
        'father_name_bn',

        'mother_name',
        'mother_name_bn',

        'dob',
        'nid_number',
        'birth_reg_no',

        'gender',
        'religion',
        'occupation',

        'division_code',
        'district_code',
        'upazila_code',
        'union_code',

        'ward',
        'village',
        'village_bn',
        'post_office',
        'post_code',
        'holding_no',

        'present_address',
        'permanent_address',

        'purpose',
        'remarks',
        'certificate_fee',
    ];

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'issue_date' => 'date',
            'certificate_fee' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (UnmarriedCertificate $certificate) {

            // Generate unique verification token.
            if (empty($certificate->verification_token)) {
                do {
                    $token = Str::random(64);
                } while (
                    static::where(
                        'verification_token',
                        $token
                    )->exists()
                );

                $certificate->verification_token = $token;
            }

            // Default status.
            if (empty($certificate->status)) {
                $certificate->status = 'registered';
            }
        });
    }

    public function registrar(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'registered_by'
        );
    }
}