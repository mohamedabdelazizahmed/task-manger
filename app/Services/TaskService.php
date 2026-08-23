<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskService
{
    public function __construct(
        protected TaskRepositoryInterface $repository
    ) {}

    public function listTasks(Project $project, array $filters = []): LengthAwarePaginator
    {
        return $this->repository->all($project, $filters);
    }

    public function getTask(int $id, Project $project): Task
    {
        return $this->repository->find($id, $project);
    }

    public function createTask(array $data, Project $project): Task
    {
        return $this->repository->create($data, $project);
    }

    public function updateTask(Task $task, array $data): Task
    {
        return $this->repository->update($task, $data);
    }

    public function deleteTask(Task $task): bool
    {
        return $this->repository->delete($task);
    }
}
