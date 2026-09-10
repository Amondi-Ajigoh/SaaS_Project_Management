<?php

namespace Database\Factories;

use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $name = fake()->unique()->catchPhrase();
        $startDate = fake()->optional()->dateTimeBetween('-1 month', '+1 month');
        $dueDate = $startDate
            ? fake()->dateTimeBetween($startDate, '+6 months')
            : fake()->optional()->dateTimeBetween('+1 month', '+6 months');

        return [
            'workspace_id' => Workspace::factory(),
            'created_by' => User::factory(),
            'name' => $name,
            'key' => strtoupper(Str::substr(Str::slug($name, ''), 0, 8)).fake()->unique()->numberBetween(10, 99),
            'description' => fake()->optional()->paragraph(),
            'status' => ProjectStatus::Planning,
            'start_date' => $startDate,
            'due_date' => $dueDate,
            'completed_at' => null,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (): array => [
            'status' => ProjectStatus::Active,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (): array => [
            'status' => ProjectStatus::Completed,
            'completed_at' => now()->toDateString(),
        ]);
    }
}
