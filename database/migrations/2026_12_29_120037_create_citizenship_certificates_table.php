<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citizenship_certificates', function (Blueprint $table) {
            $table->id();

            // Certificate information
            $table->string('certificate_no')->nullable()->unique();
            $table->string('verification_token', 64)->unique();

            // Applicant information
            $table->string('applicant_name');
            $table->string('applicant_name_bengali')->nullable();

            $table->string('father_name');
            $table->string('father_name_bengali')->nullable();

            $table->string('mother_name');
            $table->string('mother_name_bengali')->nullable();

            $table->string('spouse_name')->nullable();
            $table->string('spouse_name_bengali')->nullable();

            $table->date('dob')->nullable();
            $table->string('gender', 20)->nullable();
            $table->string('marital_status', 30)->nullable();
            $table->string('religion', 50)->nullable();
            $table->string('occupation')->nullable();

            $table->string('nationality')->default('Bangladeshi');
            $table->string('nid_number', 30)->nullable();
            $table->string('birth_reg_no', 30)->nullable();
            $table->string('mobile', 20)->nullable();
            $table->string('email')->nullable();

            // Address information
            $table->unsignedBigInteger('division_code');
            $table->unsignedBigInteger('district_code');
            $table->unsignedBigInteger('upazila_code');
            $table->unsignedBigInteger('union_code');

            $table->string('ward', 50)->nullable();
            $table->string('village');
            $table->string('village_bengali')->nullable();
            $table->string('post_office')->nullable();
            $table->string('post_code', 20)->nullable();
            $table->string('holding_no')->nullable();

            $table->text('present_address')->nullable();
            $table->text('permanent_address')->nullable();

            // Application and certificate status
            $table->string('application_no')->nullable()->unique();
            $table->string('status')->default('pending');
            $table->date('issuance_date')->nullable();
            $table->text('remarks')->nullable();

            // Registrar
            $table->foreignId('registered_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['division_code', 'district_code']);
            $table->index(['upazila_code', 'union_code']);
            $table->index('applicant_name');
            $table->index('mobile');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citizenship_certificates');
    }
};