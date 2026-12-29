<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class TradeLicense extends Model
{
    protected $fillable = [
        'license_no',
        'verification_token',
        'issue_date',
        'expiry_date',
        'license_fee',
        'status',

        'applicant_name',
        'applicant_name_bengali',
        'father_name',
        'father_name_bengali',
        'mother_name',
        'mother_name_bengali',
        'dob',
        'nid_number',
        'mobile',
        'email',

        'business_name',
        'business_name_bengali',
        'business_category',
        'business_subcategory',
        'business_type',
        'business_type_bengali',
        'ownership_type',
        'capital_amount',
        'business_start_date',
        'business_mobile',
        'business_email',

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
        'business_address',

        'remarks',
        'registered_by',
    ];

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'issue_date' => 'date',
            'expiry_date' => 'date',
            'business_start_date' => 'date',
            'license_fee' => 'decimal:2',
            'capital_amount' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (TradeLicense $tradeLicense) {
            if (empty($tradeLicense->verification_token)) {
                $tradeLicense->verification_token = Str::random(64);
            }

            if (empty($tradeLicense->status)) {
                $tradeLicense->status = 'registered';
            }
        });
    }

    public function registrar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }
}