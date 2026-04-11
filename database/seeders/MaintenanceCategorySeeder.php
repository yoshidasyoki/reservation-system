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
        // チェックリストページのボンタンを押すだけでカテゴリーが自動で決定されるものは is_auto_check = true
        // 管理者ユーザが自らメンテナンスカテゴリーを選択するものは is_auto_check = false としている
        MaintenanceCategory::insert([
            [
                'id' => 1,
                'name' => 'ノズル交換',
                'is_auto_check' => true,
            ],
            [
                'id' => 2,
                'name' => '定期点検',
                'is_auto_check' => true,
            ],
            [
                'id' => 3,
                'name' => '部品交換',
                'is_auto_check' => false,
            ],
            [
                'id' => 4,
                'name' => '修理',
                'is_auto_check' => false,
            ],
            [
                'id' => 5,
                'name' => 'その他',
                'is_auto_check' => false,
            ],
        ]);
    }
}
