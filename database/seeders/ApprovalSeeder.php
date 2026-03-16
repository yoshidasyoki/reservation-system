<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApprovalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('approval_statuses')->insert([
            ['id' => 1, 'name' => 'pending'],
            ['id' => 2, 'name' => 'approved'],
            ['id' => 3, 'name' => 'rejected'],
            ['id' => 4, 'name' => 'canceled'],
        ]);
    }
}
