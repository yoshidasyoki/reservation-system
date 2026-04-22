<?php

namespace Tests\Feature\User;

use App\Models\User;

use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UpdateTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */

    // ---- 認可処理（本人か他人かで動作が変わるかをテスト）----
    // ログインユーザ本人のユーザ情報にのみアクセスできることを確認
    public function test_only_my_account_can_access_user_infomation_page(): void
    {
        $myUser = $this->createUser(self::MY_USER);

        // ログインしていない状態ではユーザ情報にアクセスできないことを確認
        $response = $this->get(route('user.show', $myUser->id));
        $response->assertRedirect(route('login'));

        // 自分のユーザ情報にはアクセスできることを確認
        $this->actingAs($myUser);
        $response = $this->get(route('user.show', $myUser->id));
        $response->assertStatus(200);

        // 他のユーザ情報にはアクセスできないことを確認
        $otherUser = $this->createUser(self::OTHER_USER);
        $response = $this->get(route('user.show', $otherUser->id));
        $response->assertStatus(403);
    }

    // クエリパラメータが「personal-info, email, password」のときのみ各編集ページへアクセスできることを確認
    public function test_access_edit_page_when_use_only_allowed_query_parameters(): void
    {
        $user = $this->createUser(self::MY_USER);
        $this->actingAs($user);

        // クエリパラメータが「personal-info, email, password」のときのみ各編集ページへアクセスできることを確認
        $response = $this->get(route('user.edit', ['user' => $user->id, 'resource' => 'personal-info']));
        $response->assertStatus(200);
        $response = $this->get(route('user.edit', ['user' => $user->id, 'resource' => 'email']));
        $response->assertStatus(200);
        $response = $this->get(route('user.edit', ['user' => $user->id, 'resource' => 'password']));
        $response->assertStatus(200);
        $response = $this->get(route('user.edit', ['user' => $user->id, 'resource' => 'invalid-resource']));
        $response->assertStatus(404);
    }

    // ログインユーザ本人の名前と部署名を変更できることを確認
    public function test_my_account_can_edit_from_personal_info_edit_page(): void
    {
        $myUser = $this->createUser(self::MY_USER);
        $this->actingAs($myUser);

        // 編集ページへアクセスできることを確認
        $response = $this->get(route('user.edit', ['user' => $myUser->id, 'resource' => 'personal-info']));
        $response->assertStatus(200);

        // 名前と部署名の変更処理が正常に行われることを確認
        $newName = 'updatedname';
        $newGroup = '更新後の部署';
        $response = $this->patch(route('user.update', ['user' => $myUser->id, 'resource' => 'personal-info']), [
            'name' => $newName,
            'group' => $newGroup,
        ]);

        $response->assertRedirect(route('user.show', $myUser->id));
        $result = User::find($myUser->id);
        $this->assertEquals($newName, $result->name);
        $this->assertEquals($newGroup, $result->group);
    }

    // 他人ユーザの名前・部署名は変更できないことを確認
    public function test_other_user_cannot_edit_from_personal_info_edit_page(): void
    {
        $myUser = $this->createUser(self::MY_USER);
        $otherUser = $this->createUser(self::OTHER_USER);
        $this->actingAs($myUser);

        // 編集ページへアクセスできないことを確認
        $response = $this->get(route('user.edit', ['user' => $otherUser->id, 'resource' => 'personal-info']));
        $response->assertStatus(403);

        // 名前と部署名の変更処理に失敗していることを確認
        $response = $this->patch(route('user.update', ['user' => $otherUser->id, 'resource' => 'personal-info']), [
            'name' => '他人ユーザ',
            'group' => '他人の部署',
        ]);
        $response->assertStatus(403);
        $updatedOtherUser = User::find($otherUser->id);
        $this->assertEquals(self::OTHER_USER['name'], $updatedOtherUser->name); // 名前が更新されていないことを確認
        $this->assertEquals(self::OTHER_USER['group'], $updatedOtherUser->group); // 部署名が更新されていないことを確認
    }

    // ログインユーザ本人のメールアドレスを変更できることを確認
    public function test_my_account_can_edit_from_email_edit_page(): void
    {
        $user = $this->createUser(self::MY_USER);
        $this->actingAs($user);

        // 編集ページへアクセスできることを確認
        $response = $this->get(route('user.edit', ['user' => $user->id, 'resource' => 'email']));
        $response->assertStatus(200);

        // 入力に誤りがある場合はエラーになることを確認
        $newEmail = 'updatedemail@mail';
        $response = $this->patch(route('user.update', ['user' => $user->id, 'resource' => 'email']), [
            'email' => $newEmail,
            'password' => 'falsepassword',  // パスワードが誤っている場合
        ]);
        $result = User::find($user->id);
        $this->assertNotEquals($newEmail, $result->email);  // 更新されていないことを確認

        // 入力に問題がなければ更新処理が正常に行われることを確認
        $response = $this->patch(route('user.update', ['user' => $user->id, 'resource' => 'email']), [
            'email' => $newEmail,
            'password' => self::MY_USER['password'],
        ]);
        $response->assertRedirect(route('user.show', $user->id));
        $result = User::find($user->id);
        $this->assertEquals($newEmail, $result->email);  // メールアドレスの更新を確認
    }

    // 他人のメールアドレスは変更できないことを確認
    public function test_other_user_cannot_edit_from_email_edit_pate(): void
    {
        $myUser = $this->createUser(self::MY_USER);
        $otherUser = $this->createUser(self::OTHER_USER);
        $this->actingAs($myUser);

        // 編集ページへアクセスできないことを確認
        $response = $this->get(route('user.edit', ['user' => $otherUser->id, 'resource' => 'email']));
        $response->assertStatus(403);

        // 他人のメールアドレスは変更できないことを確認
        $response = $this->patch(route('user.update', ['user' => $otherUser->id, 'resource' => 'email']), [
            'email' => 'otherupdatedemail@mail',
            'password' => self::OTHER_USER['password'],
        ]);
        $response->assertStatus(403);   // 処理が拒否されることを確認
        $updatedOtherUser = User::find($otherUser->id);
        $this->assertEquals(self::OTHER_USER['email'], $updatedOtherUser->email);  // メールアドレスが更新されていないことを確認
    }

    // ログインユーザ本人のパスワードを変更できることを確認
    public function test_my_account_can_edit_from_password_edit_page(): void
    {
        $user = $this->createUser(self::MY_USER);
        $this->actingAs($user);

        // 編集ページへアクセスできることを確認
        $response = $this->get(route('user.edit', ['user' => $user->id, 'resource' => 'password']));
        $response->assertStatus(200);

        // 現在のパスワードが異なる場合はエラーになることを確認
        $currentPassword = self::MY_USER['password'];
        $newPassword = 'updatedpassword';
        $response = $this->patch(route('user.update', ['user' => $user->id, 'resource' => 'password']), [
            'current_password' => 'failurepassword',  // 誤ったパスワードを入力
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ]);
        $result = User::find($user->id);
        $this->assertTrue(Hash::check($currentPassword, $result->password));  // パスワードが更新されていないことを確認

        // 入力が正しい場合は更新処理が正常に行われることを確認
        $response = $this->patch(route('user.update', ['user' => $user->id, 'resource' => 'password']), [
            'current_password' => $currentPassword,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ]);
        $response->assertRedirect(route('user.show', $user->id));
        $result = User::find($user->id);
        $this->assertTrue(Hash::check($newPassword, $result->password));  // パスワードの更新を確認
    }

    // 他人のパスワードは変更できないことを確認
    public function test_other_user_cannot_edit_from_password_edit_page(): void
    {
        $myUser = $this->createUser(self::MY_USER);
        $otherUser = $this->createUser(self::OTHER_USER);
        $this->actingAs($myUser);

        // 編集ページへアクセスできないことを確認
        $response = $this->get(route('user.edit', ['user' => $otherUser->id, 'resource' => 'password']));
        $response->assertStatus(403);

        // 他人のパスワードは変更できないことを確認
        $response = $this->patch(route('user.update', ['user' => $otherUser->id, 'resource' => 'password']), [
            'current_password' => self::OTHER_USER['password'],
            'password' => 'otherupdatedpassword',
            'password_confirmation' => 'otherupdatedpassword',
        ]);
        $response->assertStatus(403);   // 処理が拒否されることを確認
        $updatedOtherUser = User::find($otherUser->id);
        $this->assertTrue(Hash::check(self::OTHER_USER['password'], $updatedOtherUser->password));  // パスワードが更新されていないことを確認
    }

    // ---- マスターユーザの動作テスト ----
    // マスターユーザのユーザ情報は変更できないことを確認
    public function test_master_cannot_edit_personal_info(): void
    {
        $master = $this->createUser(self::MASTER);
        $this->actingAs($master);

        $response = $this->patch(route('user.update', ['user' => $master->id, 'resource' => 'personal-info']), [
            'name' => 'invaliduser',
            'group' => 'invalid',
        ]);
        $response->assertStatus(403);
        $this->assertEquals(self::MASTER['name'], $master->name); // 名前が更新されていないことを確認
        $this->assertEquals(self::MASTER['group'], $master->group); // 部署名が更新されていないことを確認
    }

    // メールアドレス情報を変更できないことを確認
    public function test_master_cannot_edit_email(): void
    {
        $master = $this->createUser(self::MASTER);
        $this->actingAs($master);

        $response = $this->patch(route('user.update', ['user' => $master->id, 'resource' => 'email']), [
            'email' => 'invalid@mail',
            'password' => 'invalidpassword',
        ]);
        $response->assertStatus(403);   // 処理が拒否されることを確認
        $this->assertEquals(self::MASTER['email'], $master->email);  // メールアドレスが更新されていないことを確認
    }

    // パスワードを変更できないことを確認
    public function test_master_cannot_edit_password(): void
    {
        $master = $this->createUser(self::MASTER);
        $this->actingAs($master);

        $response = $this->patch(route('user.update', ['user' => $master->id, 'resource' => 'password']), [
            'current_password' => self::MASTER['password'],
            'password' => 'invalidpassword',
            'password_confirmation' => 'invalidpassword',
        ]);
        $response->assertStatus(403);   // 処理が拒否されることを確認
        $this->assertTrue(Hash::check(self::MASTER['password'], $master->password));  // パスワードが更新されていないことを確認
    }

    // ---- 以下はテストで共通使用するプロパティやメソッドを定義したもの ----
    private const MY_USER = [
        'name' => 'myuser',
        'email' => 'myuser@mail',
        'password' => 'mypassword',
        'role' => 'user',
        'group' => 'テスト課',
    ];

    private const OTHER_USER = [
        'name' => 'otheruser',
        'email' => 'otheruser@mail',
        'password' => 'otherpassword',
        'role' => 'user',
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
