<?php

namespace App\Services;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use App\Enums\TaskStatus;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getStats(User $user): array
    {
        $projects = Project::where('user_id', $user->id);
        
        $totalProjects = $projects->count();
        $activeProjects = (clone $projects)->where('status', 'active')->count();

        // Join tasks with projects to get tasks belonging to the user
        $tasks = Task::join('projects', 'tasks.project_id', '=', 'projects.id')
            ->where('projects.user_id', $user->id);

        $totalTasks = (clone $tasks)->count();
        $completedTasks = (clone $tasks)->where('tasks.status', TaskStatus::Done->value)->count();
        $pendingTasks = (clone $tasks)->where('tasks.status', '!=', TaskStatus::Done->value)->count();
        
        $overdueTasks = (clone $tasks)
            ->where('tasks.due_date', '<', now()->toDateString())
            ->where('tasks.status', '!=', TaskStatus::Done->value)
            ->count();

        return [
            'total_projects' => $totalProjects,
            'active_projects' => $activeProjects,
            'total_tasks' => $totalTasks,
            'completed_tasks' => $completedTasks,
            'pending_tasks' => $pendingTasks,
            'overdue_tasks' => $overdueTasks,
        ];
    }
}
