<?php

namespace Tests\Feature\Reservation;

use App\Models\User;
use Database\Seeders\SettingSeeder;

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
    // 未ログイン状態であれば予約ページにアクセスできないことを確認
    public function test_guest_user_cannot_access_create_reservation_page(): void
    {
        $response = $this->get(route('reservation.create'));
        $response->assertRedirect(route('login'));
    }

    // 未ログイン状態では予約できないことを確認
    public function test_guest_user_cannot_create_reservation(): void
    {
        $this->createSettingTable();
        $user = $this->createUser(self::USER);

        $reservation = $this->createReservationArray($user);
        $response = $this->post(route('reservation.store'), $reservation['request']);
        $response->assertRedirect(route('login'));

        $this->assertDatabaseMissing('reservations', $reservation['expectedResults']);
    }

    // ---- ログイン状態の動作テスト ----
    // ログイン状態であれば予約登録ページにアクセスできることを確認
    public function test_authenticated_user_access_create_reservation_page(): void
    {
        $user = $this->createUser(self::USER);
        $this->actingAs($user);
        $response = $this->get(route('reservation.create'));

        $response->assertStatus(200);
    }

    // ログイン状態であれば予約できることを確認
    public function test_authenticated_user_can_create_reservation(): void
    {
        $this->createSettingTable();
        $user = $this->createUser(self::USER);

        $this->actingAs($user);
        $reservation = $this->createReservationArray($user);
        $response = $this->post(route('reservation.store'), $reservation['request']);

        $response->assertRedirect(route('home'));
        $this->assertDatabaseHas('reservations', $reservation['expectedResults']);
    }

    // 過去の日時での予約はできないことを確認
    public function test_cannot_create_when_try_to_create_past_reservation(): void
    {
        $this->createSettingTable();
        $user = $this->createUser(self::USER);
        $this->actingAs($user);

        $option = [
            'start_day' => now()->subDay()->format('Y-m-d'),
            'end_day' => now()->subDay()->format('Y-m-d')
        ];
        $reservation = $this->createReservationArray($user, $option);
        $this->post(route('reservation.store'), $reservation['request']);

        $this->assertDatabaseMissing('reservations', $reservation['expectedResults']);
    }

    // 重複時は予約できないことを確認
    public function test_cannot_create_overlapping_reservation(): void
    {
        $this->createSettingTable();
        $user = $this->createUser(self::USER);
        $this->actingAs($user);

        $firstReservation = $this->createReservationArray($user, ['start_hour' => '08', 'end_hour' => '12']);
        $this->post(route('reservation.store'), $firstReservation['request']);

        $overlapReservation = $this->createReservationArray($user, ['start_hour' => '09', 'end_hour' => '17']);
        $response = $this->post(route('reservation.store'), $overlapReservation['request']);

        $response->assertRedirect(route('reservation.create'));
        $response->assertSessionHas('failure', '既に予約が入っています');
        $this->assertDatabaseMissing('reservations', $overlapReservation['expectedResults']);
    }

    // ---- 認可処理（一般ユーザ / 管理者ユーザ）の動作テスト ----
    // 一般ユーザはメンテナンス予約できないことを確認
    public function test_user_cannot_create_maintenance_reservation(): void
    {
        $this->createSettingTable();
        $user = $this->createUser(self::USER);
        $this->actingAs($user);

        $maintenanceReservation = $this->createReservationArray($user, ['is_maintenance' => true]);
        $response = $this->post(route('reservation.store'), $maintenanceReservation['request']);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('reservations', $maintenanceReservation['expectedResults']);
    }

    // 管理者の場合はメンテナンス予約ができることを確認
    public function test_admin_can_create_maintenance_reservation(): void
    {
        $this->createSettingTable();
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);

        $maintenanceReservation = $this->createReservationArray($admin, ['is_maintenance' => true]);
        $response = $this->post(route('reservation.store'), $maintenanceReservation['request']);

        $response->assertRedirect(route('home'));
        $this->assertDatabaseHas('reservations', $maintenanceReservation['expectedResults']);
    }

    // ---- マスターユーザの動作テスト ----
    // マスターユーザはメンテナンス予約できないことを確認
    public function test_master_cannot_create_maintenance_reservation(): void
    {
        $this->createSettingTable();
        $master = $this->createUser(self::MASTER);
        $this->actingAs($master);

        $maintenanceReservation = $this->createReservationArray($master, ['is_maintenance' => true]);
        $response = $this->post(route('reservation.store'), $maintenanceReservation['request']);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('reservations', $maintenanceReservation['expectedResults']);
    }

    // ---- 以下はテストで共通使用するプロパティやメソッドを定義したもの ----
    private const USER = [
        'name' => 'testuser',
        'email' => 'testuser@mail',
        'role' => 'user',
        'password' => 'password',
        'group' => 'テスト課',
    ];

    private const ADMIN = [
        'name' => 'adminuser',
        'email' => 'adminuser@mail',
        'role' => 'admin',
        'password' => 'password',
        'group' => '管理者課',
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
            'group' => $userData['group'],
            'role' => $userData['role'],
        ]);
    }

    // テスト用の予約データを作成するメソッド
    private function createReservationArray(User $user, array $option = []): array
    {
        $default = [
            'start_day' => now()->addDay()->format('Y-m-d'),
            'start_hour' => '09',
            'end_day' => now()->addDay()->format('Y-m-d'),
            'end_hour' => '17',
            'is_maintenance' => false,
            'run_time_hour' => 0,
            'run_time_minute' => 0,
        ];

        $params = array_merge($default, $option);

        // 予約時にinputタグから送られるリクエスト情報を再現
        $reservation['request'] = [
            'title' => 'test reservation',
            'start_day' => $params['start_day'],
            'start_hour' => $params['start_hour'],
            'end_day' => $params['end_day'],
            'end_hour' => $params['end_hour'],
            'is_maintenance' => $params['is_maintenance'],
            'run_time_hour' => $params['run_time_hour'],
            'run_time_minute' => $params['run_time_minute'],
        ];

        $status = 'pending';
        if ($user->role === 'admin') {
            $status = 'approved';
        }

        // 予約の登録に成功した場合にDBに保存される情報を定義
        $reservation['expectedResults'] = [
            'title' => 'test reservation',
            'user_id' => $user->id,
            // ↓ settingsテーブルのレコード次第ではstatusの条件変更が必要
            'status' => $status,
            'start' => "{$params['start_day']} {$params['start_hour']}:00:00",
            'end' => "{$params['end_day']} {$params['end_hour']}:00:00",
            'run_time' => $params['run_time_hour'] * 60 + $params['run_time_minute'],
        ];

        return $reservation;
    }

    // 予約処理時にsettingsテーブルが必要となるのでその作成用のメソッド
    private function createSettingTable(): void
    {
        $settingSeeder = new SettingSeeder();
        $settingSeeder->run();
    }
}
