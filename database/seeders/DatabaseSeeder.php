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
        // Sample owner
        User::updateOrCreate(
            ['email' => 'owner@playground.test'],
            [
                'name' => 'Owner Playground',
                'password' => Hash::make('password'),
                'role' => 'owner',
            ],
        );

        // Sample customer
        User::updateOrCreate(
            ['email' => 'customer@playground.test'],
            [
                'name' => 'Customer Playground',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ],
        );

        // Superadmin (hanya dibuat via seeder, tidak bisa daftar sendiri)
        User::updateOrCreate(
            ['email' => 'superadmin@playground.test'],
            [
                'name' => 'Superadmin',
                'password' => Hash::make('password'),
                'role' => 'superadmin',
            ],
        );
    }
}
