<?php

namespace App\Notifications;

use App\Broadcasting\SmsChannel;
use App\Models\BloodRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BloodRequestCreated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public BloodRequest $bloodRequest
    ) {}

    public function via(object $notifiable): array
    {
        // Notify via email, custom SMS channel, and in-app database
        return ['database', 'mail', SmsChannel::class];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'category' => 'blood_request',
            'title' => 'तत्काल रक्त अनुरोध — ' . $this->bloodRequest->blood_group,
            'message' => "{$this->bloodRequest->patient_name} के लिए {$this->bloodRequest->hospital_name}, {$this->bloodRequest->city} में रक्त चाहिए।",
            'url' => url('/blood-requests/' . $this->bloodRequest->uuid),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('URGENT: Blood Request - ' . $this->bloodRequest->blood_group)
                    ->greeting('Hello ' . $notifiable->name . ',')
                    ->line('A new urgent blood request has been raised in your area.')
                    ->line('Patient: ' . $this->bloodRequest->patient_name)
                    ->line('Blood Group: ' . $this->bloodRequest->blood_group)
                    ->line('Hospital: ' . $this->bloodRequest->hospital_name)
                    ->line('City: ' . $this->bloodRequest->city)
                    ->action('View Request Details', url('/blood-donation/requests/' . $this->bloodRequest->uuid))
                    ->line('Please help if you can or share this request with others.');
    }

    public function toSms(object $notifiable): string
    {
        return "URGENT: Blood required ({$this->bloodRequest->blood_group}) for {$this->bloodRequest->patient_name} at {$this->bloodRequest->hospital_name}, {$this->bloodRequest->city}. Contact: {$this->bloodRequest->contact_phone}. - Helper Seva Trust";
    }
}
