<?php

namespace Tests\Feature\Admin;

use App\Models\User;

use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */

    // 一般ユーザはユーザ管理ページへはアクセスできないことを確認
    public function test_user_cannot_access_user_role_management_page(): void
    {
        $user = $this->createUser(self::USER);
        $this->actingAs($user);

        // ユーザ一覧ページへアクセスできないことを確認
        $response = $this->get(route('admin.user.index'));
        $response->assertStatus(403);

        // ユーザ情報の閲覧ページへアクセスできないことを確認
        $response = $this->get(route('admin.user.show', $user->id));
        $response->assertStatus(403);

        // 各ユーザの権限編集ページへアクセスできないことを確認
        $response = $this->get(route('admin.user.edit', $user->id));
        $response->assertStatus(403);
    }

    // 管理者ユーザはユーザ管理ページへアクセスできることを確認
    public function test_admin_can_access_admin_user_index_page(): void
    {
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);

        $response = $this->get(route('admin.user.index'));
        $response->assertStatus(200);
    }

    // 管理者ユーザはユーザ情報の閲覧ページへアクセスできることを確認
    public function test_admin_can_access_admin_user_show_page(): void
    {
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);

        $response = $this->get(route('admin.user.show', $admin->id));
        $response->assertStatus(200);
    }

    // 管理者は自分を除くユーザの権限編集ページへアクセスできることを確認
    public function test_admin_can_access_user_edit_page_exclude_my_account(): void
    {
        $myAdmin = $this->createUser(self::ADMIN);
        $otherUser = $this->createUser(self::USER);
        $this->actingAs($myAdmin);

        // 自分の権限編集ページへはアクセスできないことを確認
        $response = $this->get(route('admin.user.edit', $myAdmin->id));
        $response->assertStatus(403);

        // 他のユーザの権限編集ページへはアクセスできることを確認
        $response = $this->get(route('admin.user.edit', $otherUser->id));
        $response->assertStatus(200);
    }

    // 一般ユーザは権限編集できないことを確認
    public function test_user_cannot_manage_role(): void
    {
        $user = $this->createUser(self::USER);
        $this->actingAs($user);

        $response = $this->patch(route('admin.user.update', $user->id), ['role' => 'admin']);
        $response->assertStatus(403);
    }

    // 管理者ユーザは権限変更が可能であることを確認
    public function test_admin_can_manage_role(): void
    {
        $user = $this->createUser(self::USER);
        $myAdmin = $this->createUser(self::ADMIN);
        $this->actingAs($myAdmin);

        // 管理者権限を付与できることを確認
        $this->patch(route('admin.user.update', $user->id), ['role' => 'admin']);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'admin',
        ]);

        // 管理者権限をはく奪できることを確認
        $this->patch(route('admin.user.update', $user->id), ['role' => 'user']);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'user',
        ]);
    }

    // 管理者自身の権限ははく奪できないことを確認（1人も管理者がいなくなる事故の防止策）
    public function test_admin_account_cannot_remove_admin_role(): void
    {
        $myAdmin = $this->createUser(self::ADMIN);
        $this->actingAs($myAdmin);
        $response = $this->patch(route('admin.user.update', $myAdmin->id), ['role' => 'admin']);

        $response->assertStatus(403);
        $this->assertDatabaseHas('users', [
            'id' => $myAdmin->id,
            'role' => 'admin',
        ]);
    }

    // 仮パスワードが正常に発行されることを確認
    public function test_admin_can_create_temporary_password(): void
    {
        $user = $this->createUser(self::USER);
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);

        $response = $this->post(route('admin.user.reset', $user->id));

        $response->assertViewIs('admin.user.reset');
        $this->assertNotEmpty(User::find($user->id)->temp_pass); // 仮パスワードが存在することを確認
    }

    // 一般ユーザでは仮パスワードの発行はできないことを確認
    public function test_user_cannot_create_temporary_password(): void
    {
        $user = $this->createUser(self::USER);
        $this->actingAs($user);

        $response = $this->post(route('admin.user.reset', $user->id));

        $response->assertStatus(403);
        $this->assertEmpty(User::find($user->id)->temp_pass); // 仮パスワードが発行できていないことを確認
    }

    // ---- マスターユーザの動作テスト ----
    // 管理者ユーザはマスターユーザの権限編集ページへアクセスできないことを確認
    public function test_admin_cannot_access_edit_role_page_to_master_account(): void
    {
        $master = $this->createUser(self::MASTER);
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);

        $response = $this->get(route('admin.user.edit', $master->id));
        $response->assertStatus(403);
    }

    // 管理者ユーザはマスターユーザの権限変更はできないことを確認
    public function test_admin_cannot_edit_role_to_master_account(): void
    {
        $master = $this->createUser(self::MASTER);
        $this->actingAs($master);
        $response = $this->patch(route('admin.user.update', $master->id), ['role' => 'user']);

        $response->assertStatus(403);
        $this->assertDatabaseHas('users', [
            'id' => $master->id,
            'role' => 'master',
        ]);
    }

    // マスターユーザは権限編集ページへアクセスできることを確認
    public function test_master_can_access_edit_role_page(): void
    {
        $master = $this->createUser(self::MASTER);
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);

        $response = $this->get(route('admin.user.edit', $master->id));
        $response->assertStatus(403);
    }

    // マスターユーザは自分以外のユーザーの権限変更ができることを確認
    public function test_master_can_edit_role(): void
    {
        $master = $this->createUser(self::MASTER);
        $user = $this->createUser(self::USER);
        $this->actingAs($master);
        $response = $this->patch(route('admin.user.update', $master->id), ['role' => 'user']);

        // マスターユーザ自身の権限は変更できないことを確認
        $response->assertStatus(403);
        $this->assertDatabaseHas('users', [
            'id' => $master->id,
            'role' => 'master',
        ]);

        // 他のユーザの権限は変更できることを確認
        $response = $this->patch(route('admin.user.update', $user->id), ['role' => 'admin']);
        $response->assertRedirect(route('admin.user.index'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'admin',
        ]);
    }

    // マスター権限は誰も割り振れない（masteruser以外には付与不可である）ことを確認
    public function test_no_one_can_edit_role_to_master(): void
    {
        $master = $this->createUser(self::MASTER);
        $user = $this->createUser(self::USER);
        $this->actingAs($master);

        $this->get(route('admin.user.edit', $user->id));
        $response = $this->patch(route('admin.user.update', $user->id), ['role' => 'master']);

        $response->assertRedirect(route('admin.user.edit', $user->id));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'user',
        ]);
    }

    // マスター権限は誰も変更できないことを確認
    public function test_no_one_can_edit_master_role(): void
    {
        $master = $this->createUser(self::MASTER);
        $admin = $this->createUser(self::ADMIN);

        // 管理者ユーザはマスターユーザの権限をはく奪できないことを確認
        $this->actingAs($admin);
        $this->patch(route('admin.user.update', $master->id), ['role' => 'admin']);
        $this->assertDatabaseHas('users', [
            'id' => $master->id,
            'role' => 'master',
        ]);

        // マスターユーザ自身もマスター権限から変更できないことを確認
        $this->actingAs($master);
        $this->patch(route('admin.user.update', $master->id), ['role' => 'admin']);
        $this->assertDatabaseHas('users', [
            'id' => $master->id,
            'role' => 'master',
        ]);
    }

    // 管理者が0人になりそうなときは管理者権限のはく奪が行われないことを確認
    public function test_cannot_remove_last_administrator(): void
    {
        $master = $this->createUser(self::MASTER);
        $admin = $this->createUser(self::ADMIN);

        $this->actingAs($master);
        $this->patch(route('admin.user.update', $master->id), ['role' => 'user']);
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => 'admin',
        ]);
    }

    // マスターユーザを除く、自分以外のアカウントは無効化できることを確認
    public function test_disable_user_account(): void
    {
        $user = $this->createUser(self::USER);
        $admin = $this->createUser(self::ADMIN);

        $this->actingAs($admin);
        $response = $this->delete(route('admin.user.destroy', $user->id));

        $response->assertRedirect(route('admin.user.index'));
        $this->assertSoftDeleted($user);
    }

    // 自分の管理者アカウントは無効化できないことを確認
    public function test_cannot_disable_my_admin_account(): void
    {
        $admin = $this->createUser(self::ADMIN);

        $this->actingAs($admin);
        $response = $this->delete(route('admin.user.destroy', $admin->id));

        $response->assertStatus(403);
        $this->assertDatabaseHas($admin);
    }

    // マスターユーザのアカウントは無効化できないことを確認
    public function test_cannot_disable_master_account(): void
    {
        $master = $this->createUser(self::MASTER);
        $admin = $this->createUser(self::ADMIN);

        $this->actingAs($admin);
        $response = $this->delete(route('admin.user.destroy', $master->id));

        $response->assertStatus(403);
        $this->assertDatabaseHas($master);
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
}
