<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class DeliveryWorkflowNotification extends Notification
{
    public function __construct(
        public string $event,
        public string $title,
        public string $message,
        public int $transactionId,
        public int $assignmentId,
        public string $url,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the database representation of the notification.
     *
     * @return array<string, int|string>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'event' => $this->event,
            'title' => $this->title,
            'message' => $this->message,
            'transaction_id' => $this->transactionId,
            'assignment_id' => $this->assignmentId,
            'url' => $this->url,
        ];
    }
}
