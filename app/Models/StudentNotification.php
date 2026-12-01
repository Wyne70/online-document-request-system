<?php

namespace App\Models;

use App\Notifications\PushBridge;
use App\Notifications\RequestApproved;
use App\Notifications\RequestRejected;
use App\Notifications\DocumentReady;
use App\Notifications\RequestSubmitted;
use Illuminate\Contracts\Auth\Authenticatable;

/**
 * Static factory for building database notifications that are
 * always addressed to the owning student's user account, and
 * that ALSO queue a Firebase web push to the student's devices.
 *
 * Push messages never contain confidential information (no grades,
 * financial details, remarks verbatim, or personal data).
 */
class StudentNotification
{
    /** Branding applied to every student push notification. */
    public const SENDER_NAME = 'MSU-TCTO Registrar';

    /**
     * Notify the student that a request was submitted successfully.
     */
    public static function requestSubmitted(DocumentRequest $request): void
    {
        self::send($request, RequestSubmitted::class, [
            'title' => 'Request Submitted',
            'message' => "Your request for {$request->documentType->name} ({$request->reference_no}) was received and is awaiting payment verification.",
        ]);

        PushBridge::push(
            $request,
            'request_submitted',
            'MSU-TCTO Registrar',
            'Your academic document request has been received and is awaiting payment verification. Please log in to check the details.'
        );
    }

    /**
     * Notify the student that the request was approved.
     */
    public static function requestApproved(DocumentRequest $request): void
    {
        self::send($request, RequestApproved::class, [
            'title' => 'Request Approved',
            'message' => "Your request {$request->reference_no} has been approved and is now being processed.",
        ]);

        PushBridge::push(
            $request,
            'request_approved',
            'MSU-TCTO Registrar',
            'Your academic document request has been approved and is now being processed. Please log in to check the details.'
        );
    }

    /**
     * Notify the student that the request was rejected.
     */
    public static function requestRejected(DocumentRequest $request): void
    {
        self::send($request, RequestRejected::class, [
            'title' => 'Request Rejected',
            'message' => "Your request {$request->reference_no} was rejected. Reason: " . ($request->admin_remarks ?: 'Not specified.'),
        ]);

        PushBridge::push(
            $request,
            'request_rejected',
            'MSU-TCTO Registrar',
            'Your academic document request requires attention. Please log in to review the details.'
        );
    }

    /**
     * Notify the student that the document is ready for on-site release.
     */
    public static function documentReady(DocumentRequest $request): void
    {
        self::send($request, DocumentReady::class, [
            'title' => 'Document Ready for Release',
            'message' => "Your document for request {$request->reference_no} is ready. Please claim it at the registrar's office.",
        ]);

        PushBridge::push(
            $request,
            'document_ready',
            'MSU-TCTO Registrar',
            'Your requested academic document is ready for release. Please check your account for further instructions.'
        );
    }

    /**
     * Notify the student of a payment verification result.
     */
    public static function paymentVerified(DocumentRequest $request, Payment $payment): void
    {
        self::send($request, RequestApproved::class, [
            'title' => 'Payment Verified',
            'message' => "Your payment of ₱" . number_format((float) $payment->amount, 2) . " for {$request->reference_no} has been verified.",
        ]);

        PushBridge::push(
            $request,
            'payment_verified',
            'MSU-TCTO Registrar',
            'Your payment has been successfully verified. Your document request is now being processed.'
        );
    }

    /**
     * Notify the student of a rejected payment.
     */
    public static function paymentRejected(DocumentRequest $request, Payment $payment): void
    {
        self::send($request, RequestRejected::class, [
            'title' => 'Payment Rejected',
            'message' => "Your payment receipt for {$request->reference_no} was rejected. Reason: " . ($payment->admin_remarks ?: 'Not specified.'),
        ]);

        PushBridge::push(
            $request,
            'payment_rejected',
            'MSU-TCTO Registrar',
            'Your payment could not be verified and requires attention. Please log in to review the details.'
        );
    }

    /**
     * Notify the student that their payment receipt was uploaded and is
     * awaiting verification. Fired by PaymentController@upload.
     */
    public static function receiptUploaded(DocumentRequest $request): void
    {
        self::send($request, RequestSubmitted::class, [
            'title' => 'Receipt Uploaded',
            'message' => "Your payment receipt for {$request->reference_no} was received and is awaiting verification by the registrar.",
        ]);

        PushBridge::push(
            $request,
            'receipt_uploaded',
            self::SENDER_NAME,
            'Your payment receipt was uploaded and is awaiting verification. Please log in to check the details.'
        );
    }

    /**
     * Notify the student that processing of their request has started.
     * Fired when the admin sets status to 'processing'.
     */
    public static function processingStarted(DocumentRequest $request): void
    {
        self::send($request, RequestApproved::class, [
            'title' => 'Processing Started',
            'message' => "Your request {$request->reference_no} is now being processed. We'll notify you once it is ready for release.",
        ]);

        PushBridge::push(
            $request,
            'processing_started',
            self::SENDER_NAME,
            'Your academic document request is now being processed. Please log in to check the details.'
        );
    }

    /**
     * Notify the student that the document has been released.
     */
    public static function documentReleased(DocumentRequest $request): void
    {
        self::send($request, DocumentReady::class, [
            'title' => 'Document Released',
            'message' => "Your document for request {$request->reference_no} has been released successfully.",
        ]);

        PushBridge::push(
            $request,
            'document_released',
            'MSU-TCTO Registrar',
            'Your academic document has been released successfully. Thank you for using the MSU-TCTO portal.'
        );
    }

    /**
     * Send a notification class with payload data to the request's owner.
     */
    private static function send(DocumentRequest $request, string $notification, array $data): void
    {
        $request->loadMissing('student.user', 'documentType');

        $user = $request->student?->user;

        if ($user instanceof Authenticatable) {
            $user->notify(new $notification($data));
        }
    }
}
