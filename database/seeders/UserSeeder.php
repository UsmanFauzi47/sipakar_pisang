<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name'       => env('ADMIN_NAME', 'Admin SiPakar'),
                'email'      => env('ADMIN_EMAIL', 'admin@sipakar.id'),
                'password'   => Hash::make(env('ADMIN_PASSWORD', 'admin123')),
                'role'       => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => env('USER_NAME', 'Petani Demo'),
                'email'      => env('USER_EMAIL', 'petani@sipakar.id'),
                'password'   => Hash::make(env('USER_PASSWORD', 'petani123')),
                'role'       => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}