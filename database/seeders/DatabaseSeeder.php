<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(StudentSeeder::class);

        User::firstOrCreate(
            ['email' => 'test@example.com'], // check if exists
            [
                'name' => 'Test User',
                'password' => bcrypt('password'), // required!
            ]
        );
    }
}