<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Volunteer\UpdateTaskStatusRequest;
use App\Http\Resources\VolunteerTaskResource;
use App\Models\VolunteerTask;
use App\Services\Volunteer\VolunteerTaskService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TaskController extends Controller
{
    public function __construct(
        protected VolunteerTaskService $taskService
    ) {}

    public function index(Request $request)
    {
        $volunteer = $request->user()->volunteer;
        
        $filters = $request->only(['status']);
        
        $tasks = $this->taskService->getVolunteerTasks($volunteer, $filters);

        return Inertia::render('Volunteer/Tasks/Index', [
            'tasks' => VolunteerTaskResource::collection($tasks),
            'filters' => $filters,
        ]);
    }

    public function show(VolunteerTask $task)
    {
        // Ensure the task belongs to the authenticated volunteer
        if ($task->volunteer_id !== auth()->user()->volunteer->id) {
            abort(403, 'Unauthorized action.');
        }

        $task->load(['project:id,title', 'event:id,title', 'assignedBy:id,first_name,last_name']);

        return Inertia::render('Volunteer/Tasks/Show', [
            'task' => new VolunteerTaskResource($task),
        ]);
    }

    public function updateStatus(UpdateTaskStatusRequest $request, VolunteerTask $task)
    {
        if ($task->volunteer_id !== $request->user()->volunteer->id) {
            abort(403, 'Unauthorized action.');
        }

        $this->taskService->updateTaskStatus($task, $request->status, $request->validated());

        return redirect()->back()
            ->with('success', 'टास्क की स्थिति अपडेट कर दी गई है। (Task status updated.)');
    }
}
