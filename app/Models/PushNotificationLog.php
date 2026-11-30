<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Delivery record for Firebase web push notifications.
 * status: queued → accepted (Firebase API accepted) | failed
 * Note: accepted ≠ confirmed on-device delivery.
 */
class PushNotificationLog extends Model
{
    protected $fillable = [
        'user_id',
        'document_request_id',
        'type',
        'title',
        'body',
        'status',
        'error_message',
        'attempts',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'attempts' => 'integer',
            'sent_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function documentRequest(): BelongsTo
    {
        return $this->belongsTo(DocumentRequest::class);
    }

    /**
     * Scope: failed sends that can be retried.
     */
    public function scopeRetryable($query)
    {
        return $query->where('status', 'failed');
    }
}
