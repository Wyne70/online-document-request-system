<?php

namespace App\Jobs;

use App\Models\DocumentRequest;
use App\Models\SmsLog;
use App\Models\User;
use App\Services\SmsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Sends an administrator SMS for a document-request event.
 * The log row was already created by AdminNotificationService::smsAdmins()
 * (unique per request+type+admin), so this job only performs the API call.
 */
class SendAdminSms implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public array $backoff = [30, 90];

    public function __construct(
        public int $documentRequestId,
        public string $type,
        public int $adminUserId,
    ) {
    }

    public function handle(): void
    {
        $request = DocumentRequest::find($this->documentRequestId);
        $admin = User::find($this->adminUserId);

        if (! $request || ! $admin) {
            return;
        }

        $log = SmsLog::where('document_request_id', $request->id)
            ->where('type', $this->type.'_'.$admin->id)
            ->first();

        if (! $log || $log->status !== SmsLog::STATUS_PENDING) {
            return; // Already sent or failed — never double-send.
        }

        $log->increment('attempts');

        try {
            if (! config('sms.enabled')) {
                throw new \RuntimeException('SMS sending is disabled (SMS_ENABLED=false).');
            }

            $apiKey = config('sms.semaphore.api_key');
            if (! $apiKey) {
                throw new \RuntimeException('Semaphore API key is not configured (SMS_API_KEY).');
            }

            $response = Http::asForm()
                ->timeout(15)
                ->retry(2, 500, throw: false)
                ->post(config('sms.semaphore.endpoint'), [
                    'apikey' => $apiKey,
                    'number' => $log->recipient,
                    'message' => $log->message,
                    'sendername' => config('sms.sender'),
                ]);

            if ($response->successful()) {
                $body = $response->json();
                $first = is_array($body) ? ($body[0] ?? $body) : null;

                if (! empty($first['message_id']) || ! empty($first['status']) || $response->status() === 200) {
                    $log->update([
                        'status' => SmsLog::STATUS_SENT,
                        'provider_response' => json_encode($body),
                        'sent_at' => now(),
                    ]);
                    return;
                }
            }

            throw new \RuntimeException('Semaphore error: HTTP '.$response->status().' — '.substr($response->body(), 0, 300));
        } catch (Throwable $e) {
            $log->update([
                'status' => SmsLog::STATUS_FAILED,
                'provider_response' => substr($e->getMessage(), 0, 1000),
            ]);

            Log::error('Admin SMS failed.', ['sms_log_id' => $log->id, 'error' => $e->getMessage()]);
        }
    }
}
