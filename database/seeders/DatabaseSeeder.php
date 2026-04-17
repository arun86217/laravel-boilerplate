<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Default admin — credentials come from .env (ADMIN_EMAIL / ADMIN_PASSWORD)
        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
            [
                'name'     => env('ADMIN_NAME', 'Admin'),
                'password' => env('ADMIN_PASSWORD', 'change_me_in_production'),
                'role'     => 'admin',
            ]
        );

        // Generic test users (dev/staging only)
        User::factory(5)->create();

        /**
         * Add your custom seeders here:
         * $this->call([PostSeeder::class]);
         */
    }
}
