<?php

namespace Database\Factories;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        $startDate = fake()->optional()->dateTimeBetween('-1 month', '+1 month');
        $dueDate = $startDate
            ? fake()->dateTimeBetween($startDate, '+3 months')
            : fake()->optional()->dateTimeBetween('+1 week', '+3 months');

        return [
            'project_id' => Project::factory(),
            'parent_id' => null,
            'created_by' => User::factory(),
            'assignee_id' => null,
            'title' => fake()->sentence(6),
            'description' => fake()->optional()->paragraph(),
            'status' => TaskStatus::Todo,
            'priority' => TaskPriority::Medium,
            'position' => fake()->numberBetween(0, 1000),
            'start_date' => $startDate,
            'due_date' => $dueDate,
            'completed_at' => null,
        ];
    }

    public function inProgress(): static
    {
        return $this->state(fn (): array => [
            'status' => TaskStatus::InProgress,
        ]);
    }

    public function inReview(): static
    {
        return $this->state(fn (): array => [
            'status' => TaskStatus::InReview,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (): array => [
            'status' => TaskStatus::Completed,
            'completed_at' => now(),
        ]);
    }

    public function highPriority(): static
    {
        return $this->state(fn (): array => [
            'priority' => TaskPriority::High,
        ]);
    }

    public function urgent(): static
    {
        return $this->state(fn (): array => [
            'priority' => TaskPriority::Urgent,
        ]);
    }

    public function assignedTo(User $user): static
    {
        return $this->state(fn (): array => [
            'assignee_id' => $user->getKey(),
        ]);
    }

    public function childOf(Task $task): static
    {
        return $this->state(fn (): array => [
            'project_id' => $task->project_id,
            'parent_id' => $task->getKey(),
        ]);
    }
}
