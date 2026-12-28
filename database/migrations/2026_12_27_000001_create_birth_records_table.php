<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('birth_records')) {
            return;
        }

        Schema::create('birth_records', function (Blueprint $table) {
            $table->id();
            $table->string('child_name', 100);
            $table->string('name_bengali', 100)->nullable();
            $table->date('dob');
            $table->enum('gender', ['Male', 'Female']);
            $table->string('mother_name', 100);
            $table->string('mother_name_bengali', 100)->nullable();
            $table->string('mother_nationality', 100)->default('Bangladeshi');
            $table->string('father_name', 100);
            $table->string('father_name_bengali', 100)->nullable();
            $table->string('father_nationality', 100)->default('Bangladeshi');
            $table->string('village', 100);
            $table->string('village_bengali', 100)->nullable();
            $table->string('sector', 100);
            $table->string('ward', 50)->nullable();
            $table->string('address')->nullable();
            $table->string('address_bengali')->nullable();
            $table->string('division_code', 2)->nullable();
            $table->string('district_code', 2)->nullable();
            $table->string('upazila_code', 3)->nullable();
            $table->string('union_code', 4)->nullable();
            $table->string('hospital_name', 150)->nullable();
            $table->string('attendant_name', 150)->nullable();
            $table->string('registration_office', 150);
            $table->string('birth_reg_no', 17)->nullable()->unique();
            $table->unsignedSmallInteger('serial_no')->nullable();
            $table->date('issuance_date')->nullable();

            $table->foreignId('registered_by')
                ->constrained('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->timestamp('registration_date')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->index(
                ['division_code', 'district_code', 'upazila_code',
                 'union_code', 'dob', 'serial_no'],
                'idx_birth_location_year_serial'
            );

            $table->index('dob', 'idx_birth_dob');
        });
    }

    public function down(): void
    {
        // Preserve birth records during rollback.
    }
};