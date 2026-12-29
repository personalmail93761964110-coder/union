<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class WarishCertificate extends Model
{
    protected $fillable = [
        'certificate_no',
        'verification_token',
        'issue_date',
        'status',

        // Deceased person
        'deceased_name',
        'deceased_name_bn',
        'deceased_father_name',
        'deceased_mother_name',
        'deceased_spouse_name',
        'deceased_nid',
        'deceased_birth_reg_no',
        'deceased_death_reg_no',
        'death_date',
        'deceased_gender',
        'deceased_religion',

        // Applicant
        'applicant_name',
        'applicant_name_bn',
        'applicant_father_name',
        'applicant_mother_name',
        'applicant_spouse_name',
        'applicant_nid',
        'applicant_birth_reg_no',
        'applicant_mobile',
        'applicant_email',
        'applicant_dob',
        'applicant_gender',
        'applicant_marital_status',

        // Location
        'division_code',
        'district_code',
        'upazila_code',
        'union_code',
        'village',
        'village_bn',
        'post_office',
        'post_code',
        'holding_no',
        'road_block_sector',
        'permanent_address',
        'current_address',

        // Heirs
        'heirs',

        // Other
        'certificate_fee',
        'remarks',
        'registered_by',
    ];

    protected function casts(): array
    {
        return [
            'death_date' => 'date',
            'issue_date' => 'date',
            'applicant_dob' => 'date',
            'heirs' => 'array',
            'certificate_fee' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (WarishCertificate $certificate) {

            if (empty($certificate->verification_token)) {
                $certificate->verification_token = Str::random(64);
            }

            if (empty($certificate->status)) {
                $certificate->status = 'registered';
            }
        });
    }

    public function registrar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }
}