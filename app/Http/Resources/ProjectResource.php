<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Enums\ProjectCategory;

class ProjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $budget = $this->budget ?? 0;
        $spent = $this->spent ?? 0;
        
        $progress = 0;
        if ($budget > 0) {
            $progress = round(($spent / $budget) * 100);
        }

        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'title' => $this->title,
            'slug' => $this->slug,
            'pillar' => $this->pillar instanceof \BackedEnum ? $this->pillar->value : $this->pillar,
            'category' => $this->category instanceof \BackedEnum ? $this->category->value : $this->category,
            'category_label' => $this->category instanceof ProjectCategory 
                ? $this->category->label() 
                : (ProjectCategory::tryFrom($this->category)?->label() ?? $this->category),
            'description' => $this->description,
            'budget' => number_format($budget, 2),
            'spent' => number_format($spent, 2),
            'progress_percent' => min(100, $progress), // Cap at 100%
            'beneficiaries_count' => number_format($this->beneficiaries_count),
            'start_date' => $this->start_date ? $this->start_date->format('Y-m-d') : null,
            'end_date' => $this->end_date ? $this->end_date->format('Y-m-d') : null,
            'status' => $this->status,
            'location' => $this->location,
            'featured_image' => $this->featured_image 
                ? (str_starts_with($this->featured_image, 'images/') ? asset($this->featured_image) : asset('storage/' . $this->featured_image)) 
                : null,
            'updates' => ProjectUpdateResource::collection($this->whenLoaded('updates')),
            'coordinator' => $this->whenLoaded('coordinator', function () {
                return [
                    'name' => $this->coordinator->first_name . ' ' . $this->coordinator->last_name,
                ];
            }),
        ];
    }
}
