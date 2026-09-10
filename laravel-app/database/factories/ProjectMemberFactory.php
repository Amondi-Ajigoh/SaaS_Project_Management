<?php

namespace Database\Factories;

use App\Enums\ProjectRole;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProjectMember>
 */
class ProjectMemberFactory extends Factory
{
    protected $model = ProjectMember::class;

    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'user_id' => User::factory(),
            'role' => ProjectRole::Member,
        ];
    }

    public function manager(): static
    {
        return $this->state(fn (): array => [
            'role' => ProjectRole::Manager,
        ]);
    }

    public function viewer(): static
    {
        return $this->state(fn (): array => [
            'role' => ProjectRole::Viewer,
        ]);
    }
}
