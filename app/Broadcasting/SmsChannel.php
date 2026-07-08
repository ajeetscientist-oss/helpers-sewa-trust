<?php

namespace App\Broadcasting;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class SmsChannel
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
        if (method_exists($notification, 'toSms')) {
            $message = $notification->toSms($notifiable);

            // In production, integrate with MSG91, Twilio, Textlocal, etc.
            // For now, we simulate sending by logging it.
            Log::info("SMS sent to {$notifiable->phone}: {$message}");
        }
    }
}
