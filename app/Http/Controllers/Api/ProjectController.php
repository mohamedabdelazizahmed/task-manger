<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Services\ProjectService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class ProjectController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected ProjectService $service
    ) {}

    #[OA\Get(
        path: "/api/projects",
        summary: "List all projects",
        tags: ["Projects"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "status",
                in: "query",
                description: "Filter by status",
                schema: new OA\Schema(type: "string", enum: ["active", "completed", "archived"])
            ),
            new OA\Parameter(
                name: "page",
                in: "query",
                description: "Page number",
                schema: new OA\Schema(type: "integer", example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "List of projects",
                content: new OA\JsonContent(
                    example: [
                        "status" => "success",
                        "message" => "Success",
                        "data" => [
                            [
                                "id" => 1,
                                "name" => "E-Commerce Platform",
                                "description" => "Build a full-featured e-commerce platform",
                                "status" => "active",
                                "created_at" => "2026-08-23T10:30:00Z",
                                "updated_at" => "2026-08-23T10:30:00Z"
                            ],
                            [
                                "id" => 2,
                                "name" => "Mobile App",
                                "description" => "iOS and Android mobile application",
                                "status" => "in_progress",
                                "created_at" => "2026-08-23T10:30:00Z",
                                "updated_at" => "2026-08-23T10:30:00Z"
                            ]
                        ]
                    ]
                )
            ),
        ]
    )]
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->only(['status']);
        $projects = $this->service->listProjects($request->user(), $filters);
        
        return ProjectResource::collection($projects);
    }

    #[OA\Post(
        path: "/api/projects",
        summary: "Create a new project",
        tags: ["Projects"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["name"],
                properties: [
                    new OA\Property(property: "name", type: "string", example: "Website Redesign"),
                    new OA\Property(property: "description", type: "string", example: "Redesign the company website with modern UI"),
                    new OA\Property(property: "status", type: "string", enum: ["active", "completed", "archived"], example: "active"),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Project created",
                content: new OA\JsonContent(
                    example: [
                        "status" => "success",
                        "message" => "Project created successfully",
                        "data" => [
                            "id" => 3,
                            "name" => "Website Redesign",
                            "description" => "Redesign the company website with modern UI",
                            "status" => "active",
                            "created_at" => "2026-08-24T14:22:00Z",
                            "updated_at" => "2026-08-24T14:22:00Z"
                        ]
                    ]
                )
            ),
        ]
    )]
    public function store(StoreProjectRequest $request): JsonResponse
    {
        $project = $this->service->createProject($request->validated(), $request->user());
        
        return $this->success(new ProjectResource($project), 'Project created successfully', 201);
    }

    #[OA\Get(
        path: "/api/projects/{id}",
        summary: "Get a specific project",
        tags: ["Projects"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer", example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Project details",
                content: new OA\JsonContent(
                    example: [
                        "status" => "success",
                        "message" => "Success",
                        "data" => [
                            "id" => 1,
                            "name" => "E-Commerce Platform",
                            "description" => "Build a full-featured e-commerce platform",
                            "status" => "active",
                            "created_at" => "2026-08-23T10:30:00Z",
                            "updated_at" => "2026-08-23T10:30:00Z"
                        ]
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Project not found"),
        ]
    )]
    public function show(Request $request, int $id): JsonResponse
    {
        $project = $this->service->getProject($id, $request->user());
        return $this->success(new ProjectResource($project));
    }

    #[OA\Put(
        path: "/api/projects/{id}",
        summary: "Update a project",
        tags: ["Projects"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer")),
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "name", type: "string", example: "E-Commerce Platform V2"),
                    new OA\Property(property: "description", type: "string", example: "Updated description"),
                    new OA\Property(property: "status", type: "string", enum: ["active", "completed", "archived"]),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Project updated"),
            new OA\Response(response: 404, description: "Project not found"),
        ]
    )]
    public function update(UpdateProjectRequest $request, int $id): JsonResponse
    {
        $project = $this->service->getProject($id, $request->user());
        $project = $this->service->updateProject($project, $request->validated());
        return $this->success(new ProjectResource($project), 'Project updated successfully');
    }

    #[OA\Delete(
        path: "/api/projects/{id}",
        summary: "Delete a project",
        tags: ["Projects"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer")),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Project deleted",
                content: new OA\JsonContent(
                    example: [
                        "status" => "success",
                        "message" => "Project deleted successfully",
                        "data" => null
                    ]
                )
            ),
            new OA\Response(response: 404, description: "Project not found"),
        ]
    )]
    public function destroy(Request $request, int $id): JsonResponse
    {
        $project = $this->service->getProject($id, $request->user());
        $this->service->deleteProject($project);
        return $this->success(null, 'Project deleted successfully');
    }
}
