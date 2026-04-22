<?php

namespace Tests\Feature\User;

use App\Models\User;

use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CreateTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */

    // ---- 未ログイン状態の動作テスト ----
    // 未ログイン状態ではユーザー登録ページへアクセスできることを確認
    public function test_guest_user_can_access_create_user_page(): void
    {
        $response = $this->get(route('user.create'));
        $response->assertStatus(200);
    }

    // ユーザー登録処理が正常に行われることを確認
    public function test_create_new_user(): void
    {
        $request = $this->createRequest(self::USER);
        $response = $this->post(route('user.store'), $request);

        $response->assertRedirect(route('login'));
        $this->checkHasCreatedUser($request);
    }

    // メールアドレスが重複した場合は登録できないことを確認
    public function text_cannot_create_new_user_when_overlapping_email()
    {
        $this->post(route('user.store'), $this->createRequest(self::USER));

        $overlappingEmailUserRequest = $this->createRequest(self::OVERLAPPING_EMAIL_USER);
        $response = $this->post(route('user.store'), $overlappingEmailUserRequest);
        $response->assertRedirect(route('user.create'));
        $this->chechHasNotCreatedUser($overlappingEmailUserRequest);
    }

    // ---- ログイン状態の動作テスト ----
    // ログイン時にはユーザー登録ページへアクセスできないことを確認
    public function test_authenticated_user_cannot_access_create_user_page(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);
        $response = $this->get(route('user.create'));
        $response->assertRedirect(route('home'));
    }

    // ---- 以下はテストで共通使用するプロパティやメソッドを定義したもの ----
    private const USER = [
        'name' => 'testuser',
        'email' => 'testuser@mail',
        'password' => 'password',
        'role' => 'user',
        'group' => 'テスト課',
    ];

    private const OVERLAPPING_EMAIL_USER = [
        'name' => 'overlapping',
        'email' => 'testuser@mail',
        'password' => 'overlapping',
        'group' => '重複'
    ];

    // inputタグで入力される内容を疑似的に作成するメソッド
    private function createRequest(array $userInfo): array
    {
        return [
            'name' => $userInfo['name'],
            'email' => $userInfo['email'],
            'password' => $userInfo['password'],
            'password_confirmation' => $userInfo['password'],
            'group' => $userInfo['group'],
        ];
    }

    private function createUser(): User
    {
        return User::create([
            'name' => $this::USER['name'],
            'email' => $this::USER['email'],
            'password' => Hash::make($this::USER['password']),
            'role' => $this::USER['role'],
            'group' => $this::USER['group'],
        ]);
    }

    // ユーザが正常に作られているかを確認するメソッド
    private function checkHasCreatedUser(array $request)
    {
        $this->assertDatabaseHas('users', [
            'name' => $request['name'],
            'email' => $request['email'],
            'group' => $request['group'],
        ]);

        $result = User::where('name', $request['name'])
            ->where('email', $request['email'])
            ->first();

        $this->assertTrue(Hash::check($request['password'], $result->password));
    }

    private function chechHasNotCreatedUser(array $request)
    {
        $this->assertDatabaseMissing('users', [
            'name' => $request['name'],
            'email' => $request['email'],
            'group' => $request['group'],
        ]);

        $result = User::where('name', $request['name'])
            ->where('email', $request['email'])
            ->first();

        $this->assertFalse(Hash::check($request['password'], $result->password));
    }
}
