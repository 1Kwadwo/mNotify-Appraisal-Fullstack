<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EmailNotificationUsersSeeder extends Seeder
{
    /**
     * Seed the database with specific users for email notification testing.
     * 
     * Requirements: 4.1, 4.2, 4.3, 4.4, 4.5
     */
    public function run(): void
    {
        // Create HR user (Requirement 4.1)
        $hr = User::firstOrCreate(
            ['email' => 'hr@mnotify.com'],
            [
                'name' => 'HR Administrator',
                'password' => Hash::make('password'),
                'role' => 'hr',
                'department' => 'Human Resources',
                'manager_id' => null, // HR typically reports to CEO but can be null for flexibility
            ]
        );

        // Create CEO user (Requirement 4.2)
        $ceo = User::firstOrCreate(
            ['email' => 'ronald@mnotify.com'],
            [
                'name' => 'Ronald CEO',
                'password' => Hash::make('password'),
                'role' => 'ceo',
                'department' => 'Executive',
                'manager_id' => null, // CEO has no manager
            ]
        );

        // Update HR to report to CEO if needed
        if ($hr->manager_id === null) {
            $hr->update(['manager_id' => $ceo->id]);
        }

        // Create Manager user (Requirement 4.3)
        $manager = User::firstOrCreate(
            ['email' => 'Michael.tutuani@mnotify.com'],
            [
                'name' => 'Michael Tutuani',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'department' => 'Technology',
                'manager_id' => $ceo->id, // Manager reports to CEO
            ]
        );

        // Create Employee user (Requirement 4.4)
        $employee = User::firstOrCreate(
            ['email' => 'martina.ebbuah@mnotify.com'],
            [
                'name' => 'Martina Ebbuah',
                'password' => Hash::make('password'),
                'role' => 'employee',
                'department' => 'Technology',
                'manager_id' => $manager->id, // Employee reports to Manager
            ]
        );

        // Log the created users for verification
        $this->command->info('Email notification users created/verified:');
        $this->command->info("- HR: {$hr->name} ({$hr->email}) - Role: {$hr->role}");
        $this->command->info("- CEO: {$ceo->name} ({$ceo->email}) - Role: {$ceo->role}");
        $this->command->info("- Manager: {$manager->name} ({$manager->email}) - Role: {$manager->role}");
        $this->command->info("- Employee: {$employee->name} ({$employee->email}) - Role: {$employee->role}");
        
        // Verify manager-employee relationships
        $this->command->info("\nManager-Employee Relationships:");
        $this->command->info("- {$employee->name} reports to {$manager->name}");
        $this->command->info("- {$manager->name} reports to {$ceo->name}");
        $this->command->info("- {$hr->name} reports to {$ceo->name}");
        $this->command->info("- {$ceo->name} has no manager (top level)");
    }
}