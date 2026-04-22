<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Reservation;
use App\Models\Setting;
use Database\Seeders\SettingSeeder;

use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SettingTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */

    // 一般ユーザは管理者設定ページへアクセスできないことを確認
    public function test_user_cannot_access_admin_setting_page(): void
    {
        $this->createSettingTable();
        $user = $this->createUser(self::USER);
        $this->actingAs($user);

        // 設定閲覧ページへアクセスできないことを確認
        $response = $this->get(route('admin.setting.index'));
        $response->assertStatus(403);

        // 設定編集ページへアクセスできないことを確認
        $response = $this->get(route('admin.setting.edit'));
        $response->assertStatus(403);
    }

    // 管理者ユーザは管理者設定ページへアクセスできることを確認
    public function test_admin_can_access_admin_setting_page(): void
    {
        $this->createSettingTable();
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);

        // 設定閲覧ページへアクセスできることを確認
        $response = $this->get(route('admin.setting.index'));
        $response->assertStatus(200);

        // 設定編集ページへアクセスできることを確認
        $response = $this->get(route('admin.setting.edit'));
        $response->assertStatus(200);
    }

    // 一般ユーザは承認ステータスを変更できないことを確認
    public function test_user_cannot_edit_admin_setting(): void
    {
        $this->createSettingTable();
        $user = $this->createUser(self::USER);
        $this->actingAs($user);
        $setting = Setting::where('is_selected', true)->first();    // 初期設定ではすべて承認制(approval_condition = all_approval)

        $response = $this->post(route('admin.setting.update', $setting->id), ['is_auto_approval' => '1']);
        $response->assertStatus(403);

        $updateSetting = Setting::where('is_selected', true)->first();
        $this->assertEquals($updateSetting->approval_condition, 'all_approval');
    }

    // 承認ステータスを自動承認に変更できることを確認
    public function test_admin_can_edit_admin_settting_to_auto(): void
    {
        $this->createSettingTable();
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);
        $setting = Setting::where('is_selected', true)->first();    // 初期設定ではすべて承認制

        $response = $this->post(route('admin.setting.update', $setting->id), ['is_auto_approval' => '1']);
        $response->assertRedirect(route('admin.setting.index'));

        $updateSetting = Setting::where('is_selected', true)->first();
        $this->assertEquals($updateSetting->approval_condition, 'auto');
    }

    // 承認ステータスを条件付き自動承認に変更できることを確認
    public function test_admin_can_edit_admin_settting_to_semi_approval(): void
    {
        $this->createSettingTable();
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);
        $setting = Setting::where('is_selected', true)->first();    // 初期設定では完全承認制

        $response = $this->post(route('admin.setting.update', $setting->id), [
            'is_auto_approval' => '0',
            'approval_condition' => 'semi_approval',
            'approval_threshold_days' => 4,
        ]);
        $response->assertRedirect(route('admin.setting.index'));

        $updateSetting = Setting::where('is_selected', true)->first();
        $this->assertEquals($updateSetting->approval_condition, 'semi_approval');
    }

    // 承認ステータスを完全承認制に変更できることを確認
    public function test_admin_can_edit_admin_settting_to_all_approval(): void
    {
        $this->createSettingTable();
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);

        $firstSettingId = Setting::where('is_selected', true)->first()->id;  // 初期設定では完全承認制
        $this->post(route('admin.setting.update', $firstSettingId), ['is_auto_approval' => '1']);
        $this->assertEquals(Setting::where('is_selected', true)->first()->approval_condition, 'auto');

        // ※ settingsテーブル上の選択されているレコードidを更新しないとエラーになる
        // （アプリ上では設定編集ページアクセス時にidを自動で更新するのでこのテスト方法で問題なし）
        $secondSettingId = Setting::where('is_selected', true)->first()->id;
        $response = $this->post(route('admin.setting.update', $secondSettingId), [
            'is_auto_approval' => '0',
            'approval_condition' => 'all_approval',
        ]);
        $response->assertRedirect(route('admin.setting.index'));

        $updateSetting = Setting::where('is_selected', true)->first();
        $this->assertEquals($updateSetting->approval_condition, 'all_approval');
    }

    // ---- マスターユーザの動作テスト
    // 一般ユーザは承認ステータスを変更できないことを確認
    public function test_master_cannot_edit_admin_setting(): void
    {
        $this->createSettingTable();
        $master = $this->createUser(self::MASTER);
        $this->actingAs($master);
        $setting = Setting::where('is_selected', true)->first();    // 初期設定ではすべて承認制(approval_condition = all_approval)

        $response = $this->post(route('admin.setting.update', $setting->id), ['is_auto_approval' => '1']);
        $response->assertStatus(403);

        $updateSetting = Setting::where('is_selected', true)->first();
        $this->assertEquals($updateSetting->approval_condition, 'all_approval');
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
        'name' => 'myadmin',
        'email' => 'myadmin@mail',
        'password' => 'myadminpassword',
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

    private function createSettingTable(): void
    {
        $settingSeeder = new SettingSeeder();
        $settingSeeder->run();
    }
}
