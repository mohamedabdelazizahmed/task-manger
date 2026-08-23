<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use App\Repositories\Interfaces\ProjectRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProjectService
{
    public function __construct(
        protected ProjectRepositoryInterface $repository
    ) {}

    public function listProjects(User $user, array $filters = []): LengthAwarePaginator
    {
        return $this->repository->all($user, $filters);
    }

    public function getProject(int $id, User $user): Project
    {
        return $this->repository->find($id, $user);
    }

    public function createProject(array $data, User $user): Project
    {
        return $this->repository->create($data, $user);
    }

    public function updateProject(Project $project, array $data): Project
    {
        return $this->repository->update($project, $data);
    }

    public function deleteProject(Project $project): bool
    {
        return $this->repository->delete($project);
    }
}
