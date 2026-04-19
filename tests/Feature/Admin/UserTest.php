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

        $response = $this->patch(route('admin.user.update', $user->id), ['role' => 'master']);
        $response->assertStatus(403);
    }

    // 管理者ユーザは権限変更が可能であることを確認
    public function test_admin_can_manage_role(): void
    {
        $user = $this->createUser(self::USER);
        $myAdmin = $this->createUser(self::ADMIN);
        $this->actingAs($myAdmin);

        // 管理者権限を付与できることを確認
        $this->patch(route('admin.user.update', $user->id), ['role' => 'master']);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'master',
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
        $response = $this->patch(route('admin.user.update', $myAdmin->id), ['role' => 'master']);

        $response->assertStatus(403);
        $this->assertDatabaseHas('users', [
            'id' => $myAdmin->id,
            'role' => 'master',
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
        'role' => 'master',
        'group' => 'テスト課',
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
