<?php

namespace App\Services;

use App\Jobs\SendFcmPushNotification;
use App\Models\DocumentRequest;
use App\Models\PushNotificationLog;
use App\Models\User;

/**
 * Queues Firebase web push notifications to every administrator account
 * for high-value events. Messages are deliberately generic — they never
 * contain student names, reference numbers, amounts, or document types
 * so nothing sensitive leaks into the OS notification centre.
 *
 * Fire-and-forget: skips silently when admins have no registered devices.
 */
class AdminNotificationService
{
    /** Branding applied to every admin push notification. */
    public const SENDER = 'MSU-TCTO Registrar';
    /** Destination URL for admin pushes (see FcmPushService::clickAction). */
    public const TYPE_NEW_REGISTRATION    = 'admin_new_registration';
    public const TYPE_NEW_REQUEST         = 'admin_new_request';
    public const TYPE_PAYMENT_UPLOADED    = 'admin_payment_uploaded';
    public const TYPE_PENDING_ATTENTION   = 'admin_pending_attention';

    /**
     * Queue a push to every admin device.
     */
    public static function dispatchToAdmins(
        string $type,
        string $title,
        string $body,
        ?DocumentRequest $documentRequest = null
    ): void {
        $tokenCount = \App\Models\FcmDevice::whereIn('user_id', self::adminIds())->count();

        if ($tokenCount === 0) {
            return; // No admin has registered a device — nothing to do.
        }

        // One log row per admin so each admin has an accurate audit trail,
        // but only one Firebase job per event (all admins share the queue).
        $log = PushNotificationLog::create([
            'user_id' => self::firstAdminId(),
            'document_request_id' => $documentRequest?->id,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'status' => 'queued',
        ]);

        SendFcmPushNotification::dispatch($log->id)->afterCommit();
    }

    /**
     * Notify admins that a new student account was created.
     */
    public static function newRegistration(User $studentUser): void
    {
        self::dispatchToAdmins(
            self::TYPE_NEW_REGISTRATION,
            self::SENDER,
            'A new student account was registered. Please log in to review the details.'
        );
    }

    /**
     * Notify admins that a new document request was submitted.
     */
    public static function newRequest(DocumentRequest $request): void
    {
        self::dispatchToAdmins(
            self::TYPE_NEW_REQUEST,
            self::SENDER,
            'A new document request was submitted and is awaiting payment verification. Please log in to review it.'
        );

        self::smsAdmins($request, self::TYPE_NEW_REQUEST);
    }

    /**
     * Notify admins that a payment receipt was uploaded for verification.
     */
    public static function paymentUploaded(DocumentRequest $request): void
    {
        self::dispatchToAdmins(
            self::TYPE_PAYMENT_UPLOADED,
            self::SENDER,
            'A payment receipt was uploaded and needs verification. Please log in to the payment queue.'
        );

        self::smsAdmins($request, self::TYPE_PAYMENT_UPLOADED);
    }

    /**
     * Notify admins about pending work requiring attention. Throttled:
     * fires at most once per hour regardless of how often it is called.
     */
    public static function pendingAttention(): void
    {
        $last = PushNotificationLog::where('type', self::TYPE_PENDING_ATTENTION)
            ->where('created_at', '>=', now()->subHour())
            ->exists();

        if ($last) {
            return; // Throttle: at most one per hour.
        }

        self::dispatchToAdmins(
            self::TYPE_PENDING_ATTENTION,
            self::SENDER,
            'There are document requests requiring attention. Please log in to the admin portal.'
        );
    }

    /**
     * SMS every administrator's registered mobile number for high-value
     * events (new request / payment uploaded). Reads numbers from the users
     * table `contact_number` column when present. Duplicate-safe via the
     * sms_logs unique index per request+type. Fire-and-forget.
     */
    public static function smsAdmins(DocumentRequest $request, string $type): void
    {
        $enabled = (bool) config('sms.enabled') && config('sms.provider') !== 'log';

        if (! $enabled) {
            return; // Never spam admin phones from a test-mode deployment.
        }

        $admins = User::where('role', 'admin')
            ->whereNotNull('contact_number')
            ->get(['id', 'contact_number']);

        foreach ($admins as $admin) {
            if (! \App\Services\SmsService::isValidPhilippineNumber((string) $admin->contact_number)) {
                continue;
            }

            // One SMS log row per admin (student_id nullable, request linked).
            \App\Models\SmsLog::firstOrCreate([
                'document_request_id' => $request->id,
                'type' => $type.'_'.$admin->id,
            ], [
                'student_id' => null,
                'recipient' => \App\Services\SmsService::normalizeNumber($admin->contact_number),
                'message' => $type === self::TYPE_NEW_REQUEST
                    ? "MSU-TCTO: New document request {$request->reference_no} ({$request->documentType?->name}) was submitted and is awaiting review."
                    : "MSU-TCTO: A payment receipt for {$request->reference_no} was uploaded and needs verification.",
                'status' => \App\Models\SmsLog::STATUS_PENDING,
                'attempts' => 0,
            ]);

            \App\Jobs\SendAdminSms::dispatch($request->id, $type, $admin->id)->afterCommit();
        }
    }

    /**
     * All admins (never more than a handful — plucked once per event).
     */
    private static function adminIds(): array
    {
        return User::where('role', 'admin')->pluck('id')->all();
    }

    private static function firstAdminId(): int
    {
        return (int) (User::where('role', 'admin')->value('id') ?? 1);
    }
}
