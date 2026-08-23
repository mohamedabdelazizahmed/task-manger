<?php

namespace App\Repositories\Interfaces;

use App\Models\Project;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProjectRepositoryInterface
{
    public function all(User $user, array $filters = []): LengthAwarePaginator;
    public function find(int $id, User $user): Project;
    public function create(array $data, User $user): Project;
    public function update(Project $project, array $data): Project;
    public function delete(Project $project): bool;
}
