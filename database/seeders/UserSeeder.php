<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([
            'name' => env('MASTER_NAME'),
            'password' => Hash::make(env('MASTER_PASSWORD')),
            'email' => env('MASTER_EMAIL'),
            'role' => 'master',
            'group' => 'master',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
