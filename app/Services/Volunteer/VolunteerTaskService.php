<?php

namespace App\Services\Volunteer;

use App\Models\Volunteer;
use App\Models\VolunteerTask;
use Illuminate\Support\Facades\DB;

class VolunteerTaskService
{
    public function assignTask(array $data): VolunteerTask
    {
        return VolunteerTask::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'volunteer_id' => $data['volunteer_id'],
            'assigned_by' => $data['assigned_by'],
            'project_id' => $data['project_id'] ?? null,
            'event_id' => $data['event_id'] ?? null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'] ?? null,
            'status' => 'assigned',
        ]);
    }

    public function updateTaskStatus(VolunteerTask $task, string $status, array $data = []): VolunteerTask
    {
        return DB::transaction(function () use ($task, $status, $data) {
            $task->update([
                'status' => $status,
                'hours_logged' => $data['hours_logged'] ?? $task->hours_logged,
                'feedback' => $data['feedback'] ?? $task->feedback,
            ]);

            // If task is completed and hours are logged, update volunteer total hours
            if ($status === 'completed' && isset($data['hours_logged'])) {
                $volunteer = $task->volunteer;
                $volunteer->increment('total_hours', $data['hours_logged']);
                
                // If it's a new task completion, increment total tasks
                if ($task->getOriginal('status') !== 'completed') {
                    $volunteer->increment('total_tasks');
                }
            }

            return $task;
        });
    }

    public function getVolunteerTasks(Volunteer $volunteer, array $filters = [])
    {
        $query = $volunteer->tasks()
            ->with(['project:id,title', 'event:id,title']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('start_date', 'desc')
            ->paginate($filters['per_page'] ?? 15);
    }
}
