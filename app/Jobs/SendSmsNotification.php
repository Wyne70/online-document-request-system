<?php

namespace App\Jobs;

use App\Models\DocumentRequest;
use App\Services\SmsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Queued wrapper so the administrator interface never waits on the SMS API.
 * Retry/backoff only applies to the job itself; per-message attempts are
 * tracked on the sms_logs record by SmsService.
 */
class SendSmsNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public array $backoff = [30, 90];

    public function __construct(
        public int $documentRequestId,
        public ?string $smsType = null,
    ) {
    }

    public function handle(): void
    {
        $request = DocumentRequest::find($this->documentRequestId);

        if (!$request) {
            return;
        }

        // No type given → legacy behaviour: the ready-for-release SMS.
        if ($this->smsType === null) {
            SmsService::sendDocumentReady($request);
            return;
        }

        SmsService::sendStatusUpdate($request, $this->smsType);
    }
}
