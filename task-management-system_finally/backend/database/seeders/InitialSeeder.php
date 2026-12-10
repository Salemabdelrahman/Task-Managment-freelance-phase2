<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class InitialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Roles
        foreach (['admin','employee','viewer'] as $roleName) {
            Role::findOrCreate($roleName);
        }

        // Admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => Hash::make('password')]
        );
        $admin->syncRoles(['admin']);

        // Employees
        $emp1 = User::firstOrCreate(
            ['email' => 'employee1@example.com'],
            ['name' => 'Employee One', 'password' => Hash::make('password')]
        );
        $emp1->syncRoles(['employee']);

        $emp2 = User::firstOrCreate(
            ['email' => 'employee2@example.com'],
            ['name' => 'Employee Two', 'password' => Hash::make('password')]
        );
        $emp2->syncRoles(['employee']);
    }
}
