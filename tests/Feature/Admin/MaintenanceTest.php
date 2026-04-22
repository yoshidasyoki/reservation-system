<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Reservation;
use App\Models\MaintenanceRecode;
use Database\Seeders\MaintenanceCategorySeeder;

use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class MaintenanceTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */

    // 一般ユーザはメンテナンス管理ページへアクセスできないことを確認
    public function test_user_cannot_access_maintenance_page(): void
    {
        $user = $this->createUser(self::USER);
        $this->actingAs($user);
        $this->createMainenanceCategoryTable();
        $maitenance = $this->setMaintenanceRecode($user->id);

        // メンテナンスのチェックリストへアクセスできないことを確認
        $response = $this->get(route('admin.maintenance.checklist'));
        $response->assertStatus(403);

        // メンテナンス登録ページへアクセスできないことを確認
        $response = $this->get(route('admin.maintenance.create'));
        $response->assertStatus(403);

        // メンテナンス履歴ページへアクセスできないことを確認
        $response = $this->get(route('admin.maintenance.index'));
        $response->assertStatus(403);

        // メンテナンス編集ページへアクセスできないことを確認
        $response = $this->get(route('admin.maintenance.edit', $maitenance->id));
        $response->assertStatus(403);
    }

    // 管理者ユーザはメンテナンス管理ページへアクセスできることを確認
    public function test_admin_can_access_maintenance_page(): void
    {
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);
        $this->createMainenanceCategoryTable();
        $maintenance = $this->setMaintenanceRecode($admin->id);

        // メンテナンスのチェックリストへアクセスできることを確認
        $response = $this->get(route('admin.maintenance.checklist'));
        $response->assertStatus(200);

        // メンテナンス登録ページへアクセスできることを確認
        $response = $this->get(route('admin.maintenance.create'));
        $response->assertStatus(200);

        // メンテナンス履歴ページへアクセスできることを確認
        $response = $this->get(route('admin.maintenance.index'));
        $response->assertStatus(200);

        // メンテナンス編集ページへアクセスできることを確認
        $response = $this->get(route('admin.maintenance.edit', $maintenance->id));
        $response->assertStatus(200);
    }

    // 一般ユーザはノズル交換の記録を行えないことを確認
    public function test_user_cannot_recode_nozzle_replacement(): void
    {
        $this->createMainenanceCategoryTable();
        $user = $this->createUser(self::USER);
        $this->actingAs($user);

        $response = $this->post(route('admin.maintenance.checklist.store', ['resource' => 'nozzle-replace']));
        $response->assertStatus(403);
        $this->assertDatabaseMissing('maintenance_recodes', [
            'title' => 'ノズル交換',
            'maintenance_category_id' => 1,
        ]);
    }

    // 管理者ユーザはノズル交換の記録を行えることを確認
    public function test_admin_can_recode_nozzle_replacement(): void
    {
        $this->createMainenanceCategoryTable();
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);

        $response = $this->post(route('admin.maintenance.checklist.store', ['resource' => 'nozzle-replace']));
        $response->assertRedirect(route('admin.maintenance.checklist'));
        $this->assertDatabaseHas('maintenance_recodes', [
            'title' => 'ノズル交換',
            'maintenance_category_id' => 1,
        ]);
    }

    // 一般ユーザは1ヶ月点検の記録を行えないことを確認
    public function test_user_cannot_recode_regular_check(): void
    {
        $this->createMainenanceCategoryTable();
        $user = $this->createUser(self::USER);
        $this->actingAs($user);

        $response = $this->post(route('admin.maintenance.checklist.store', ['resource' => 'regular-check']));
        $response->assertStatus(403);
        $this->assertDatabaseMissing('maintenance_recodes', [
            'title' => '1ヶ月定期点検',
            'maintenance_category_id' => 2,
        ]);
    }

    // 管理者ユーザは1ヶ月点検の記録を行えることを確認
    public function test_admin_can_recode_regular_check(): void
    {
        $this->createMainenanceCategoryTable();
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);

        $response = $this->post(route('admin.maintenance.checklist.store', ['resource' => 'regular-check']));
        $response->assertRedirect(route('admin.maintenance.checklist'));
        $this->assertDatabaseHas('maintenance_recodes', [
            'title' => '1ヶ月定期点検',
            'maintenance_category_id' => 2,
        ]);
    }

    // 一般ユーザはメンテナンス記録を行えないことを確認
    public function test_user_cannot_recode_maintenance(): void
    {
        $this->createMainenanceCategoryTable();
        $user = $this->createUser(self::USER);
        $this->actingAs($user);

        $response = $this->post(route('admin.maintenance.store', $this->createMaintenanceRequestArray($user->id)));
        $response->assertStatus(403);
        $this->assertDatabaseMissing('maintenance_recodes', $this->createMaintenanceRequestArray($user->id));
    }

    // 管理者ユーザはメンテナンス記録を新規に登録できることを確認
    public function test_admin_can_recode_maintenance(): void
    {
        $this->createMainenanceCategoryTable();
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);

        $newMaintenance = $this->createMaintenanceRequestArray($admin->id);
        $response = $this->post(route('admin.maintenance.store', $newMaintenance));
        $response->assertRedirect(route('admin.maintenance.checklist'));
        $this->assertDatabaseHas('maintenance_recodes', $newMaintenance);
    }

    // 一般ユーザはメンテナンス記録の編集は行えないことを確認
    public function test_user_cannot_update_maintenance_recode(): void
    {
        $this->createMainenanceCategoryTable();
        $user = $this->createUser(self::USER);
        $this->actingAs($user);
        $maintenance = $this->setMaintenanceRecode($user->id);

        $updateMaintenance = $this->createMaintenanceRequestArray($user->id, [
            'title' => '変更テスト',
            'maintenance_category_id' => 4,
            'maintenance_date' => now()->subDay()->format('Y-m-d'),
        ]);

        $response = $this->put(route('admin.maintenance.update', $maintenance->id), $updateMaintenance);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('maintenance_recodes', $updateMaintenance);
    }

    // 管理者ユーザはメンテナンス記録の編集を行えることを確認
    public function test_admin_can_update_maintenance_recode(): void
    {
        $this->createMainenanceCategoryTable();
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);
        $maintenance = $this->setMaintenanceRecode($admin->id);

        $updateMaintenance = $this->createMaintenanceRequestArray($admin->id, [
            'title' => '変更テスト',
            'maintenance_category_id' => 4,
            'maintenance_date' => now()->subDay()->format('Y-m-d'),
        ]);

        $response = $this->put(route('admin.maintenance.update', $maintenance->id), $updateMaintenance);

        $response->assertRedirect(route('admin.maintenance.index'));
        $this->assertDatabaseHas('maintenance_recodes', $updateMaintenance);
    }

    // 一般ユーザはメンテナンス記録を削除できないことを確認
    public function test_user_cannot_remove_maintenance_recode(): void
    {
        $this->createMainenanceCategoryTable();
        $user = $this->createUser(self::USER);
        $this->actingAs($user);
        $maintenance = $this->setMaintenanceRecode($user->id);

        $response = $this->delete(route('admin.maintenance.destroy', $maintenance->id));
        $response->assertStatus(403);
        $this->assertDatabaseHas('maintenance_recodes', ['id' => $maintenance->id]);
    }

    // 管理者ユーザはメンテナンス記録を削除できることを確認
    public function test_admin_can_remove_maintenance_recode(): void
    {
        $this->createMainenanceCategoryTable();
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);
        $maintenance = $this->setMaintenanceRecode($admin->id);

        $response = $this->delete(route('admin.maintenance.destroy', $maintenance->id));
        $response->assertRedirect(route('admin.maintenance.index'));
        $this->assertSoftDeleted('maintenance_recodes', ['id' => $maintenance->id]);
    }

    // ---- マスターユーザの動作テスト ----
    // マスターユーザはノズル交換の記録を行えないことを確認
    public function test_master_cannot_recode_nozzle_replacement(): void
    {
        $this->createMainenanceCategoryTable();
        $master = $this->createUser(self::MASTER);
        $this->actingAs($master);

        $response = $this->post(route('admin.maintenance.checklist.store', ['resource' => 'nozzle-replace']));
        $response->assertStatus(403);
        $this->assertDatabaseMissing('maintenance_recodes', [
            'title' => 'ノズル交換',
            'maintenance_category_id' => 1,
        ]);
    }

    // マスターユーザは1ヶ月点検の記録を行えないことを確認
    public function test_master_cannot_recode_regular_check(): void
    {
        $this->createMainenanceCategoryTable();
        $master = $this->createUser(self::MASTER);
        $this->actingAs($master);

        $response = $this->post(route('admin.maintenance.checklist.store', ['resource' => 'regular-check']));
        $response->assertStatus(403);
        $this->assertDatabaseMissing('maintenance_recodes', [
            'title' => '1ヶ月定期点検',
            'maintenance_category_id' => 2,
        ]);
    }

    // マスターユーザはメンテナンス記録を行えないことを確認
    public function test_master_cannot_recode_maintenance(): void
    {
        $this->createMainenanceCategoryTable();
        $master = $this->createUser(self::MASTER);
        $this->actingAs($master);

        $response = $this->post(route('admin.maintenance.store', $this->createMaintenanceRequestArray($master->id)));
        $response->assertStatus(403);
        $this->assertDatabaseMissing('maintenance_recodes', $this->createMaintenanceRequestArray($master->id));
    }

    // マスターユーザはメンテナンス記録の編集は行えないことを確認
    public function test_master_cannot_update_maintenance_recode(): void
    {
        $this->createMainenanceCategoryTable();
        $master = $this->createUser(self::MASTER);
        $this->actingAs($master);
        $maintenance = $this->setMaintenanceRecode($master->id);

        $updateMaintenance = $this->createMaintenanceRequestArray($master->id, [
            'title' => '変更テスト',
            'maintenance_category_id' => 4,
            'maintenance_date' => now()->subDay()->format('Y-m-d'),
        ]);

        $response = $this->put(route('admin.maintenance.update', $maintenance->id), $updateMaintenance);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('maintenance_recodes', $updateMaintenance);
    }

    // マスターユーザはメンテナンス記録を削除できないことを確認
    public function test_master_cannot_remove_maintenance_recode(): void
    {
        $this->createMainenanceCategoryTable();
        $master = $this->createUser(self::USER);
        $this->actingAs($master);
        $maintenance = $this->setMaintenanceRecode($master->id);

        $response = $this->delete(route('admin.maintenance.destroy', $maintenance->id));
        $response->assertStatus(403);
        $this->assertDatabaseHas('maintenance_recodes', ['id' => $maintenance->id]);
    }

    // ---- 以下はテストで共通使用するプロパティやメソッドを定義したもの ----
    private const USER = [
        'name' => 'user',
        'email' => 'user@mail',
        'password' => 'userpassword',
        'role' => 'user',
        'group' => 'テスト課',
    ];

    private const ADMIN = [
        'name' => 'admin',
        'email' => 'admin@mail',
        'password' => 'adminpassword',
        'role' => 'admin',
        'group' => 'テスト課',
    ];

    private const MASTER = [
        'name' => 'masteruser',
        'email' => 'masteruser@mail',
        'password' => 'masterpassword',
        'role' => 'master',
        'group' => 'masteruser',
    ];

    private function createUser(array $userData): User
    {
        return User::create([
            'name' => $userData['name'],
            'email' => $userData['email'],
            'password' => Hash::make($userData['password']),
            'role' => $userData['role'],
            'group' => $userData['group'],
        ]);
    }

    // テストDBにメンテナンスデータを登録するメソッド
    private function setMaintenanceRecode(int $userId, array $option = []): MaintenanceRecode
    {
        $default = [
            'user_id' => $userId,
            'maintenance_category_id' => 1,  // ノズル交換
            'title' => 'test',
            'maintenance_date' => now(),
        ];

        $params = array_merge($default, $option);
        return MaintenanceRecode::create($params);
    }

    // メンテナンス登録用のリクエストを疑似的に作成するメソッド
    public function createMaintenanceRequestArray(int $userId, array $option = []): array
    {
        $default = [
            'user_id' => $userId,
            'title' => 'ソケット交換',
            'maintenance_category_id' => '3',
            'maintenance_date' => now()->format('Y-m-d'),
        ];
        $params = array_merge($default, $option);

        return $params;
    }

    // メンテナンス処理時にmaintenance_categoriesテーブルが必要となるのでその作成用のメソッド
    private function createMainenanceCategoryTable(): void
    {
        $maintenanceCategorySeeder = new MaintenanceCategorySeeder();
        $maintenanceCategorySeeder->run();
    }
}
