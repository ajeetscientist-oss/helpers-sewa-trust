<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'venue' => $this->venue,
            'address' => $this->address,
            'city' => $this->city,
            'date' => $this->date,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'type' => $this->type,
            'pillar' => $this->pillar,
            'max_participants' => $this->max_participants,
            'registered_count' => $this->registered_count,
            'status' => $this->status,
            'featured_image' => $this->featured_image,
            'created_at' => $this->created_at,
        ];
    }
}
