<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VolunteerTaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->uuid,
            'title' => $this->title,
            'description' => $this->description,
            'project' => $this->whenLoaded('project', function () {
                return [
                    'id' => $this->project->uuid,
                    'title' => $this->project->title,
                ];
            }),
            'event' => $this->whenLoaded('event', function () {
                return [
                    'id' => $this->event->uuid,
                    'title' => $this->event->title,
                ];
            }),
            'start_date' => $this->start_date?->format('Y-m-d'),
            'end_date' => $this->end_date?->format('Y-m-d'),
            'hours_logged' => $this->hours_logged,
            'status' => [
                'value' => $this->status,
                'label' => $this->statusLabel(),
                'color' => $this->statusColor(),
            ],
            'feedback' => $this->feedback,
        ];
    }

    protected function statusLabel(): string
    {
        return match ($this->status?->value) {
            'assigned' => 'नियुक्त (Assigned)',
            'in_progress' => 'प्रगति पर (In Progress)',
            'completed' => 'पूर्ण (Completed)',
            'cancelled' => 'रद्द (Cancelled)',
            default => $this->status?->value ?? '',
        };
    }

    protected function statusColor(): string
    {
        return match ($this->status?->value) {
            'assigned' => 'blue',
            'in_progress' => 'yellow',
            'completed' => 'green',
            'cancelled' => 'red',
            default => 'gray',
        };
    }
}
