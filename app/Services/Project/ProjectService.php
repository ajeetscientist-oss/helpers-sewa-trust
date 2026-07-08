<?php

namespace App\Services\Project;

use App\Models\Project;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class ProjectService
{
    /**
     * Retrieve paginated, public-facing active projects with optional filters.
     */
    public function getPublicProjects(array $filters = [], int $perPage = 9): LengthAwarePaginator
    {
        $query = Project::query()
            ->whereIn('status', ['planned', 'active', 'completed']) // Exclude draft/cancelled
            ->orderByRaw("CASE status WHEN 'active' THEN 1 WHEN 'planned' THEN 2 WHEN 'completed' THEN 3 ELSE 4 END") // Active first
            ->orderBy('start_date', 'desc');

        if (!empty($filters['pillar'])) {
            $query->where('pillar', $filters['pillar']);
        }

        if (!empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        return $query->paginate($perPage);
    }

    /**
     * Find a project by its slug and load necessary relationships.
     */
    public function findBySlug(string $slug): Project
    {
        return Project::with([
            'updates' => function ($query) {
                $query->orderBy('created_at', 'desc')->with('postedBy');
            },
            'coordinator'
        ])->where('slug', $slug)->firstOrFail();
    }
}
