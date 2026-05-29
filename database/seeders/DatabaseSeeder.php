<?php

namespace Database\Seeders;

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
        User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin User',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'normal@normal.com'],
            [
                'name' => 'Normal User',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'normal',
            ]
        );

        User::firstOrCreate(
            ['email' => 'basic@basic.com'],
            [
                'name' => 'Basic User',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'basic',
            ]
        );
    }
}
