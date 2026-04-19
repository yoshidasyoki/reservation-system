<?php

namespace Tests\Feature\Login;

use App\Models\User;

use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */

    // 未ログイン状態ではパスワード再設定ページへアクセスできることを確認
    public function test_guest_user_can_access_password_reset_page(): void
    {
        $response = $this->get(route('login.reset'));
        $response->assertStatus(200);
    }

    // ログイン時にはパスワードが再設定ページにはアクセスできないことを確認
    public function test_authenticated_user_cannot_access_password_reset_page(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);
        $response = $this->get(route('login.reset'));

        $response->assertRedirect(route('home'));
    }

    // パスワードの再発行処理が正常に行われることを確認
    public function test_success_reset_password(): void
    {
        $user = $this->createUser();
        $tempPass = $this->generateTempPass($user);

        $newPassword = 'newpassword';
        $response = $this->patch(route('login.regenerate', ['resource' => 'password-reset']), [
            'email' => $user->email,
            'temp_pass' => $tempPass,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ]);

        $userInfo = User::where('email', $user->email)->first();

        // 仮パスワードは破棄されていることを確認
        $this->assertNull($userInfo->temp_pass);

        // パスワードが再設定されていることを確認
        $this->assertTrue(Hash::check($newPassword, $userInfo->password));

        $response->assertRedirect(route('login'));

        // 再設定したパスワードでログインできることを確認
        $response = $this->post(route('login.auth'), [
            'email' => $userInfo->email,
            'password' => $newPassword,
        ]);
        $this->assertAuthenticatedAs($userInfo);
    }

    // パスワード再発行処理でメールアドレスの照合に失敗した場合は処理が通らないことを確認
    public function test_cannot_reset_password_because_of_unmatched_email(): void
    {
        $user = $this->createUser();
        $tempPass = $this->generateTempPass($user);

        $response = $this->patch(route('login.regenerate', ['resource' => 'password-reset']), [
            'email' => 'unmatched@email',
            'temp_pass' => $tempPass,
            'password' => 'newpassword',
            'password_confirmation' => 'newpassword',
        ]);

        $response->assertRedirect(route('login.reset'));

        // 仮パスワードは破棄されていない（＝処理が進んでいない）ことを確認
        $userInfo = User::where('email', $user->email)->first();
        $this->assertTrue(Hash::check($tempPass, $userInfo->temp_pass));
    }

    // パスワード再発行処理で仮パスワードの照合に失敗した場合には処理は通らないことを確認
    public function test_cannot_reset_password_because_of_unmatched_temporary_password(): void
    {
        $user = $this->createUser();
        $tempPass = $this->generateTempPass($user);

        $invalidTempPass = 'invalidTempPass';
        $response = $this->patch(route('login.regenerate', ['resource' => 'password-reset']), [
            'email' => $user->email,
            'temp_pass' => $invalidTempPass,
            'password' => 'newpassword',
            'password_confirmation' => 'newpassword',
        ]);

        $response->assertRedirect(route('login.reset'));

        // 仮パスワードが保持され続けている（＝処理が進んでいない）ことを確認
        $userInfo = User::where('email', $user->email)->first();
        $this->assertTrue(Hash::check($tempPass, $userInfo->temp_pass));
    }

    // 仮パスワードの発行を受けた状態で、通常のパスワードでログインすると仮パスワードは破棄されることを確認
    public function test_remove_temporary_password_when_use_usual_password(): void
    {
        $user = $this->createUser();
        $tempPass = $this->generateTempPass($user);

        $response = $this->post(route('login.auth'), [
            'email' => $user->email,
            'password' => $this::TEST_USER['password'],
        ]);

        $response->assertRedirect(route('home'));

        // 仮パスワードが破棄されていることを確認
        $userInfo = User::where('email', $user->email)->first();
        $this->assertNull($userInfo->temp_pass);
    }

    // ---- 以下はテストで共通使用するプロパティやメソッドを定義したもの ----
    private const TEST_USER = [
        'name' => 'testuser',
        'email' => 'testuser@mail',
        'password' => 'password',
        'group' => 'テスト課',
    ];

    private function generateTempPass(User $user): string
    {
        $tempPass = 'tempPass';
        $user->update(['temp_pass' => Hash::make($tempPass)]);
        return $tempPass;
    }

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
