<?php

namespace Database\Seeders;

use App\Models\Auth\UserAccount;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        UserAccount::factory(10)->create([
            'user_id' => 'u' . uniqid(),
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'test@123456'
        ]);
    }
}
