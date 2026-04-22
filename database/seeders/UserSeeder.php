<?php

namespace Database\Seeders;

use App\Models\User;

use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([
            'name' => 'master user',
            'password' => Hash::make('masteruser'),
            'email' => 'masteruser@mail',
            'role' => 'master',
            'group' => 'master',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
