<?php

namespace Tests\Feature\Login;

use App\Models\User;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */

    // 未ログイン状態ではログインページへアクセスできることを確認
    public function test_guest_user_can_access_login_page(): void
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
    }

    // ログイン認証が正常に行われることを確認
    public function test_success_login_authentication(): void
    {
        $user = $this->createUser();
        $response = $this->post(route('login'), [
            'email' => $this::TEST_USER['email'],
            'password' => $this::TEST_USER['password'],
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('success', 'ログインに成功しました');
        $this->assertAuthenticatedAs($user);
    }

    // メールアドレスが一致しない場合は認証されないことを確認
    public function test_authentication_failure_because_of_unmatched_email(): void
    {
        $this->createUser();
        $response = $this->post(route('login'), [
            'email' => 'invalid@email',
            'password' => $this::TEST_USER['email'],
        ]);

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    // パスワードが一致しない場合は認証されないことを確認
    public function test_authentication_failure_because_of_unmatched_password(): void
    {
        $this->createUser();
        $response = $this->post(route('login'), [
            'email' => $this::TEST_USER['email'],
            'password' => 'invalidpass',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    // ログアウトが正常に行われることを確認
    public function test_success_logout(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)->get(route('logout'));
        $response->assertSessionHas('success', 'ログアウトしました');
        $this->assertGuest();
    }

    // ログイン時にはログインページにはアクセスできないことを確認
    public function test_authenticated_user_cannot_access_login_page(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)->get(route('login'));
        $response->assertRedirect(route('home'));
    }

    // 無効化されたアカウントはログインできないことを確認
    public function test_disabled_account_cannot_login(): void
    {
        $user = $this->createUser();
        $user->delete();

        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => self::TEST_USER['password'],
        ]);

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    // ---- 以下はテストで共通使用するプロパティやメソッドを定義したもの ----
    private const TEST_USER = [
        'name' => 'testuser',
        'email' => 'testuser@mail',
        'password' => 'password',
        'group' => 'テスト課',
    ];

    private function createUser(): User
    {
        return User::create([
            'name' => $this::TEST_USER['name'],
            'email' => $this::TEST_USER['email'],
            'password' => Hash::make($this::TEST_USER['password']),
            'group' => $this::TEST_USER['group'],
        ]);
    }
}
