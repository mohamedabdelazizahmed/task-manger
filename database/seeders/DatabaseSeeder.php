<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Make sure at least one user has a predictable email/password
        $testUser = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            // password is 'password' by default in UserFactory
        ]);

        // Create 3-5 users in total (including the test user)
        $users = User::factory(random_int(2, 4))->create();
        $users->push($testUser);

        // 2. For each user, create 2-4 projects
        foreach ($users as $user) {
            $projects = Project::factory(random_int(2, 4))->create([
                'user_id' => $user->id,
            ]);

            // 3. For each project, create 5-10 tasks
            foreach ($projects as $project) {
                Task::factory(random_int(5, 10))->create([
                    'project_id' => $project->id,
                ]);
            }
        }
    }
}
