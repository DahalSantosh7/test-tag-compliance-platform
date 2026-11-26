<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Create one test account for each role.
     * Test data only. Do not use these passwords outside local development.
     */
    public function run(): void
    {
        $users = [
            [
                'name'  => 'Test Administrator',
                'email' => 'admin@example.com',
                'role'  => User::ROLE_ADMINISTRATOR,
            ],
            [
                'name'  => 'Test Technician',
                'email' => 'technician@example.com',
                'role'  => User::ROLE_TECHNICIAN,
            ],
            [
                'name'  => 'Test Client',
                'email' => 'client@example.com',
                'role'  => User::ROLE_CLIENT,
            ],
        ];

        foreach ($users as $user) {
            // Update the account if the email already exists, so the seeder can be run more than once
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name'      => $user['name'],
                    'role'      => $user['role'],
                    'password'  => 'password',
                    'is_active' => true,
                ]
            );
        }
    }
}