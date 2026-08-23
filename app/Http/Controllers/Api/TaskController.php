<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Services\ProjectService;
use App\Services\TaskService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected TaskService $taskService,
        protected ProjectService $projectService
    ) {}

    protected function resolveProject(Request $request, int $projectId)
    {
        return $this->projectService->getProject($projectId, $request->user());
    }

    public function index(Request $request, int $projectId): AnonymousResourceCollection
    {
        $project = $this->resolveProject($request, $projectId);
        $filters = $request->only(['status', 'priority', 'search']);
        $tasks = $this->taskService->listTasks($project, $filters);

        return TaskResource::collection($tasks);
    }

    public function store(StoreTaskRequest $request, int $projectId): JsonResponse
    {
        $project = $this->resolveProject($request, $projectId);
        $task = $this->taskService->createTask($request->validated(), $project);

        return $this->success(new TaskResource($task), 'Task created successfully', 201);
    }

    public function show(Request $request, int $projectId, int $taskId): JsonResponse
    {
        $project = $this->resolveProject($request, $projectId);
        $task = $this->taskService->getTask($taskId, $project);

        return $this->success(new TaskResource($task));
    }

    public function update(UpdateTaskRequest $request, int $projectId, int $taskId): JsonResponse
    {
        $project = $this->resolveProject($request, $projectId);
        $task = $this->taskService->getTask($taskId, $project);
        $task = $this->taskService->updateTask($task, $request->validated());

        return $this->success(new TaskResource($task), 'Task updated successfully');
    }

    public function destroy(Request $request, int $projectId, int $taskId): JsonResponse
    {
        $project = $this->resolveProject($request, $projectId);
        $task = $this->taskService->getTask($taskId, $project);
        $this->taskService->deleteTask($task);

        return $this->success(null, 'Task deleted successfully');
    }
}
