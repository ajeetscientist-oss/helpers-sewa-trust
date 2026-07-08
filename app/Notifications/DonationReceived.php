<?php

namespace App\Notifications;

use App\Broadcasting\SmsChannel;
use App\Broadcasting\WhatsAppChannel;
use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DonationReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Donation $donation
    ) {}

    public function via(object $notifiable): array
    {
        // Notify via Email, SMS, WhatsApp, and in-app database
        return ['database', 'mail', SmsChannel::class, WhatsAppChannel::class];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'category' => 'donation',
            'title' => 'दान प्राप्त हुआ',
            'message' => "आपके ₹{$this->donation->amount} के दान के लिए धन्यवाद।",
            'url' => route('receipt', ['donation' => $this->donation->uuid]),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $donorName = $notifiable->name ?? $notifiable->first_name;
        
        return (new MailMessage)
                    ->subject('Thank you for your generous donation!')
                    ->greeting("Dear {$donorName},")
                    ->line("We have successfully received your donation of ₹{$this->donation->amount}.")
                    ->line('Your contribution to Helper Seva Trust brings us one step closer to making a positive impact.')
                    ->action('Download 80G Receipt', route('receipt', ['donation' => $this->donation->uuid]))
                    ->line('Thank you for your trust and support!');
    }

    public function toSms(object $notifiable): string
    {
        return "Dear {$notifiable->first_name}, thank you for your donation of Rs.{$this->donation->amount} to Helper Seva Trust. Download your 80G receipt at: " . route('receipt', ['donation' => $this->donation->uuid]);
    }

    public function toWhatsApp(object $notifiable): string
    {
        return "🙏 *Helper Seva Trust*\n\nDear {$notifiable->first_name},\nThank you for your generous donation of *₹{$this->donation->amount}*.\n\nYou can download your 80G Tax Exemption Receipt here: " . route('receipt', ['donation' => $this->donation->uuid]);
    }
}
