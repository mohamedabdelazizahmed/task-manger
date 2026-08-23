<?php

namespace App\Repositories;

use App\Models\Project;
use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class TaskRepository implements TaskRepositoryInterface
{
    public function all(Project $project, array $filters = []): LengthAwarePaginator
    {
        $query = Task::where('project_id', $project->id);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (isset($filters['search'])) {
            $query->where('title', 'LIKE', '%' . $filters['search'] . '%');
        }

        return $query->paginate(15);
    }

    public function find(int $id, Project $project): Task
    {
        $task = Task::where('id', $id)
            ->where('project_id', $project->id)
            ->first();

        if (!$task) {
            throw new ModelNotFoundException("Task not found.");
        }

        return $task;
    }

    public function create(array $data, Project $project): Task
    {
        $data['project_id'] = $project->id;
        return Task::create($data);
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task;
    }

    public function delete(Task $task): bool
    {
        return $task->delete();
    }
}
