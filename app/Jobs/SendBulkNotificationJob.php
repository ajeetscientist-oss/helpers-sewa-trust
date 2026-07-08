<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\BulkMessageNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendBulkNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $userId;
    protected string $subject;
    protected string $body;
    protected string $channel;

    public function __construct(int $userId, string $subject, string $body, string $channel)
    {
        $this->userId = $userId;
        $this->subject = $subject;
        $this->body = $body;
        $this->channel = $channel;
    }

    public function handle(): void
    {
        $user = User::find($this->userId);
        if (!$user) {
            return;
        }

        if ($this->channel === 'email') {
            if ($user->email) {
                $user->notify(new BulkMessageNotification($this->subject, $this->body));
            }
        } elseif ($this->channel === 'whatsapp') {
            $phone = $user->phone;
            $name = $user->first_name . ' ' . $user->last_name;
            
            // Log the WhatsApp message to storage/logs/whatsapp.log as a placeholder
            $logMessage = sprintf(
                "[%s] WHATSAPP SENT TO: %s (%s) | Subject: %s | Message: %s\n",
                now()->toDateTimeString(),
                $name,
                $phone ?? 'No Phone',
                $this->subject,
                strip_tags($this->body)
            );
            
            Log::build([
                'driver' => 'single',
                'path' => storage_path('logs/whatsapp.log'),
            ])->info($logMessage);
        }
    }
}
