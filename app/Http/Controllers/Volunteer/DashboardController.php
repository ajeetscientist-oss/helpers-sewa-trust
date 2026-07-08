<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use App\Http\Resources\VolunteerResource;
use App\Http\Resources\VolunteerTaskResource;
use App\Services\Volunteer\VolunteerTaskService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __construct(
        protected VolunteerTaskService $taskService
    ) {}

    public function index(Request $request)
    {
        $volunteer = $request->user()->volunteer;
        
        if (!$volunteer) {
            return redirect()->route('volunteer.apply');
        }

        // Get active tasks (assigned or in_progress)
        $activeTasks = $this->taskService->getVolunteerTasks($volunteer, [
            'status' => 'assigned' // Or in_progress, but we'll fetch general tasks and limit
        ]);

        // Get completed tasks for stats
        $completedTasks = $volunteer->tasks()->where('status', 'completed')->count();

        return Inertia::render('Volunteer/Dashboard', [
            'volunteer' => new VolunteerResource($volunteer),
            'recent_tasks' => VolunteerTaskResource::collection($activeTasks),
            'stats' => [
                'total_hours' => $volunteer->total_hours,
                'total_tasks' => $volunteer->total_tasks,
                'completed_tasks' => $completedTasks,
            ]
        ]);
    }
}
