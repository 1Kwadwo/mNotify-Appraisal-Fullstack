<?php

namespace Database\Factories;

use App\Models\Appraisal;
use App\Models\User;
use App\Models\AppraisalTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppraisalFactory extends Factory
{
    protected $model = Appraisal::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'template_id' => AppraisalTemplate::factory(),
            'manager_id' => User::factory(),
            'status' => 'draft',
            'kpi_score' => null,
            'competency_score' => null,
            'total_score' => null,
            'comments' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    public function submitted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);
    }

    public function managerReview(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'manager_review',
            'submitted_at' => now(),
        ]);
    }

    public function hrReview(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'hr_review',
            'submitted_at' => now(),
            'manager_comments' => $this->faker->paragraph(),
            'manager_overall_rating' => $this->faker->numberBetween(1, 5),
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'submitted_at' => now(),
            'completed_at' => now(),
            'manager_comments' => $this->faker->paragraph(),
            'manager_overall_rating' => $this->faker->numberBetween(1, 5),
            'hr_comments' => $this->faker->paragraph(),
            'hr_overall_rating' => $this->faker->numberBetween(1, 5),
            'final_recommendation' => $this->faker->sentence(),
        ]);
    }
}