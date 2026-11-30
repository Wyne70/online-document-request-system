<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Delivery log for Firebase push notifications:
     * queued → accepted (Firebase API accepted the message) → failed.
     * API acceptance is NOT confirmed end-user delivery.
     */
    public function up(): void
    {
        if (Schema::hasTable('push_notification_logs')) {
            return;
        }

        Schema::create('push_notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->foreignId('document_request_id')
                ->nullable()
                ->constrained('document_requests')
                ->nullOnDelete();
            $table->string('type', 50); // request_approved, payment_verified, ...
            $table->string('title');
            $table->text('body');
            $table->string('status', 20)->default('queued'); // queued|accepted|failed
            $table->text('error_message')->nullable();
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index('status');
            $table->index('document_request_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('push_notification_logs');
    }
};
