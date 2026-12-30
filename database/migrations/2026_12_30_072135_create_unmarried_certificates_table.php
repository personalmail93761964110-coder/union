<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unmarried_certificates', function (Blueprint $table) {
            $table->id();

            // Certificate information
            $table->string('certificate_no')->nullable()->unique();
            $table->string('verification_token', 64)->nullable()->unique();
            $table->date('issue_date')->nullable();
            $table->string('status')->default('registered');

            // Applicant information
            $table->string('applicant_name');
            $table->string('applicant_name_bn')->nullable();

            $table->string('father_name')->nullable();
            $table->string('father_name_bn')->nullable();

            $table->string('mother_name')->nullable();
            $table->string('mother_name_bn')->nullable();

            $table->date('dob')->nullable();
            $table->string('nid_number', 50)->nullable();
            $table->string('birth_reg_no', 50)->nullable();

            $table->string('gender', 50)->nullable();
            $table->string('religion', 100)->nullable();
            $table->string('occupation')->nullable();

            // Location information
            $table->unsignedBigInteger('division_code')->nullable();
            $table->unsignedBigInteger('district_code')->nullable();
            $table->unsignedBigInteger('upazila_code')->nullable();
            $table->unsignedBigInteger('union_code')->nullable();

            $table->string('ward', 50)->nullable();
            $table->string('village')->nullable();
            $table->string('village_bn')->nullable();
            $table->string('post_office')->nullable();
            $table->string('post_code', 20)->nullable();
            $table->string('holding_no', 100)->nullable();

            $table->text('present_address')->nullable();
            $table->text('permanent_address')->nullable();

            // Certificate purpose and fee
            $table->text('purpose')->nullable();
            $table->text('remarks')->nullable();
            $table->decimal('certificate_fee', 10, 2)->default(0);

            // Registration user
            $table->foreignId('registered_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unmarried_certificates');
    }
};