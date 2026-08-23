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

class ProjectController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected ProjectService $service
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->only(['status']);
        $projects = $this->service->listProjects($request->user(), $filters);
        
        return ProjectResource::collection($projects);
    }

    public function store(StoreProjectRequest $request): JsonResponse
    {
        $project = $this->service->createProject($request->validated(), $request->user());
        
        return $this->success(new ProjectResource($project), 'Project created successfully', 201);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        try {
            $project = $this->service->getProject($id, $request->user());
            return $this->success(new ProjectResource($project));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->error('Project not found', 404);
        }
    }

    public function update(UpdateProjectRequest $request, int $id): JsonResponse
    {
        try {
            $project = $this->service->getProject($id, $request->user());
            $project = $this->service->updateProject($project, $request->validated());
            return $this->success(new ProjectResource($project), 'Project updated successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->error('Project not found', 404);
        }
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        try {
            $project = $this->service->getProject($id, $request->user());
            $this->service->deleteProject($project);
            return $this->success(null, 'Project deleted successfully');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->error('Project not found', 404);
        }
    }
}
