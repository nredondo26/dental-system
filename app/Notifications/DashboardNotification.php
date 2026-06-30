<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DashboardNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $icon,
        public string $title,
        public string $message,
        public ?string $url = null,
        public ?string $urlText = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'icon'     => $this->icon,
            'title'    => $this->title,
            'message'  => $this->message,
            'url'      => $this->url,
            'url_text' => $this->urlText,
        ];
    }
}
