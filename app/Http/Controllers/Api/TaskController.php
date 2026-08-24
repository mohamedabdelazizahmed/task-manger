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
use OpenApi\Attributes as OA;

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

    #[OA\Get(
        path: "/api/projects/{project}/tasks",
        summary: "List tasks",
        tags: ["Tasks"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "project", in: "path", required: true, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "status", in: "query", required: false, schema: new OA\Schema(type: "string", enum: ["todo", "in_progress", "done"])),
            new OA\Parameter(name: "priority", in: "query", required: false, schema: new OA\Schema(type: "string", enum: ["low", "medium", "high"])),
            new OA\Parameter(name: "search", in: "query", required: false, schema: new OA\Schema(type: "string"))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "List of tasks",
                content: new OA\JsonContent(
                    example: [
                        "data" => [
                            [
                                "id" => 1,
                                "title" => "Design database schema",
                                "description" => "Create normalized database schema for e-commerce",
                                "priority" => "high",
                                "status" => "in_progress",
                                "due_date" => "2026-09-15",
                                "is_overdue" => false,
                                "created_at" => "2026-08-23T10:30:00Z",
                                "updated_at" => "2026-08-23T10:30:00Z"
                            ],
                            [
                                "id" => 2,
                                "title" => "Implement authentication",
                                "description" => "Add user registration and login",
                                "priority" => "high",
                                "status" => "todo",
                                "due_date" => "2026-09-20",
                                "is_overdue" => false,
                                "created_at" => "2026-08-23T10:30:00Z",
                                "updated_at" => "2026-08-23T10:30:00Z"
                            ]
                        ]
                    ]
                )
            )
        ]
    )]
    public function index(Request $request, int $projectId): AnonymousResourceCollection
    {
        $project = $this->resolveProject($request, $projectId);
        $filters = $request->only(['status', 'priority', 'search']);
        $tasks = $this->taskService->listTasks($project, $filters);

        return TaskResource::collection($tasks);
    }

    #[OA\Post(
        path: "/api/projects/{project}/tasks",
        summary: "Create task",
        tags: ["Tasks"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "project", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["title"],
                properties: [
                    new OA\Property(property: "title", type: "string", example: "Write API documentation"),
                    new OA\Property(property: "description", type: "string", example: "Document all REST endpoints"),
                    new OA\Property(property: "priority", type: "string", enum: ["low", "medium", "high"], example: "medium"),
                    new OA\Property(property: "status", type: "string", enum: ["todo", "in_progress", "done"], example: "todo"),
                    new OA\Property(property: "due_date", type: "string", format: "date", example: "2026-09-10")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Created",
                content: new OA\JsonContent(
                    example: [
                        "data" => [
                            "id" => 5,
                            "title" => "Write API documentation",
                            "description" => "Document all REST endpoints",
                            "priority" => "medium",
                            "status" => "todo",
                            "due_date" => "2026-09-10",
                            "is_overdue" => false,
                            "created_at" => "2026-08-24T14:22:00Z",
                            "updated_at" => "2026-08-24T14:22:00Z"
                        ]
                    ]
                )
            ),
            new OA\Response(response: 422, description: "Validation failed", content: new OA\JsonContent(ref: "#/components/schemas/ErrorResponse"))
        ]
    )]
    public function store(StoreTaskRequest $request, int $projectId): JsonResponse
    {
        $project = $this->resolveProject($request, $projectId);
        $task = $this->taskService->createTask($request->validated(), $project);

        return $this->success(new TaskResource($task), 'Task created successfully', 201);
    }

        #[OA\Get(
        path: "/api/projects/{project}/tasks/{task}",
        summary: "Get task",
        tags: ["Tasks"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "project", in: "path", required: true, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "task", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Success",
                content: new OA\JsonContent(
                    example: [
                        "data" => [
                            "id" => 1,
                            "title" => "Design database schema",
                            "description" => "Create normalized database schema for e-commerce",
                            "priority" => "high",
                            "status" => "in_progress",
                            "due_date" => "2026-09-15",
                            "is_overdue" => false,
                            "created_at" => "2026-08-23T10:30:00Z",
                            "updated_at" => "2026-08-23T10:30:00Z"
                        ]
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Not found", content: new OA\JsonContent(ref: "#/components/schemas/ErrorResponse"))
        ]
    )]
    public function show(Request $request, int $projectId, int $taskId): JsonResponse
    {
        $project = $this->resolveProject($request, $projectId);
        $task = $this->taskService->getTask($taskId, $project);

        return $this->success(new TaskResource($task));
    }

    #[OA\Put(
        path: "/api/projects/{project}/tasks/{task}",
        summary: "Update task",
        tags: ["Tasks"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "project", in: "path", required: true, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "task", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "title", type: "string", example: "Write API documentation"),
                    new OA\Property(property: "description", type: "string", example: "Document all REST endpoints"),
                    new OA\Property(property: "priority", type: "string", enum: ["low", "medium", "high"], example: "medium"),
                    new OA\Property(property: "status", type: "string", enum: ["todo", "in_progress", "done"], example: "todo"),
                    new OA\Property(property: "due_date", type: "string", format: "date", example: "2026-09-10")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Updated",
                content: new OA\JsonContent(
                    example: [
                        "data" => [
                            "id" => 5,
                            "title" => "Write API documentation",
                            "description" => "Document all REST endpoints",
                            "priority" => "medium",
                            "status" => "todo",
                            "due_date" => "2026-09-10",
                            "is_overdue" => false,
                            "created_at" => "2026-08-24T14:22:00Z",
                            "updated_at" => "2026-08-24T14:22:00Z"
                        ]
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Not found", content: new OA\JsonContent(ref: "#/components/schemas/ErrorResponse"))
        ]
    )]
    public function update(UpdateTaskRequest $request, int $projectId, int $taskId): JsonResponse
    {
        $project = $this->resolveProject($request, $projectId);
        $task = $this->taskService->getTask($taskId, $project);
        $task = $this->taskService->updateTask($task, $request->validated());

        return $this->success(new TaskResource($task), 'Task updated successfully');
    }

    #[OA\Delete(
        path: "/api/projects/{project}/tasks/{task}",
        summary: "Delete task",
        tags: ["Tasks"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "project", in: "path", required: true, schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "task", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Deleted",
                content: new OA\JsonContent(
                    example: [
                        "status" => "success",
                        "message" => "Task deleted successfully",
                        "data" => null
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Not found", content: new OA\JsonContent(ref: "#/components/schemas/ErrorResponse"))
        ]
    )]
    public function destroy(Request $request, int $projectId, int $taskId): JsonResponse
    {
        $project = $this->resolveProject($request, $projectId);
        $task = $this->taskService->getTask($taskId, $project);
        $this->taskService->deleteTask($task);

        return $this->success(null, 'Task deleted successfully');
    }
}
