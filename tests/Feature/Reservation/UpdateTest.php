<?php

namespace Tests\Feature\Reservation;

use App\Models\User;
use App\Models\Reservation;
use Database\Seeders\SettingSeeder;

use Carbon\Carbon;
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

    // ---- 未ログイン状態の動作テスト ----
    // 未ログイン状態では予約一覧ページへはアクセスできないことを確認
    public function test_guest_user_cannot_access_user_reservation_page()
    {
        $user = $this->createUser(self::MY_USER);
        $response = $this->get(route('reservation.index', $user->id));
        $response->assertRedirect(route('login'));
    }

    // 未ログイン状態では予約編集ページへアクセスできないことを確認
    public function test_guest_user_cannot_access_edit_reservation_page(): void
    {
        $user = $this->createUser(self::MY_USER);
        $response = $this->get(route('reservation.edit', $user->id));
        $response->assertRedirect(route('login'));
    }

    // 未ログイン状態では予約の変更は行えないことを確認
    public function test_guest_user_cannot_update_reservation(): void
    {
        $this->createSettingTable();
        $user = $this->createUser(self::MY_USER);
        $reservation = $this->setReservationRecode($user->id);

        $updateReservation = $this->createTestReservationArray($user, $reservation);
        $response = $this->put(route('reservation.update', $reservation->id), $updateReservation['request']);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseMissing('reservations', $updateReservation['expectedResults']);
    }

    // ログイン状態では予約一覧ページへアクセスできることを確認
    public function test_authenticated_user_can_access_user_reservatioin_page(): void
    {
        $user = $this->createUser(self::MY_USER);
        $this->actingAs($user);
        $response = $this->get(route('reservation.index', $user->id));
        $response->assertStatus(200);
    }

    // ---- 認可テスト（予約者本人か他人かで動作が変わることを確認） ----

    // 予約者本人以外のユーザは予約編集ページへはアクセスできないことを確認
    public function test_other_user_cannot_access_edit_reservation_page(): void
    {
        $myUser = $this->createUser(self::MY_USER);
        $myReservation = $this->setReservationRecode($myUser->id);

        $otherUser = $this->createUser(self::OTHER_USER);
        $this->actingAs($otherUser);
        $response = $this->get(route('reservation.edit', $myReservation->id));
        $response->assertStatus(403);
    }

    // 予約者本人であれば予約編集ページへアクセスできることを確認
    public function test_my_account_can_access_edit_reservation_page(): void
    {
        $user = $this->createUser(self::MY_USER);
        $this->actingAs($user);
        $reservation = $this->setReservationRecode($user->id);

        $response = $this->get(route('reservation.edit', $reservation->id));
        $response->assertStatus(200);
    }

    // 予約者以外のユーザは予約を変更することができないことを確認
    public function test_other_user_cannot_update_reservation(): void
    {
        $this->createSettingTable();
        $myUser = $this->createUser(self::MY_USER);
        $myReservation = $this->setReservationRecode($myUser->id);

        $otherUser = $this->createUser(self::OTHER_USER);
        $this->actingAs($otherUser);
        $updateReservation = $this->createTestReservationArray($myUser, $myReservation);
        $response = $this->put(route('reservation.update', $myReservation->id), $updateReservation['request']);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('reservations', $updateReservation['expectedResults']);
    }

    // 予約者本人であれば予約の変更ができることを確認
    public function test_my_account_can_update_reservation(): void
    {
        $this->createSettingTable();
        $user = $this->createUser(self::MY_USER);
        $reservation = $this->setReservationRecode($user->id);

        $this->actingAs($user);
        $updateReservation = $this->createTestReservationArray($user, $reservation);
        $response = $this->put(route('reservation.update', $reservation->id), $updateReservation['request']);

        $response->assertRedirect(route('reservation.index'));
        $this->assertDatabaseHas('reservations', $updateReservation['expectedResults']);
    }

    // 変更実施時に他の予約と重複する場合は変更できないことを確認
    public function test_cannot_update_overlapping_reservation(): void
    {
        $this->createSettingTable();
        $user = $this->createUser(self::MY_USER);
        $this->actingAs($user);
        $firstReservation = $this->setReservationRecode($user->id, [
            'start' => now()->addDay()->setTime(10, 0, 0),  // テスト実行日の翌日の10:00:00から
            'end' => now()->addDay()->setTime(15, 0, 0),    // テスト実行日の翌日の15:00:00まで
        ]);
        $secondReservation = $this->setReservationRecode($user->id, [
            'start' => now()->addDay()->setTime(15, 0, 0),  // テスト実行日の翌日の15:00:00から
            'end' => now()->addDay()->setTime(17, 0, 0)     // テスト実行日の翌日の17:00:00まで
        ]);

        $options = [
            'start_day' => now()->addDay()->format('Y-m-d'),
            'start_hour' => '12',
            'end_day' => now()->addDay()->format('Y-m-d'),
            'end_hour' => '17',
        ];
        $secondUpdateReservation = $this->createTestReservationArray($user, $secondReservation, $options);
        $response = $this->put(route('reservation.update', $secondReservation->id), $secondUpdateReservation['request']);

        $response->assertRedirect(route('reservation.edit', $secondReservation->id));
        $response->assertSessionHas('failure', '既に予約が入っています');
        $this->assertDatabaseMissing('reservations', $secondUpdateReservation['expectedResults']);
    }

    // ---- 認可処理（一般ユーザ / 管理者ユーザ）の動作テスト ----
    // 一般利用ユーザはメンテナンス予約の更新は行えないことを確認
    public function test_user_cannot_update_maintenance_reservation(): void
    {
        $this->createSettingTable();
        $user = $this->createUser(self::MY_USER);
        $this->actingAs($user);
        $maintenanceReservation = $this->setReservationRecode($user->id, [
            'start' => now()->addDay()->setTime(10, 0, 0),  // テスト実行日の翌日の10:00:00から
            'end' => now()->addDay()->setTime(15, 0, 0),    // テスト実行日の翌日の15:00:00まで
            'is_maintenance' => true,
        ]);

        $options = [
            'start' => now()->addDay()->setTime(12, 0, 0),  // テスト実行日の翌日の12:00:00から
            'end' => now()->addDay()->setTime(17, 0, 0),    // テスト実行日の翌日の17:00:00まで
            'is_maintenance' => true,
        ];
        $updateReservationArray = $this->createTestReservationArray($user, $maintenanceReservation, $options);
        $response = $this->put(route('reservation.update', $maintenanceReservation->id), $updateReservationArray['request']);

        $response->assertRedirect(route('reservation.edit', $maintenanceReservation->id));
        $this->assertDatabaseMissing('reservations', $updateReservationArray['expectedResults']);
    }

    // 管理者ユーザはメンテナンス予約の更新が行えることを確認
    public function test_admin_can_update_maintenance_reservation(): void
    {
        $this->createSettingTable();
        $admin = $this->createUser(self::ADMIN);
        $this->actingAs($admin);
        $maintenanceReservation = $this->setReservationRecode($admin->id, [
            'start' => now()->addDay()->setTime(10, 0, 0),  // テスト実行日の翌日の10:00:00から
            'end' => now()->addDay()->setTime(15, 0, 0),    // テスト実行日の翌日の15:00:00まで
            'is_maintenance' => true,
        ]);

        $options = [
            'start' => now()->addDay()->setTime(12, 0, 0),  // テスト実行日の翌日の12:00:00から
            'end' => now()->addDay()->setTime(17, 0, 0),    // テスト実行日の翌日の17:00:00まで
            'is_maintenance' => true,
        ];
        $updateReservationArray = $this->createTestReservationArray($admin, $maintenanceReservation, $options);
        $response = $this->put(route('reservation.update', $maintenanceReservation->id), $updateReservationArray['request']);

        $response->assertRedirect(route('reservation.index'));
        $this->assertDatabaseHas('reservations', $updateReservationArray['expectedResults']);
    }

    // ---- マスターユーザの動作テスト ----
    // マスターユーザは予約編集ページへアクセスできないことを確認
    public function test_master_cannot_access_user_reservation_page()
    {
        $master = $this->createUser(self::MASTER);
        $this->actingAs($master);
        $response = $this->get(route('reservation.index', $master->id));
        $response->assertStatus(403);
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

    private const ADMIN = [
        'name' => 'adminuser',
        'email' => 'adminuser@mail',
        'password' => 'adminuserpassword',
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

    // 更新用の予約データを作成するメソッド
    private function createTestReservationArray(User $user, Reservation $reservation, array $option = []): array
    {
        $default = [
            'start_day' => $reservation->start->addDay()->format('Y-m-d'),
            'start_hour' => '09',
            'end_day' => $reservation->end->addDay()->format('Y-m-d'),
            'end_hour' => '17',
            'is_maintenance' => false,
            'run_time_hour' => 0,
            'run_time_minute' => 0,
        ];

        $params = array_merge($default, $option);

        // 予約時にinputタグから送られるリクエスト情報を再現
        $updateReservation['request'] = [
            'title' => 'test reservation',
            'start_day' => $params['start_day'],
            'start_hour' => $params['start_hour'],
            'end_day' => $params['end_day'],
            'end_hour' => $params['end_hour'],
            'is_maintenance' => $params['is_maintenance'],
            'run_time_hour' => $params['run_time_hour'],
            'run_time_minute' => $params['run_time_minute'],
        ];

        // 予約の登録に成功した場合にDBに保存される情報を定義
        $updateReservation['expectedResults'] = [
            'title' => 'test reservation',
            'user_id' => $user->id,
            // ↓ settingsテーブルのレコード次第ではstatusの条件変更が必要
            'status' => $user->role === 'admin' ? 'approved' : 'pending',
            'start' => "{$params['start_day']} {$params['start_hour']}:00:00",
            'end' => "{$params['end_day']} {$params['end_hour']}:00:00",
            'run_time' => $params['run_time_hour'] * 60 + $params['run_time_minute'],
        ];

        return $updateReservation;
    }

    // 予約処理時にsettingsテーブルが必要となるのでその作成用のメソッド
    private function createSettingTable(): void
    {
        $settingSeeder = new SettingSeeder();
        $settingSeeder->run();
    }
}
