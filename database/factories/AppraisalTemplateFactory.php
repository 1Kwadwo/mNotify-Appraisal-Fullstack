<?php

namespace Database\Factories;

use App\Models\AppraisalTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppraisalTemplateFactory extends Factory
{
    protected $model = AppraisalTemplate::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true) . ' Template',
            'period' => $this->faker->randomElement(['Q1 2024', 'Q2 2024', 'Q3 2024', 'Q4 2024']),
            'kpi_weight' => 60.00,
            'competency_weight' => 40.00,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}