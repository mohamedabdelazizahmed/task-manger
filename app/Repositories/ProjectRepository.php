<?php

namespace App\Repositories;

use App\Models\Project;
use App\Models\User;
use App\Repositories\Interfaces\ProjectRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ProjectRepository implements ProjectRepositoryInterface
{
    public function all(User $user, array $filters = []): LengthAwarePaginator
    {
        $query = Project::where('user_id', $user->id);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->paginate(15);
    }

    public function find(int $id, User $user): Project
    {
        $project = Project::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$project) {
            throw new ModelNotFoundException("Project not found.");
        }

        return $project;
    }

    public function create(array $data, User $user): Project
    {
        $data['user_id'] = $user->id;
        return Project::create($data);
    }

    public function update(Project $project, array $data): Project
    {
        $project->update($data);
        return $project;
    }

    public function delete(Project $project): bool
    {
        return $project->delete();
    }
}
