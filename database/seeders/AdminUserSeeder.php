<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder; // Seeder base class

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate(
            ['email' => 'agusraha66@gmail.com'],
            [
                'name' => 'nusaNext',
                'password' => \Illuminate\Support\Facades\Hash::make('nusaNext123'),
                'role' => 'admin',
            ]
        );
    }
}
