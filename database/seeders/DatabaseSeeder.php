<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@padsync.test',
            'password' => 'password',
            'role' => UserRole::Admin,
        ]);

        User::factory()->create([
            'name' => 'Customer',
            'email' => 'customer@padsync.test',
            'password' => 'password',
            'role' => UserRole::Customer,
        ]);

        $this->call(CourtSeeder::class);
        $this->call(AddOnSeeder::class);
        $this->call(CustomerSeeder::class);
        $this->call(AcademySeeder::class);
    }
}
