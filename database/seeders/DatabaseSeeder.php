<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Remove Laravel's default demo account if it was ever seeded
        User::where('email', 'test@example.com')->delete();

        $admin = config('clinic.admin');

        if (empty($admin['email']) || empty($admin['password'])) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD not set - skipping admin user.');
            return;
        }

        User::updateOrCreate(
            ['email' => $admin['email']],
            ['name' => $admin['name'], 'password' => $admin['password']] // hashed automatically by the model
        );
    }
}