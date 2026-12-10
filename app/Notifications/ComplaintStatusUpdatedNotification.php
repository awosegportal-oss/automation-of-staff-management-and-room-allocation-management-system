<?php

namespace App\Notifications;

use App\Models\Complaint;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ComplaintStatusUpdatedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Complaint $complaint,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Complaint Status Updated')
            ->greeting('Hello ' . $notifiable->name)
            ->line('Your complaint status has been updated.')
            ->line('Location: ' . $this->complaint->location)
            ->line('Category: ' . $this->complaint->category)
            ->line('Status: ' . $this->complaint->status->label());
    }
}
