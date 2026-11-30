<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('document_request_id')
                ->constrained('document_requests')
                ->restrictOnDelete();

            $table->decimal('amount', 10, 2);

            $table->string('payment_method', 50);

            // Private storage path of uploaded receipt
            $table->string('receipt_path');

            // Payment verification status
            $table->string('status', 30)->default('pending');

            // Administrator remarks
            $table->text('admin_remarks')->nullable();

            // Administrator who verified the payment
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('verified_at')->nullable();

            $table->timestamps();

            $table->index(['document_request_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};