<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('character_certificates', function (Blueprint $table) {
            $table->id();

            // Certificate Information
            $table->string('certificate_no')->unique()->nullable();
            $table->string('verification_token', 64)->unique()->nullable();
            $table->date('issue_date')->nullable();
            $table->string('status')->default('registered');

            // Applicant Information
            $table->string('applicant_name');
            $table->string('applicant_name_bn')->nullable();

            $table->string('father_name')->nullable();
            $table->string('father_name_bn')->nullable();

            $table->string('mother_name')->nullable();
            $table->string('mother_name_bn')->nullable();

            $table->date('dob')->nullable();
            $table->string('nid_number')->nullable();
            $table->string('birth_reg_no')->nullable();

            $table->string('gender')->nullable();
            $table->string('religion')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('occupation')->nullable();

            // Address Information
            $table->unsignedBigInteger('division_code')->nullable();
            $table->unsignedBigInteger('district_code')->nullable();
            $table->unsignedBigInteger('upazila_code')->nullable();
            $table->unsignedBigInteger('union_code')->nullable();

            $table->string('ward')->nullable();
            $table->string('village')->nullable();
            $table->string('village_bn')->nullable();
            $table->string('post_office')->nullable();
            $table->string('post_code')->nullable();
            $table->string('holding_no')->nullable();

            $table->text('present_address')->nullable();
            $table->text('permanent_address')->nullable();

            // Certificate Details
            $table->text('purpose')->nullable();
            $table->text('remarks')->nullable();
            $table->decimal('certificate_fee', 10, 2)->default(0);

            $table->unsignedBigInteger('registered_by')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('character_certificates');
    }
};