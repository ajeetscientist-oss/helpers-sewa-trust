<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Project\ProjectService;
use App\Http\Resources\ProjectResource;
use App\Enums\Pillar;
use App\Enums\ProjectCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function __construct(
        private readonly ProjectService $projectService
    ) {}

    /**
     * Display a listing of the projects.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['pillar', 'category']);
        
        $projects = $this->projectService->getPublicProjects($filters);

        // Prepare filter options for the frontend
        $pillars = collect(Pillar::cases())->map(fn($pillar) => [
            'value' => $pillar->value,
            'label' => $pillar->label(),
        ]);
        
        $categories = collect(ProjectCategory::cases())->map(fn($category) => [
            'value' => $category->value,
            'label' => $category->label(),
            'pillar' => $category->pillar()->value,
        ]);

        return Inertia::render('Projects/Index', [
            'projects' => ProjectResource::collection($projects),
            'filters' => $filters,
            'pillars' => $pillars,
            'categories' => $categories,
        ]);
    }

    /**
     * Display the specified project with updates.
     */
    public function show(string $slug)
    {
        $project = $this->projectService->findBySlug($slug);

        return Inertia::render('Projects/Show', [
            'project' => new ProjectResource($project),
        ]);
    }
}
