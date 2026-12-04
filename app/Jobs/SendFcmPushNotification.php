<?php

namespace App\Jobs;

use App\Models\PushNotificationLog;
use App\Services\FcmPushService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Queued wrapper so administrator actions never wait on the Firebase API.
 * QUEUE_CONNECTION=database is already configured (jobs table exists).
 * Run the worker with: php artisan queue:work
 */
class SendFcmPushNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public array $backoff = [30, 90];

    public function __construct(public int $logId)
    {
    }

    public function handle(): void
    {
        $log = PushNotificationLog::find($this->logId);

        if (!$log || $log->status !== 'queued') {
            return;
        }

        // Admin-broadcast events fan out to every administrator account;
        // student events stay on the log row's own user.
        if (str_starts_with($log->type, 'admin_')) {
            $log->loadMissing('user');
            $tokens = \App\Models\FcmDevice::whereIn('user_id',
                \App\Models\User::where('role', 'admin')->pluck('id')
            )->pluck('token')->all();

            FcmPushService::sendToTokens($log, $tokens);
            return;
        }

        FcmPushService::sendQueuedLog($log);
    }
}
