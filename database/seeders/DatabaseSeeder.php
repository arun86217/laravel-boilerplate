<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 5 test users
        User::factory(5)->create();

        // Create one specific test user (the 'hashed' cast handles password hashing)
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        /**
         * Add your custom seeders here
         * Example:
         * $this->call([
         *     PostSeeder::class,
         *     CommentSeeder::class,
         * ]);
         */
    }
}
