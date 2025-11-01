<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create CEO
        $ceo = User::create([
            'name' => 'John CEO',
            'email' => 'ceo@mnotify.com',
            'password' => Hash::make('password'),
            'role' => 'ceo',
            'department' => 'Executive',
        ]);

        // Create Roland CEO (mentioned in API documentation)
        $roland = User::create([
            'name' => 'Roland CEO',
            'email' => 'roland@mnotify.com',
            'password' => Hash::make('password'),
            'role' => 'ceo',
            'department' => 'Executive',
        ]);

        // Create HR
        $hr = User::create([
            'name' => 'Jane HR',
            'email' => 'hr@mnotify.com',
            'password' => Hash::make('password'),
            'role' => 'hr',
            'department' => 'Human Resources',
        ]);

        // Create Managers
        $manager1 = User::create([
            'name' => 'Mike Manager',
            'email' => 'manager1@mnotify.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'department' => 'Tech Department',
            'manager_id' => $ceo->id,
        ]);

        $manager2 = User::create([
            'name' => 'Sarah Manager',
            'email' => 'manager2@mnotify.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'department' => 'Marketing Department',
            'manager_id' => $ceo->id,
        ]);

        // Create Tutu Manager (mentioned in API documentation)
        $tutu = User::create([
            'name' => 'Tutu Manager',
            'email' => 'tutu@mnotify.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'department' => 'Operations Department',
            'manager_id' => $ceo->id,
        ]);

        // Create Employees
        User::create([
            'name' => 'Alice Employee',
            'email' => 'alice@mnotify.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
            'department' => 'Tech Department',
            'manager_id' => $manager1->id,
        ]);

        User::create([
            'name' => 'Bob Employee',
            'email' => 'bob@mnotify.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
            'department' => 'Finance Department',
            'manager_id' => $manager1->id,
        ]);

        User::create([
            'name' => 'Carol Employee',
            'email' => 'carol@mnotify.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
            'department' => 'Marketing Department',
            'manager_id' => $manager2->id,
        ]);

        // Create Thomas Employee (mentioned in API documentation)
        User::create([
            'name' => 'Thomas Employee',
            'email' => 'thomas@mnotify.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
            'department' => 'Tech Department',
            'manager_id' => $manager1->id,
        ]);
    }
}