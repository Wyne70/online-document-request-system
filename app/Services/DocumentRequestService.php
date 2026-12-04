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
        // The whole create() is retried on a duplicate reference number: two
        // simultaneous submissions can compute the same candidate number, and
        // the unique index on reference_no is the final arbiter. The losing
        // transaction is rolled back completely and retried with a new number,
        // so no request is ever persisted with a duplicate reference.
        return retry(5, function () use ($student, $documentType, $purpose, $quantity) {
            return DB::transaction(function () use ($student, $documentType, $purpose, $quantity) {
                try {
                    $request = DocumentRequest::create([
                        'reference_no' => self::nextReferenceNumber(),
                        'student_id' => $student->id,
                        'document_type_id' => $documentType->id,
                        'purpose' => $purpose,
                        'quantity' => $quantity,
                        'status' => 'pending',
                    ]);
                } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
                    // Force the enclosing retry() to recompute a new number.
                    throw new \RuntimeException('Reference number collision, retrying.', 0, $e);
                }

                $request->payments()->create([
                    'amount' => $documentType->processing_fee * $quantity,
                    'payment_method' => 'online',
                    'receipt_path' => '',
                    'status' => 'awaiting_receipt',
                ]);

                StudentNotification::requestSubmitted($request);

                // SMS to the student (queued, after commit, duplicate-safe).
                \App\Jobs\SendSmsNotification::dispatch($request->id, \App\Models\SmsLog::TYPE_REQUEST_SUBMITTED)->afterCommit();

                // Fire-and-forget: administrators are told about the new request
                // (no student details in the push payload).
                \App\Services\AdminNotificationService::newRequest($request);

                return $request;
            });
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
        \App\Jobs\SendSmsNotification::dispatch($request->id, \App\Models\SmsLog::TYPE_REQUEST_APPROVED)->afterCommit();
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

        \App\Jobs\SendSmsNotification::dispatch($request->id, \App\Models\SmsLog::TYPE_REQUEST_REJECTED)->afterCommit();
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
            // Duplicate-release guard: the document must be claimable and must
            // not already have been released. A completed+released request is
            // final; re-submission of 'released' is a no-op.
            if ($request->status !== 'ready_for_release' && ! in_array($request->status, ['approved', 'processing'], true)) {
                if ($request->status === 'completed' && $request->released_at) {
                    return; // Already released — never release twice.
                }
                if ($request->status === 'completed' && ! $request->released_at) {
                    $status = 'released'; // Completed but not yet recorded as released.
                } else {
                    return; // Pending/rejected requests can never be released.
                }
            }

            $attributes['released_at'] = now();
            $attributes['released_by'] = auth()->id();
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
                \App\Jobs\SendSmsNotification::dispatch($request->id, $smsType)->afterCommit();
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

        if ($status === 'released' && $statusChanged) {
            AuditLogService::record(
                $request,
                'document_released',
                "Released document for {$request->reference_no} ({$request->documentType?->name})",
                $old,
                ['status' => 'completed', 'released_at' => $attributes['released_at']->toDateTimeString(), 'released_by' => $attributes['released_by']]
            );
        } else {
            AuditLogService::record($request, 'request_status_updated', "Updated status of {$request->reference_no} to {$request->status}", $old, $request->only(['status']));
        }
    }

    /**
     * Generate the next unique reference number (e.g. MSUTCTO-2026-000123).
     *
     * Concurrency-safe: the returned number is not guaranteed unique on its
     * own (two simultaneous callers can compute the same value), so callers
     * must use reserveUniqueReferenceNumber() which retries on a real
     * duplicate-key violation from the database unique index.
     */
    public static function nextReferenceNumber(): string
    {
        $year = now()->format('Y');

        // Start from the highest existing sequence for this year to survive
        // manual deletions/backfills, then walk forward until unused.
        $seq = self::highestSequence($year) + 1;

        do {
            $reference = sprintf('MSUTCTO-%s-%06d', $year, $seq++);
        } while (DocumentRequest::where('reference_no', $reference)->exists());

        return $reference;
    }

    /** Highest numeric suffix used by any reference number for a year. */
    private static function highestSequence(string $year): int
    {
        $rows = DocumentRequest::where('reference_no', 'like', "MSUTCTO-{$year}-%")
            ->pluck('reference_no');

        $max = 0;
        foreach ($rows as $ref) {
            if (preg_match('/^(\\d+)$/', substr($ref, strlen("MSUTCTO-{$year}-")), $m)) {
                $max = max($max, (int) $m[1]);
            }
        }

        return $max;
    }


}
