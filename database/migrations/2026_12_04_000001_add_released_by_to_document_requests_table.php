<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Non-destructive addition for the document claiming workflow:
 * - released_by: which administrator released the document (audit trail).
 * - Backfills missing reference numbers for legacy requests that were
 *   created before the reference_no column existed.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('document_requests', 'released_by')) {
            Schema::table('document_requests', function (Blueprint $table) {
                $table->foreignId('released_by')
                    ->nullable()
                    ->after('released_at')
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }

        // Backfill legacy rows with no reference number. Unique index on
        // reference_no guarantees no duplicates; the sequence starts from the
        // highest existing number so existing values are preserved.
        $missing = DB::table('document_requests')
            ->whereNull('reference_no')
            ->orderBy('id')
            ->get(['id']);

        foreach ($missing as $row) {
            DB::transaction(function () use ($row) {
                // Retry: another worker may backfill concurrently.
                for ($i = 0; $i < 5; $i++) {
                    $seq = (int) DB::table('document_requests')
                        ->where('reference_no', 'like', 'MSUTCTO-'.now()->format('Y').'-%')
                        ->selectRaw('MAX(CAST(SUBSTRING(reference_no, -6) AS UNSIGNED)) as max_seq')
                        ->value('max_seq');

                    $reference = sprintf('MSUTCTO-%s-%06d', now()->format('Y'), $seq + 1);

                    try {
                        DB::table('document_requests')
                            ->where('id', $row->id)
                            ->whereNull('reference_no')
                            ->update(['reference_no' => $reference]);

                        return;
                    } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
                        continue;
                    }
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('document_requests', 'released_by')) {
            Schema::table('document_requests', function (Blueprint $table) {
                $table->dropConstrainedForeignId('released_by');
            });
        }
    }
};
