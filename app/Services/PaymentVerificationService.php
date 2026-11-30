<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\StudentNotification;
use Illuminate\Support\Facades\DB;

class PaymentVerificationService
{
    /**
     * Verify a payment and notify the student.
     */
    public static function verify(Payment $payment, ?string $remarks = null): void
    {
        DB::transaction(function () use ($payment, $remarks) {
            $payment->update([
                'status' => 'verified',
                'admin_remarks' => $remarks ?: $payment->admin_remarks,
                'verified_by' => auth()->id(),
                'verified_at' => now(),
            ]);

            AuditLogService::record($payment, 'payment_verified', "Verified payment #{$payment->id} (₱" . number_format((float) $payment->amount, 2) . ')');

            StudentNotification::paymentVerified($payment->documentRequest, $payment);

            \App\Jobs\SendSmsNotification::dispatch($payment->document_request_id, \App\Models\SmsLog::TYPE_PAYMENT_VERIFIED)->afterCommit();
        });
    }

    /**
     * Reject a payment with a reason and notify the student.
     */
    public static function reject(Payment $payment, string $remarks): void
    {
        DB::transaction(function () use ($payment, $remarks) {
            $payment->update([
                'status' => 'rejected',
                'admin_remarks' => $remarks,
                'verified_by' => auth()->id(),
                'verified_at' => now(),
            ]);

            AuditLogService::record($payment, 'payment_rejected', "Rejected payment #{$payment->id}", null, ['remarks' => $remarks]);

            StudentNotification::paymentRejected($payment->documentRequest, $payment);

            \App\Jobs\SendSmsNotification::dispatch($payment->document_request_id, \App\Models\SmsLog::TYPE_REQUEST_REJECTED)->afterCommit();
        });
    }
}
