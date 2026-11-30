<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds a unique human-readable reference number to each document
 * request so students and administrators can track requests easily.
 * Non-destructive: only adds a nullable column.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('document_requests', function (Blueprint $table) {
            $table->string('reference_no', 30)->nullable()->unique()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('document_requests', function (Blueprint $table) {
            $table->dropColumn('reference_no');
        });
    }
};
