<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BulkMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected string $subject;
    protected string $body;

    public function __construct(string $subject, string $body)
    {
        $this->subject = $subject;
        $this->body = $body;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->subject)
            ->greeting('नमस्ते / Hello!')
            ->line(new \Illuminate\Support\HtmlString($this->body))
            ->line('हेल्पर सेवा ट्रस्ट की ओर से धन्यवाद।')
            ->salutation('सादर (Regards), Helper Seva Trust Team');
    }
}
