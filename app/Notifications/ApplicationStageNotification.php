<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ApplicationStageNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $title,
        public string $message,
        public string $stage,
        public int $applicationId,
        public int $vacancyId,
        public string $vacancyTitle,
        public string $actorName,
        public string $url,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'stage' => $this->stage,
            'application_id' => $this->applicationId,
            'vacancy_id' => $this->vacancyId,
            'vacancy_title' => $this->vacancyTitle,
            'actor_name' => $this->actorName,
            'url' => $this->url,
        ];
    }
}
