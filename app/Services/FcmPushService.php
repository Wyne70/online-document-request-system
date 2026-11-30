<?php

namespace App\Services;

use App\Jobs\SendFcmPushNotification;
use App\Models\DocumentRequest;
use App\Models\FcmDevice;
use App\Models\PushNotificationLog;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Throwable;

/**
 * Firebase Cloud Messaging web push service.
 *
 * Public API:
 *   FcmPushService::dispatchToUser($user, $type, $title, $body, $documentRequest)
 *     → logs a "queued" record and queues SendFcmPushNotification (DB queue),
 *       so administrator actions are never delayed by Firebase API calls.
 *
 *   FcmPushService::sendNow(...)  — called by the queued job only.
 */
class FcmPushService
{
    /** Branding applied to every push notification. */
    public const SENDER_NAME = 'MSU-TCTO Registrar';

    /**
     * Queue a push notification to every registered device of the user.
     * Must be called AFTER the database transaction has committed.
     */
    public static function dispatchToUser(
        User $user,
        string $type,
        string $title,
        string $body,
        ?DocumentRequest $documentRequest = null
    ): ?PushNotificationLog {
        $tokenCount = FcmDevice::where('user_id', $user->id)->count();

        if ($tokenCount === 0) {
            return null; // Student has no registered devices — nothing to do.
        }

        return PushNotificationLog::create([
            'user_id' => $user->id,
            'document_request_id' => $documentRequest?->id,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'status' => 'queued',
        ])->refresh();
    }

    /**
     * Immediately attempt delivery of a queued log entry. Runs inside the
     * queue worker (SendFcmPushNotification), never in a web request.
     */
    public static function sendQueuedLog(PushNotificationLog $log): void
    {
        $log->loadMissing('user');

        $tokens = FcmDevice::where('user_id', $log->user_id)->pluck('token')->all();

        if ($tokens === []) {
            $log->update([
                'status' => 'failed',
                'error_message' => 'No registered devices for user.',
                'attempts' => $log->attempts + 1,
            ]);
            return;
        }

        try {
            // Use the shared Laravel Firebase client (configured in config/firebase.php).
            $messaging = app('firebase.messaging');

            $message = CloudMessage::new()
                ->withNotification(Notification::create($log->title, $log->body))
                ->withData([
                    'type' => $log->type,
                    'sender' => self::SENDER_NAME,
                    'document_request_id' => (string) ($log->document_request_id ?? ''),
                ]);

            $report = $messaging->sendMulticast($message, $tokens);

            // Remove tokens Firebase reports as unknown/expired/invalid.
            $invalidTokens = array_merge(
                $report->unknownTokens(),
                $report->invalidTokens(),
            );

            if ($invalidTokens !== []) {
                $hashes = array_map(
                    fn (string $t) => FcmDevice::hashToken($t),
                    $invalidTokens
                );
                FcmDevice::whereIn('token_hash', $hashes)->delete();
                Log::info('FCM removed invalid device tokens', ['count' => count($invalidTokens)]);
            }

            $error = collect($report->failures()->getItems())
                ->map(fn ($f) => ($f->error()?->getMessage() ?? 'unknown error'))
                ->implode('; ');

            $log->update([
                'status' => $error === '' ? 'accepted' : ($report->successes()->count() > 0 ? 'accepted' : 'failed'),
                'error_message' => $error !== '' ? $error : null,
                'attempts' => $log->attempts + 1,
                'sent_at' => $report->successes()->count() > 0 ? now() : null,
            ]);
        } catch (Throwable $e) {
            Log::error('FCM push failed: ' . $e->getMessage(), ['log_id' => $log->id]);

            $log->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'attempts' => $log->attempts + 1,
            ]);
        }
    }

    /**
     * Retry one failed log entry (re-queues it).
     */
    public static function retry(PushNotificationLog $log): void
    {
        if ($log->status !== 'failed') {
            return;
        }

        $log->update(['status' => 'queued']);
        SendFcmPushNotification::dispatch($log->id);
    }
}
