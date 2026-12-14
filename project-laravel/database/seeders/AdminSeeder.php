<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin IAE',
                'password' => \Illuminate\Support\Facades\Hash::make('12345678'),
                'role' => 'admin',
            ]
        );

        \App\Models\User::updateOrCreate(
            ['email' => 'ray@example.com'],
            [
                'name' => 'Ray',
                'password' => \Illuminate\Support\Facades\Hash::make('12345678'),
                'role' => 'admin',
            ]
        );

        \App\Models\User::updateOrCreate(
            ['email' => 'admin2@example.com'],
            [
                'name' => 'Admin 2',
                'password' => \Illuminate\Support\Facades\Hash::make('12345678'),
                'role' => 'admin',
            ]
        );
    }
}
