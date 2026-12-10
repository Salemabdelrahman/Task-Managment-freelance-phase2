<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('admin'),
            ]
        );
        $admin->syncRoles(['admin']);

        // Create Regular User (Employee)
        $user = User::firstOrCreate(
            ['email' => 'ahmed@example.com'],
            [
                'name' => 'Ahmed Mohamed',
                'password' => Hash::make('password'),
            ]
        );
        $user->syncRoles(['user']);

        // Create Viewer User
        $viewer = User::firstOrCreate(
            ['email' => 'viewer@example.com'],
            [
                'name' => 'Viewer User',
                'password' => Hash::make('viewer'),
            ]
        );
        $viewer->syncRoles(['viewer']);

        $this->command->info('Demo users created successfully!');
        $this->command->info('Admin: admin@example.com / admin');
        $this->command->info('User: ahmed@example.com / password');
        $this->command->info('Viewer: viewer@example.com / viewer');
    }
}
