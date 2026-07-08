<?php

namespace App\Broadcasting;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class WhatsAppChannel
{
    /**
     * Send the given notification.
     *
     * @param  mixed  $notifiable
     * @param  \Illuminate\Notifications\Notification  $notification
     * @return void
     */
    public function send($notifiable, Notification $notification)
    {
        if (method_exists($notification, 'toWhatsApp')) {
            $message = $notification->toWhatsApp($notifiable);

            // In production, integrate with WhatsApp Cloud API, Twilio, or Meta API.
            // For now, we simulate sending by logging it.
            Log::info("WhatsApp message sent to {$notifiable->phone}: {$message}");
        }
    }
}
