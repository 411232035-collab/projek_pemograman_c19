<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'agus12345@gmail.com',
        ], [
            'name' => 'Agus Admin',
            'password' => Hash::make('agus1234'),
            'role' => 'admin',
            'provider' => 'email',
        ]);

        User::updateOrCreate([
            'email' => 'salim12345@gmail.com',
        ], [
            'name' => 'Salim User',
            'password' => Hash::make('salim12345'),
            'role' => 'user',
            'provider' => 'email',
        ]);
    }
}
