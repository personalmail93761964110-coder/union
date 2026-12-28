<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('birth_records', function (Blueprint $table) {
            $table->string('verification_token', 64)
                ->nullable()
                ->after('birth_reg_no');
        });

        // Existing birth records-এর জন্য আলাদা Token তৈরি
        DB::table('birth_records')
            ->select('id')
            ->whereNull('verification_token')
            ->orderBy('id')
            ->chunkById(100, function ($records) {
                foreach ($records as $record) {
                    DB::table('birth_records')
                        ->where('id', $record->id)
                        ->update([
                            'verification_token' => Str::random(64),
                        ]);
                }
            });

        Schema::table('birth_records', function (Blueprint $table) {
            $table->unique('verification_token');
        });
    }

    public function down(): void
    {
        Schema::table('birth_records', function (Blueprint $table) {
            $table->dropUnique(['verification_token']);
            $table->dropColumn('verification_token');
        });
    }
};