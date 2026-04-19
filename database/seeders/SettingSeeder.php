<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::insert([
            [
                'id' => 1,
                'is_selected' => false,
                'is_auto_approval' => true,
                'approval_condition' => 'auto',
                'approval_threshold_days' => null
            ],
            [
                // 初期設定はすべて承認制として扱う形とする
                'id' => 2,
                'is_selected' => true,
                'is_auto_approval' => false,
                'approval_condition' => 'all_approval',
                'approval_threshold_days' => null,
            ],
            [
                'id' => 3,
                'is_selected' => false,
                'is_auto_approval' => false,
                'approval_condition' => 'semi_approval',
                'approval_threshold_days' => 4,
            ]
        ]);
    }
}
