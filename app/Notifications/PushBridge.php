<?php

namespace App\Notifications;

use App\Jobs\SendFcmPushNotification;
use App\Models\PushNotificationLog;
use Illuminate\Support\Facades\DB;

/**
 * Bridges existing database notifications to Firebase web push.
 *
 * The push log is created immediately (still inside the transaction) so it
 * shares the atomicity of the caller, but the actual Firebase API call only
 * happens in the queue worker AFTER the transaction has committed.
 */
class PushBridge
{
    /**
     * Queue a push for the student who owns the request.
     * Fire only once per transaction commit — respects DB::afterCommit
     * by dispatching the job with afterCommit semantics.
     */
    public static function push(
        \App\Models\DocumentRequest $request,
        string $type,
        string $title,
        string $body
    ): void {
        $request->loadMissing('student.user');

        $user = $request->student?->user;

        if (!$user) {
            return;
        }

        $log = \App\Services\FcmPushService::dispatchToUser($user, $type, $title, $body, $request);

        if ($log) {
            SendFcmPushNotification::dispatch($log->id)
                ->afterCommit();
        }
    }

    /**
     * Map an existing database notification to a push (used where a log row
     * should be reused so both channels share one history entry).
     */
    public static function pushFromLog(PushNotificationLog $log): void
    {
        SendFcmPushNotification::dispatch($log->id)->afterCommit();
    }
}
