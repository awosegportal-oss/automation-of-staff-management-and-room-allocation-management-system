<?php

namespace App\Notifications;

use App\Models\AccommodationRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccommodationRequestStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly AccommodationRequest $request,
        private readonly string $message,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Accommodation Request Update')
            ->greeting('Hello ' . $notifiable->name)
            ->line($this->message)
            ->line('Location: ' . $this->request->preferred_location)
            ->line('Status: ' . $this->request->status->label());
    }
}
