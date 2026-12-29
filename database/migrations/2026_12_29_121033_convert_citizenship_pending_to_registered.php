<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

return new class extends Migration
{
    public function up(): void
    {
        $records = DB::table('citizenship_certificates')
            ->orderBy('id')
            ->get(['id', 'created_at', 'certificate_no']);

        foreach ($records as $record) {
            $year = $record->created_at
                ? Carbon::parse($record->created_at)->format('Y')
                : now()->format('Y');

            $certificateNo = $record->certificate_no
                ?: 'CIT-' . $year . '-' . str_pad(
                    $record->id,
                    6,
                    '0',
                    STR_PAD_LEFT
                );

            DB::table('citizenship_certificates')
                ->where('id', $record->id)
                ->update([
                    'certificate_no' => $certificateNo,
                    'status' => 'registered',
                    'issuance_date' => $record->created_at
                        ? Carbon::parse($record->created_at)->toDateString()
                        : now()->toDateString(),
                ]);
        }
    }

    public function down(): void
    {
        // Existing registration data will not be deleted.
    }
};