<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AppraisalTemplate;

class AppraisalTemplateSeeder extends Seeder
{
    public function run(): void
    {
        AppraisalTemplate::create([
            'name' => 'Q4 2024 Performance Review',
            'period' => 'Q4 2024',
            'kpi_weight' => 60.00,
            'competency_weight' => 40.00,
            'is_active' => true,
        ]);

        AppraisalTemplate::create([
            'name' => 'Q1 2025 Performance Review',
            'period' => 'Q1 2025',
            'kpi_weight' => 60.00,
            'competency_weight' => 40.00,
            'is_active' => false,
        ]);
    }
}