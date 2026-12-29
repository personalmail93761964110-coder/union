<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trade_licenses', function (Blueprint $table) {
            $table->id();

            // License information
            $table->string('license_no')->nullable()->unique();
            $table->string('verification_token', 64)->unique();
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->decimal('license_fee', 10, 2)->default(0);
            $table->string('status')->default('registered');

            // Applicant information
            $table->string('applicant_name');
            $table->string('applicant_name_bengali')->nullable();
            $table->string('father_name')->nullable();
            $table->string('father_name_bengali')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('mother_name_bengali')->nullable();
            $table->date('dob')->nullable();
            $table->string('nid_number', 30)->nullable();
            $table->string('mobile', 20);
            $table->string('email')->nullable();

            // Business information
            $table->string('business_name');
            $table->string('business_name_bengali')->nullable();
            $table->string('business_category')->nullable();
            $table->string('business_subcategory')->nullable();
            $table->string('business_type')->nullable();
            $table->string('business_type_bengali')->nullable();
            $table->string('ownership_type')->nullable();
            $table->decimal('capital_amount', 15, 2)->default(0);
            $table->date('business_start_date')->nullable();
            $table->string('business_mobile', 20)->nullable();
            $table->string('business_email')->nullable();

            // Address
            $table->unsignedBigInteger('division_code')->nullable();
            $table->unsignedBigInteger('district_code')->nullable();
            $table->unsignedBigInteger('upazila_code')->nullable();
            $table->unsignedBigInteger('union_code')->nullable();

            $table->string('ward', 20)->nullable();
            $table->string('village')->nullable();
            $table->string('village_bengali')->nullable();
            $table->string('post_office')->nullable();
            $table->string('post_code', 20)->nullable();
            $table->string('holding_no')->nullable();
            $table->text('business_address')->nullable();

            // Additional information
            $table->text('remarks')->nullable();
            $table->foreignId('registered_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('mobile');
            $table->index('nid_number');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trade_licenses');
    }
};