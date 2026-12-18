<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@test.com')],
            [
                'name' => 'Transaction Admin',
                'role' => 1,
                'password' => env('ADMIN_PASSWORD', '12345678'),
            ],
        );
    }
}
