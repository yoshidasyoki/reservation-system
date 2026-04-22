<?php

namespace Tests\Feature\Reservation;

use App\Models\User;
use App\Models\Reservation;
use Database\Seeders\SettingSeeder;

use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CancelTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */

    // ---- 未ログイン状態での動作テスト ----
    // 未ログイン状態では予約の取り消しは行えないことを確認
    public function test_guest_user_cannot_cancel_reservation(): void
    {
        $user = $this->createUser(self::MY_USER);
        $reservation = $this->setReservationRecode($user->id);

        $response = $this->delete(route('reservation.destroy', $reservation->id));

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('reservations', ['id' => $reservation->id]);
    }

    // ---- ログイン状態での動作テスト ----
    // 予約者本人の予約を取り消しできることを確認
    public function test_my_account_can_cancel_reservation(): void
    {
        $user = $this->createUser(self::MY_USER);
        $this->actingAs($user);
        $reservation = $this->setReservationRecode($user->id);
        $res = Reservation::findOrfail($reservation->id);

        $response = $this->delete(route('reservation.destroy', $reservation->id));

        $response->assertRedirect(route('reservation.index'));
        $this->assertSoftDeleted('reservations', ['id' => $reservation->id]);
    }

    // 他人の予約は削除できないことを確認
    public function test_other_user_cannot_cancel_reservation(): void
    {
        $myUser = $this->createUser(self::MY_USER);
        $reservation = $this->setReservationRecode($myUser->id);

        $otherUser = $this->createUser(self::OTHER_USER);
        $this->actingAs($otherUser);
        $response = $this->delete(route('reservation.destroy', $reservation->id));

        $response->assertStatus(403);
        $this->assertDatabaseHas('reservations', ['id' => $reservation->id]);
    }

    // マスターユーザは予約の取消しは行えないことを確認
    public function test_master_cannot_cancel_reservation(): void
    {
        $master = $this->createUser(self::MASTER);
        $this->actingAs($master);
        $reservation = $this->setReservationRecode($master->id);

        $this->actingAs($master);
        $response = $this->delete(route('reservation.destroy', $reservation->id));

        $response->assertStatus(403);
        $this->assertDatabaseHas('reservations', ['id' => $reservation->id]);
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

    // テストDBに予約データを登録するメソッド
    private function setReservationRecode(int $userId, array $option = []): Reservation
    {
        $default = [
            'user_id' => $userId,
            'title' => 'test',
            'start' => now(),
            'end' => now()->addDay(),
            'is_maintenance' => false,
            'run_time' => 240,
            'status' => 'pending',
        ];

        $params = array_merge($default, $option);
        return Reservation::create($params);
    }

    // 予約処理時にsettingsテーブルが必要となるのでその作成用のメソッド
    private function createSettingTable(): void
    {
        $settingSeeder = new SettingSeeder();
        $settingSeeder->run();
    }
}
