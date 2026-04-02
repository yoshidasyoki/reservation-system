<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MaintenanceCategory;

class MaintenanceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MaintenanceCategory::create([
            'id' => 1,
            'name' => '部品交換',
        ]);
        MaintenanceCategory::create([
            'id' => 2,
            'name' => '定期点検',
        ]);
    }
}
