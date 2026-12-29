<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warish_certificates', function (Blueprint $table) {
            $table->id();

            $table->string('certificate_no')->unique();
            $table->string('verification_token', 64)->unique();

            // Deceased person
            $table->string('deceased_name');
            $table->string('deceased_name_bn')->nullable();
            $table->string('deceased_father_name')->nullable();
            $table->string('deceased_mother_name')->nullable();
            $table->string('deceased_spouse_name')->nullable();
            $table->string('deceased_nid')->nullable();
            $table->string('deceased_birth_reg_no')->nullable();
            $table->string('deceased_death_reg_no')->nullable();
            $table->date('death_date')->nullable();
            $table->string('deceased_gender')->nullable();
            $table->string('deceased_religion')->nullable();

            // Applicant
            $table->string('applicant_name');
            $table->string('applicant_name_bn')->nullable();
            $table->string('applicant_father_name')->nullable();
            $table->string('applicant_mother_name')->nullable();
            $table->string('applicant_spouse_name')->nullable();
            $table->string('applicant_nid')->nullable();
            $table->string('applicant_birth_reg_no')->nullable();
            $table->string('applicant_mobile', 20);
            $table->string('applicant_email')->nullable();
            $table->date('applicant_dob')->nullable();
            $table->string('applicant_gender')->nullable();
            $table->string('applicant_marital_status')->nullable();

            // Location
            $table->unsignedBigInteger('division_code');
            $table->unsignedBigInteger('district_code');
            $table->unsignedBigInteger('upazila_code');
            $table->unsignedBigInteger('union_code');

            $table->string('ward', 50)->nullable();
            $table->string('village')->nullable();
            $table->string('village_bn')->nullable();
            $table->string('post_office')->nullable();
            $table->string('post_code', 20)->nullable();
            $table->string('holding_no')->nullable();
            $table->string('road_block_sector')->nullable();
            $table->text('permanent_address')->nullable();
            $table->text('current_address')->nullable();

            // Heirs list: multiple records stored as JSON
            $table->json('heirs');

            // Certificate
            $table->date('issue_date')->nullable();
            $table->decimal('certificate_fee', 10, 2)->default(0);
            $table->string('status')->default('registered');
            $table->text('remarks')->nullable();

            $table->unsignedBigInteger('registered_by')->nullable();

            $table->timestamps();

            $table->index(['certificate_no', 'applicant_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warish_certificates');
    }
};