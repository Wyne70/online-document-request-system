<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Mobile-number verification support for students.
     *
     * mobile_verified_at marks ownership confirmation (SMS OTP), and the
     * canonical 09XXXXXXXXX form is kept in contact_number (existing column).
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'mobile_verified_at')) {
                $table->timestamp('mobile_verified_at')->nullable()->after('contact_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'mobile_verified_at')) {
                $table->dropColumn('mobile_verified_at');
            }
        });
    }
};
