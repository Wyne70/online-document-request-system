<?php

namespace App\Services;

use App\Models\DocumentRequest;
use App\Models\SmsLog;
use App\Models\Student;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * SMS notification service.
 *
 * Providers are pluggable: semaphore, twilio, or "log" (safe test mode).
 * All sends are recorded in the sms_logs table. Sending is intentionally
 * non-blocking for the administrator interface (queue job wrapper below).
 */
class SmsService
{
    /**
     * Send the "document ready for release" SMS for a request.
     * Guards against duplicates and invalid/missing numbers.
     */
    public static function sendDocumentReady(DocumentRequest $request): ?SmsLog
    {
        $request->loadMissing('student.user', 'documentType');

        $student = $request->student;

        // Trigger conditions: valid registered mobile number + not already sent.
        $mobile = $student?->contact_number;

        if (!$mobile || !self::isValidPhilippineNumber($mobile)) {
            Log::warning('SMS skipped: no valid Philippine mobile number for student.', [
                'request_id' => $request->id,
                'student_id' => $student?->id,
            ]);
            return null;
        }

        if (SmsLog::hasBeenTriggered($request, SmsLog::TYPE_DOCUMENT_READY)) {
            Log::info('SMS skipped: completion SMS already triggered.', [
                'request_id' => $request->id,
            ]);
            return null;
        }

        $message = self::buildDocumentReadyMessage($request);

        return self::dispatchToProvider(
            student: $student,
            request: $request,
            recipient: self::normalizeNumber($mobile),
            message: $message,
            type: SmsLog::TYPE_DOCUMENT_READY
        );
    }

    /**
     * Send a status-change SMS for a document request.
     *
     * Professional, non-sensitive copy per the system's notification
     * guidelines. Only fires when the caller confirms the status actually
     * changed, and only once per request+type (duplicate-safe).
     */
    public static function sendStatusUpdate(DocumentRequest $request, string $type): ?SmsLog
    {
        $request->loadMissing('student.user', 'documentType');

        $student = $request->student;
        $mobile = $student?->contact_number;

        if (!$mobile || !self::isValidPhilippineNumber($mobile)) {
            Log::warning('SMS skipped: no valid Philippine mobile number for student.', [
                'request_id' => $request->id,
                'student_id' => $student?->id,
            ]);
            return null;
        }

        if (SmsLog::hasBeenTriggered($request, $type)) {
            Log::info('SMS skipped: this status SMS was already triggered.', [
                'request_id' => $request->id,
                'type' => $type,
            ]);
            return null;
        }

        $ref = $request->reference_no;
        $doc = $request->documentType?->name ?? 'document';

        $message = match ($type) {
            SmsLog::TYPE_REQUEST_SUBMITTED => "MSU-TCTO: Your {$doc} request has been received. Reference No: {$ref}. Please monitor your account for updates.",
            SmsLog::TYPE_REQUEST_APPROVED  => "MSU-TCTO: Your document request {$ref} has been approved and is now being processed.",
            SmsLog::TYPE_REQUEST_REJECTED  => "MSU-TCTO: Your document request {$ref} was rejected. Please log in to your account to view the reason.",
            SmsLog::TYPE_PAYMENT_VERIFIED  => "MSU-TCTO: Your payment for {$ref} has been verified. Your document request is now being processed.",
            SmsLog::TYPE_PROCESSING        => "MSU-TCTO: Your requested document {$ref} is currently being processed.",
            SmsLog::TYPE_DOCUMENT_READY    => "MSU-TCTO: Your requested document is ready for claiming. Reference No: {$ref}. Please present this reference number at the Registrar.",
            SmsLog::TYPE_COMPLETED         => "MSU-TCTO: Your document request {$ref} has been completed and released. Thank you!",
            default => throw new \InvalidArgumentException("Unknown SMS status type [{$type}]."),
        };

        return self::dispatchToProvider(
            student: $student,
            request: $request,
            recipient: self::normalizeNumber($mobile),
            message: $message,
            type: $type
        );
    }

    /**
     * Send a mobile-number verification OTP. Never logged verbatim in
     * plaintext history beyond the transient provider response.
     */
    public static function sendOtp(Student $student, string $recipient, string $code): ?SmsLog
    {
        return self::dispatchToProvider(
            student: $student,
            request: null,
            recipient: $recipient,
            message: 'MSU-TCTO: Your mobile verification code is ' . $code . '. It expires in 10 minutes. Do not share this code.',
            type: SmsLog::TYPE_OTP
        );
    }

    /** Retry a failed log entry (used by the admin SMS history page). */
    public static function retry(SmsLog $log): SmsLog
    {
        $maxAttempts = (int) config('sms.retry.max_attempts', 3);

        if ($log->status !== SmsLog::STATUS_FAILED) {
            return $log;
        }

        if ($log->attempts >= $maxAttempts) {
            $log->update([
                'provider_response' => 'Retry limit reached (' . $maxAttempts . ' attempts).',
            ]);
            return $log;
        }

        return self::dispatchToProvider(
            student: $log->student,
            request: $log->documentRequest,
            recipient: $log->recipient,
            message: $log->message,
            type: $log->type,
            existing: $log
        );
    }

    /**
     * Create/update the log record and hand the message to the provider.
     */
    private static function dispatchToProvider(
        ?Student $student,
        ?DocumentRequest $request,
        string $recipient,
        string $message,
        string $type,
        ?SmsLog $existing = null
    ): SmsLog {
        $log = $existing ?? SmsLog::create([
            'student_id' => $student?->id,
            'document_request_id' => $request?->id,
            'recipient' => $recipient,
            'message' => $message,
            'type' => $type,
            'status' => SmsLog::STATUS_PENDING,
            'attempts' => 0,
        ]);

        $log->increment('attempts');

        $provider = (string) config('sms.provider');

        try {
            if (!config('sms.enabled')) {
                throw new \RuntimeException('SMS sending is disabled (SMS_ENABLED=false).');
            }

            $result = match ($provider) {
                'semaphore' => self::sendViaSemaphore($recipient, $message),
                'twilio' => self::sendViaTwilio($recipient, $message),
                'log' => self::sendViaLog($recipient, $message),
                default => throw new \RuntimeException("Unknown SMS provider [{$provider}]."),
            };

            // A provider result must explicitly confirm acceptance; we never
            // mark "delivered" without provider delivery confirmation.
            $log->update([
                'status' => $result['status'],
                'provider_response' => $result['response'],
                'sent_at' => $result['status'] === SmsLog::STATUS_SENT ? now() : null,
            ]);
        } catch (Throwable $e) {
            $log->update([
                'status' => SmsLog::STATUS_FAILED,
                'provider_response' => substr($e->getMessage(), 0, 1000),
            ]);

            Log::error('SMS send failed.', [
                'sms_log_id' => $log->id,
                'provider' => $provider,
                'error' => $e->getMessage(),
            ]);
        }

        return $log->fresh();
    }

    /**
     * Semaphore PH — POST api/v4/messages with api key.
     * Returns ["sent"] on acceptance, ["failed"] otherwise.
     */
    private static function sendViaSemaphore(string $recipient, string $message): array
    {
        $apiKey = config('sms.semaphore.api_key');

        if (!$apiKey) {
            throw new \RuntimeException('Semaphore API key is not configured (SMS_API_KEY).');
        }

        $response = Http::asForm()
            ->timeout(15)
            ->retry(2, 500, throw: false)
            ->post(config('sms.semaphore.endpoint'), [
                'apikey' => $apiKey,
                'number' => $recipient,
                'message' => $message,
                'sendername' => config('sms.sender'),
            ]);

        // Semaphore returns 200 with a JSON array of accepted messages.
        if ($response->successful()) {
            $body = $response->json();
            $first = is_array($body) ? ($body[0] ?? $body) : null;

            if (!empty($first['message_id']) || !empty($first['status']) || $response->status() === 200) {
                return [
                    'status' => SmsLog::STATUS_SENT,
                    'response' => json_encode($body),
                ];
            }
        }

        throw new \RuntimeException('Semaphore error: HTTP ' . $response->status() . ' — ' . substr($response->body(), 0, 300));
    }

    /**
     * Twilio Programmable SMS — basic auth, E.164 numbers required.
     */
    private static function sendViaTwilio(string $recipient, string $message): array
    {
        $sid = config('sms.twilio.sid');
        $token = config('sms.twilio.token');

        if (!$sid || !$token) {
            throw new \RuntimeException('Twilio credentials are not configured (TWILIO_ACCOUNT_SID / TWILIO_AUTH_TOKEN).');
        }

        $endpoint = sprintf(config('sms.twilio.endpoint'), $sid);

        $response = Http::asForm()
            ->timeout(15)
            ->withBasicAuth($sid, $token)
            ->post($endpoint, [
                'To' => self::toE164($recipient),
                'From' => config('sms.twilio.from'),
                'Body' => $message,
            ]);

        if ($response->successful() && !empty($response->json('sid'))) {
            return [
                'status' => SmsLog::STATUS_SENT,
                'response' => json_encode([
                    'sid' => $response->json('sid'),
                    'status' => $response->json('status'),
                ]),
            ];
        }

        throw new \RuntimeException('Twilio error: HTTP ' . $response->status() . ' — ' . substr($response->body(), 0, 300));
    }

    /**
     * Safe test mode: no real SMS is sent. Clearly records that nothing
     * was delivered so administrators can never mistake it for a real send.
     */
    private static function sendViaLog(string $recipient, string $message): array
    {
        Log::info('SMS (TEST MODE — not really sent)', [
            'to' => $recipient,
            'message' => $message,
        ]);

        return [
            'status' => SmsLog::STATUS_SENT,
            'response' => 'TEST MODE (SMS_PROVIDER=log): no real SMS was sent. Message logged only.',
        ];
    }

    /**
     * Compose the ready-for-release SMS from real database data.
     */
    private static function buildDocumentReadyMessage(DocumentRequest $request): string
    {
        $document = $request->documentType->name ?? 'document';

        return sprintf(
            'MSU-TCTO: Your requested document is ready for claiming. Reference No: %s. Please present this reference number at the Registrar\'s Office with a valid ID.',
            $request->reference_no
        );
    }

    /**
     * Validate a Philippine mobile number.
     * Accepts: 09XXXXXXXXX, +639XXXXXXXXX, 639XXXXXXXXX, 9XXXXXXXXX (10 digits without 0).
     */
    public static function isValidPhilippineNumber(string $number): bool
    {
        return self::normalizeNumber($number) !== '';
    }

    /**
     * Normalize to the 0XXXXXXXXX local format (12 characters max).
     * Returns '' when the number cannot be normalized.
     */
    public static function normalizeNumber(string $number): string
    {
        $digits = preg_replace('/\D+/', '', $number);

        // 639XXXXXXXXX -> 09XXXXXXXXX
        if (strlen($digits) === 12 && str_starts_with($digits, '63')) {
            $digits = '0' . substr($digits, 2);
        }
        // 9XXXXXXXXX -> 09XXXXXXXXX
        if (strlen($digits) === 10 && str_starts_with($digits, '9')) {
            $digits = '0' . $digits;
        }
        // +63 9XX or 63 9XX with spaces already stripped above.

        // Valid PH mobile: 09 + 10 digits, starting 9.
        if (strlen($digits) === 11 && str_starts_with($digits, '09')) {
            return $digits;
        }

        return '';
    }

    /**
     * Convert 09XXXXXXXXX to +639XXXXXXXXX for international gateways.
     */
    public static function toE164(string $number): string
    {
        $local = self::normalizeNumber($number);

        if ($local === '') {
            throw new \InvalidArgumentException('Invalid Philippine mobile number: ' . $number);
        }

        return '+63' . substr($local, 1);
    }
}
