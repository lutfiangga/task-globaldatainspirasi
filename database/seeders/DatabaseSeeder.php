<?php

namespace Database\Seeders;

use App\Models\{Task, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // User
        $user1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $user2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Tasks
        $statuses = ['pending', 'in_progress', 'completed'];
        $tasks = [
            ['title' => 'Buat laporan bulanan', 'due_date' => now()->addDays(10)],
            ['title' => 'Review code PR #123', 'due_date' => now()->addDays(8)],
            ['title' => 'Meeting dengan client', 'due_date' => now()->addDays(5)],
            ['title' => 'Update dokumentasi API', 'due_date' => now()->addDays(15)],
            ['title' => 'Testing fitur baru', 'due_date' => now()->addDays(3)],
            ['title' => 'Deploy ke production', 'due_date' => now()->addDays(20)],
            ['title' => 'Code review sprint ini', 'due_date' => now()->addDays(2)],
            ['title' => 'Backup database', 'due_date' => now()->subDays(2)], 
            ['title' => 'Setup CI/CD pipeline', 'due_date' => now()->addDays(12)],
            ['title' => 'Refactor legacy code', 'due_date' => now()->addDays(30)],
        ];

        foreach ($tasks as $index => $taskData) {
            Task::create([
                'user_id' => $index < 5 ? $user1->id : $user2->id,
                'title' => $taskData['title'],
                'description' => 'Sample description for '.$taskData['title'],
                'status' => $statuses[array_rand($statuses)],
                'due_date' => $taskData['due_date'],
            ]);
        }
    }
}
