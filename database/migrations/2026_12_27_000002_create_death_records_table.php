<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('death_records')) {
            return;
        }

        Schema::create('death_records', function (Blueprint $table) {
            $table->id();
            $table->string('deceased_name', 100);
            $table->date('dod');
            $table->enum('gender', ['Male', 'Female', 'Other'])->default('Other');
            $table->unsignedTinyInteger('age')->default(0);
            $table->text('cause_of_death');
            $table->string('family_contact', 100);
            $table->string('next_of_kin', 100)->default('');
            $table->string('village', 100);
            $table->string('sector', 100);

            $table->foreignId('registered_by')
                ->constrained('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->timestamp('registration_date')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->index('dod', 'idx_death_dod');
        });
    }

    public function down(): void
    {
        // Preserve death records during rollback.
    }
};