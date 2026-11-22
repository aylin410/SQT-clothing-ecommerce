<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! filled($email) || ! filled($password)) {
            $this->command?->warn('Skipping admin user seed. Set ADMIN_EMAIL and ADMIN_PASSWORD in .env.');

            return;
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => 'VELORA Administrator',
                'password' => $password,
                'role' => UserRole::Admin,
            ],
        );
    }
}
