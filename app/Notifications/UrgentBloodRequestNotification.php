<?php

namespace App\Notifications;

use App\Models\BloodRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UrgentBloodRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public BloodRequest $bloodRequest
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database']; // Could integrate WhatsApp/SMS APIs here
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->error() // Red styling
                    ->subject('URGENT: Blood Required in ' . $this->bloodRequest->city)
                    ->greeting('Hello ' . $notifiable->first_name . ',')
                    ->line('There is an urgent requirement for ' . $this->bloodRequest->blood_group->label() . ' blood in your city.')
                    ->line('Patient: ' . $this->bloodRequest->patient_name)
                    ->line('Hospital: ' . $this->bloodRequest->hospital_name . ', ' . $this->bloodRequest->hospital_address)
                    ->line('Units Required: ' . $this->bloodRequest->units_required)
                    ->action('View Request Details', url('/blood-requests/' . $this->bloodRequest->uuid))
                    ->line('If you are able to donate, please respond immediately. Your donation could save a life!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'request_uuid' => $this->bloodRequest->uuid,
            'blood_group' => $this->bloodRequest->blood_group->value,
            'hospital' => $this->bloodRequest->hospital_name,
            'city' => $this->bloodRequest->city,
            'message' => 'Urgent requirement for ' . $this->bloodRequest->blood_group->label() . ' blood at ' . $this->bloodRequest->hospital_name,
        ];
    }
}
