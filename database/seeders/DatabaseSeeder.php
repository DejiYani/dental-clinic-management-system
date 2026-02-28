<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Patient;
use App\Models\Treatment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Ianne Perez',
            'email' => 'ianneperez001@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'Admin',
        ]);

        Patient::factory()->count(30)->create();

        Treatment::factory()->count(10)->create();
    }
}
