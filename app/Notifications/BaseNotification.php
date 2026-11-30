<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

abstract class BaseNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification with a title/message payload.
     */
    public function __construct(public array $data = [])
    {
    }

    /**
     * Deliver via the database channel only.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Payload stored in the notifications table.
     */
    public function toArray(object $notifiable): array
    {
        return $this->data;
    }
}
