<?php

namespace App\Services;

use App\Models\DocumentRequest;
use App\Models\StudentNotification;
use Illuminate\Support\Facades\DB;

class DocumentRequestService
{
    /**
     * Create a document request, its pending payment placeholder
     * record, and notify the student — all inside a transaction.
     */
    public static function create(
        \App\Models\Student $student,
        \App\Models\DocumentType $documentType,
        string $purpose,
        int $quantity
    ): DocumentRequest {
        return DB::transaction(function () use ($student, $documentType, $purpose, $quantity) {
            $request = DocumentRequest::create([
                'reference_no' => self::nextReferenceNumber(),
                'student_id' => $student->id,
                'document_type_id' => $documentType->id,
                'purpose' => $purpose,
                'quantity' => $quantity,
                'status' => 'pending',
            ]);

            $request->payments()->create([
                'amount' => $documentType->processing_fee * $quantity,
                'payment_method' => 'online',
                'receipt_path' => '',
                'status' => 'awaiting_receipt',
            ]);

            StudentNotification::requestSubmitted($request);

            // Fire-and-forget: administrators are told about the new request
            // (no student details in the push payload).
            \App\Services\AdminNotificationService::newRequest($request);

            return $request;
        });
    }

    /**
     * Approve a request and notify the student.
     */
    public static function approve(DocumentRequest $request, ?string $remarks = null): void
    {
        $old = $request->only(['status', 'admin_remarks']);

        $request->update([
            'status' => 'approved',
            'admin_remarks' => $remarks ?: $request->admin_remarks,
            'processed_at' => now(),
        ]);

        AuditLogService::record($request, 'request_approved', "Approved request {$request->reference_no}", $old, $request->only(['status', 'admin_remarks']));
        StudentNotification::requestApproved($request->fresh());

        // SMS (queued; only fires on real status change, duplicate-safe).
        \App\Jobs\SendSmsNotification::dispatch($request->id, \App\Models\SmsLog::TYPE_REQUEST_APPROVED);
    }

    /**
     * Reject a request with a reason and notify the student.
     */
    public static function reject(DocumentRequest $request, string $remarks): void
    {
        $old = $request->only(['status', 'admin_remarks']);

        $request->update([
            'status' => 'rejected',
            'admin_remarks' => $remarks,
        ]);

        AuditLogService::record($request, 'request_rejected', "Rejected request {$request->reference_no}", $old, $request->only(['status', 'admin_remarks']));
        StudentNotification::requestRejected($request->fresh());

        \App\Jobs\SendSmsNotification::dispatch($request->id, \App\Models\SmsLog::TYPE_REQUEST_REJECTED);
    }

    /**
     * Update the processing status of an approved request.
     */
    public static function updateStatus(DocumentRequest $request, string $status): void
    {
        $old = $request->only(['status']);

        $attributes = ['status' => $status];

        if ($status === 'completed' || $status === 'ready_for_release') {
            $attributes['processed_at'] = $request->processed_at ?? now();
        }

        if ($status === 'released') {
            $attributes['released_at'] = now();
            $attributes['status'] = 'completed';
        }

        // Only trigger the completion SMS when the status actually CHANGES to
        // ready_for_release — re-saving the same status never re-sends.
        $statusChanged = $old['status'] !== $attributes['status'];

        $request->update($attributes);

        if ($statusChanged) {
            // One queued SMS per actual status change (duplicate-safe by type).
            $smsType = match ($status) {
                'ready_for_release' => \App\Models\SmsLog::TYPE_DOCUMENT_READY,
                'released'          => \App\Models\SmsLog::TYPE_COMPLETED,
                'processing'        => \App\Models\SmsLog::TYPE_PROCESSING,
                'completed'         => \App\Models\SmsLog::TYPE_COMPLETED,
                default             => null,
            };

            if ($smsType !== null) {
                \App\Jobs\SendSmsNotification::dispatch($request->id, $smsType);
            }
        }

        if ($statusChanged && $status === 'processing') {
            StudentNotification::processingStarted($request->fresh());
        }

        if ($statusChanged && $status === 'ready_for_release') {
            StudentNotification::documentReady($request->fresh());
        }

        if ($statusChanged && $attributes['status'] === 'completed' && $status === 'released') {
            StudentNotification::documentReleased($request->fresh());
        }

        AuditLogService::record($request, 'request_status_updated', "Updated status of {$request->reference_no} to {$request->status}", $old, $request->only(['status']));
    }

    /**
     * Generate the next unique reference number (e.g. REQ-2026-000123).
     */
    public static function nextReferenceNumber(): string
    {
        $year = now()->format('Y');

        $count = DocumentRequest::whereYear('created_at', $year)->count() + 1;

        // Ensure uniqueness even if a gap exists in the sequence.
        do {
            $reference = sprintf('REQ-%s-%06d', $year, $count++);
        } while (DocumentRequest::where('reference_no', $reference)->exists());

        return $reference;
    }
}
