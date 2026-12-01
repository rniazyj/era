<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AktivitasNotifikasi extends Notification
{
    use Queueable;

    public function __construct(
        public string $title,
        public string $message,
        public string $kind = 'umum',
        public ?string $url = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'kind' => $this->kind,
            'url' => $this->url,
        ];
    }
}
