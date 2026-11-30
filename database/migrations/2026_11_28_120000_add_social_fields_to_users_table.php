<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Social login: users created/linked through OAuth have a NULL
            // password and are identified by provider + provider id.
            $table->string('provider', 20)->nullable()->after('password');
            $table->string('provider_id')->nullable()->after('provider');
            $table->index(['provider', 'provider_id']);
            // OAuth users may not have a password — allow it.
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['provider', 'provider_id']);
            $table->dropColumn(['provider', 'provider_id']);
        });
    }
};
