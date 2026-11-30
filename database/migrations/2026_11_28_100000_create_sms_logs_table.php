<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sms_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')
                ->nullable()
                ->constrained('students')
                ->nullOnDelete();
            $table->foreignId('document_request_id')
                ->nullable()
                ->constrained('document_requests')
                ->nullOnDelete();
            $table->string('recipient', 30);
            $table->text('message');
            $table->string('type', 40)->default('document_ready');
            $table->string('status', 20)->default('pending'); // pending|sent|failed|delivered
            $table->text('provider_response')->nullable();
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            // Prevent duplicate completion SMS for the same request + type
            $table->unique(['document_request_id', 'type'], 'sms_logs_request_type_unique');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sms_logs');
    }
};
