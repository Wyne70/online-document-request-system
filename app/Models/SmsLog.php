<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SmsLog extends Model
{
    public const STATUS_PENDING   = 'pending';
    public const STATUS_SENT      = 'sent';
    public const STATUS_FAILED    = 'failed';
    public const STATUS_DELIVERED = 'delivered';

    public const TYPE_DOCUMENT_READY = 'document_ready';

    /** Status-change SMS types (one non-failed log per request+type). */
    public const TYPE_REQUEST_APPROVED = 'request_approved';
    public const TYPE_REQUEST_REJECTED = 'request_rejected';
    public const TYPE_PAYMENT_VERIFIED = 'payment_verified';
    public const TYPE_PROCESSING       = 'processing';
    public const TYPE_COMPLETED        = 'completed';
    public const TYPE_OTP              = 'mobile_verification';
    public const TYPE_REQUEST_SUBMITTED = 'request_submitted';
    public const TYPE_ADMIN_NEW_REQUEST = 'admin_new_request';
    public const TYPE_ADMIN_PAYMENT     = 'admin_payment_uploaded';

    protected $fillable = [
        'student_id',
        'document_request_id',
        'recipient',
        'message',
        'type',
        'status',
        'provider_response',
        'attempts',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function documentRequest(): BelongsTo
    {
        return $this->belongsTo(DocumentRequest::class);
    }

    /** A request counts as already triggered once any non-failed log exists. */
    public static function hasBeenTriggered(DocumentRequest $request, string $type): bool
    {
        return $request->smsLogs()
            ->where('type', $type)
            ->where('status', '!=', self::STATUS_FAILED)
            ->exists();
    }
}
