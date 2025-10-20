<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AppraisalTemplate;
use Carbon\Carbon;

class QuarterlyTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $currentYear = Carbon::now()->year;
        $nextYear = $currentYear + 1;
        
        // Create quarterly templates for current year and next year
        $quarters = [
            ['name' => "Q1 {$currentYear} Performance Review", 'period' => "Q1 {$currentYear}", 'active' => false],
            ['name' => "Q2 {$currentYear} Performance Review", 'period' => "Q2 {$currentYear}", 'active' => false],
            ['name' => "Q3 {$currentYear} Performance Review", 'period' => "Q3 {$currentYear}", 'active' => false],
            ['name' => "Q4 {$currentYear} Performance Review", 'period' => "Q4 {$currentYear}", 'active' => true], // Current active
            ['name' => "Q1 {$nextYear} Performance Review", 'period' => "Q1 {$nextYear}", 'active' => false],
        ];

        foreach ($quarters as $quarter) {
            AppraisalTemplate::updateOrCreate(
                ['period' => $quarter['period']],
                [
                    'name' => $quarter['name'],
                    'kpi_weight' => 60.00,
                    'competency_weight' => 40.00,
                    'is_active' => $quarter['active'],
                ]
            );
        }
    }
}