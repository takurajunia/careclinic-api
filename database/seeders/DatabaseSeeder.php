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

        $this->seedUser('admin', 'ADMIN_EMAIL / ADMIN_PASSWORD');
        $this->seedUser('reviewer', 'REVIEWER_EMAIL / REVIEWER_PASSWORD');
    }

    /**
     * Creates the account from config/clinic.php, or updates its name and
     * password if it already exists. Safe to run on every deploy.
     */
    private function seedUser(string $key, string $envNames): void
    {
        $account = config("clinic.$key");

        if (empty($account['email']) || empty($account['password'])) {
            $this->command?->warn("$envNames not set - skipping $key user.");
            return;
        }

        User::updateOrCreate(
            ['email' => $account['email']],
            ['name' => $account['name'], 'password' => $account['password']] // hashed automatically by the model
        );

        $this->command?->info("Seeded $key user: {$account['email']}");
    }
}
