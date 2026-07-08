<?php

namespace App\Notifications;

use App\Models\VolunteerTask;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VolunteerTaskAssigned extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public VolunteerTask $task
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'category' => 'volunteer_task',
            'title' => 'नया कार्य सौंपा गया',
            'message' => $this->task->title,
            'url' => url('/volunteer/tasks/' . $this->task->uuid),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('New Task Assigned: ' . $this->task->title)
                    ->greeting('Hello ' . $notifiable->name . ',')
                    ->line('You have been assigned a new volunteer task for Helper Seva Trust.')
                    ->line('Task: ' . $this->task->title)
                    ->line('Date: ' . ($this->task->due_date ? $this->task->due_date->format('d M Y') : 'Ongoing'))
                    ->action('View Task Details', url('/volunteer/tasks/' . $this->task->uuid))
                    ->line('Thank you for your dedicated service!');
    }
}
