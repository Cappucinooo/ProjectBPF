<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class TransactionReturnNotification extends Notification
{
    public function __construct(
        public string $title,
        public string $message,
        public int $transactionId,
        public int $returnRequestId,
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
            'event' => 'return_requested',
            'title' => $this->title,
            'message' => $this->message,
            'transaction_id' => $this->transactionId,
            'return_request_id' => $this->returnRequestId,
            'url' => $this->url,
        ];
    }
}
