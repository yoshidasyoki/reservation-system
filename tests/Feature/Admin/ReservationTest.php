<?php

namespace Tests\Feature\Admin;

use App\Models\Reservation;
use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */

    // ---- 管理者ユーザの動作テスト ----
    // 管理者は予約管理ページへアクセスできることを確認
    public function test_admin_can_access_admin_reservation(): void
    {
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);
        $reservation = $this->setReservationRecode($admin->id);

        // 管理者用予約一覧ページへアクセスできることを確認
        $response = $this->get(route('admin.reservation.index'));
        $response->assertStatus(200);

        // 承認ステータス編集ページへアクセスできることを確認
        $response = $this->get(route('admin.reservation.edit', $reservation->id));
        $response->assertStatus(200);
    }

    // 管理者は承認ステータスを変更できることを確認
    public function test_admin_can_set_reservation_approval_status(): void
    {
        $this->createSettingTable();
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);
        $reservation = $this->setReservationRecode($admin->id, ['status' => 'pending']);

        $response = $this->patch(route('admin.reservation.update', $reservation->id), [
            'start' => $reservation->start,
            'end' => $reservation->end,
            'status' => 'approved',
        ]);

        $response->assertRedirect(route('admin.reservation.index'));
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'approved',
        ]);
    }

    // 管理者は承認ステータスを変更するときに重複予約が存在する場合はエラーメッセージが表示されることを確認
    public function test_admin_cannot_set_reservation_approval_status_if_overlapping_reservation_exists(): void
    {
        $this->createSettingTable();
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);
        $rejectedReservation = $this->setReservationRecode($admin->id, ['status' => 'rejected']);
        $approvedReservation = $this->setReservationRecode($admin->id, ['status' => 'approved']);

        // 重複予約が存在する状態で承認ステータスを変更する
        $response = $this->patch(route('admin.reservation.update', $rejectedReservation->id), [
            'start' => $approvedReservation->start,
            'end' => $approvedReservation->end,
            'status' => 'approved',
        ]);

        $response->assertRedirect(route('admin.reservation.edit', $rejectedReservation->id));
        $this->assertDatabaseHas('reservations', [
            'id' => $rejectedReservation->id,
            'status' => 'rejected',
        ]);
    }

    // ---- 一般ユーザの動作テスト ----
    // 一般ユーザは予約管理ページへアクセスできないことを確認
    public function test_user_cannot_access_admin_reservation_page(): void
    {
        $user = $this->createUser(self::USER);
        $this->actingAs($user);
        $reservation = $this->setReservationRecode($user->id);

        // 管理者用予約一覧ページへアクセスできないことを確認
        $response = $this->get(route('admin.reservation.index'));
        $response->assertStatus(403);

        // 承認ステータス編集ページへアクセスできないことを確認
        $response = $this->get(route('admin.reservation.edit', $reservation->id));
        $response->assertStatus(403);
    }

    // 一般ユーザは承認ステータスを変更できないことを確認
    public function test_user_cannot_set_reservation_approval_status(): void
    {
        $this->createSettingTable();
        $user = $this->createUser(self::USER);
        $this->actingAs($user);
        $reservation = $this->setReservationRecode($user->id, ['status' => 'pending']);

        $response = $this->patch(route('admin.reservation.update', $reservation->id), [
            'status' => 'approved',
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'pending',
        ]);
    }

    // ---- マスターユーザの動作テスト ----
    // マスターユーザは承認ステータスを変更できないことを確認
    public function test_master_cannot_set_reservation_approval_status(): void
    {
        $this->createSettingTable();
        $master = $this->createUser(self::MASTER);
        $this->actingAs($master);
        $reservation = $this->setReservationRecode($master->id, ['status' => 'pending']);

        $response = $this->patch(route('admin.reservation.update', $reservation->id), [
            'status' => 'approved',
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'pending',
        ]);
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
        $settingSeeder = new SettingSeeder;
        $settingSeeder->run();
    }
}
