<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Setting;
use App\Exceptions\OverlappingReservationException;

use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;

class ReservationService
{
    // ---- 月ごとの予約を取得する処理（ReservationControllerの「fetchReservations」に該当） ----
    public function fetchReservations(string $start, string $end)
    {
        return Reservation::select('title', 'users.name as user', 'status', 'start', 'end')
            ->join('users', 'users.id', '=', 'reservations.user_id')
            ->where('start', '>=', $start)
            ->where('end', '<=', $end)
            ->whereIn('status', ['pending', 'approved'])
            ->get();
    }

    // ---- ログインユーザの予約を一覧取得する処理（ReservationControllerの「index」に該当） ----
    public function findReservationsByUser(string $userId, ?string $sort = '', ?string $order): LengthAwarePaginator
    {
        $reservations = Reservation::where('user_id', $userId)
            ->where('end', '>=', now());

        if (is_null($order)) {
            $order = 'asc';
        }

        if ($sort) {
            $reservations = $reservations->orderBy($sort, $order);
        }

        return $reservations->paginate(10);
    }

    // ---- 予約の新規追加処理（ReservationControllerの「store」に該当） ----
    public function store(array $form): Reservation
    {
        $form['user_id'] = Auth::id();
        $form['status'] = $this->setStatus($form['start'], $form['end']);
        $form['run_time'] = $this->calcConvertToMinute($form['run_time_hour'], $form['run_time_minute']);


        // 分離レベルを変更するとテスト時のみエラーとなる
        // （本番環境ではSERIALIZABLEとしても正常に動作することは手動で確認済み）
        if (!App::environment('testing')) {
            DB::statement('SET TRANSACTION ISOLATION LEVEL SERIALIZABLE');
        }
        $reservation = DB::transaction(function () use ($form) {
            if ($this->hasOverlappingReservation($form)) {
                throw new OverlappingReservationException();
            }

            return Reservation::create($form);
        });

        return $reservation;
    }

    // ---- 予約の更新処理（ReservationControllerの「edit, update」に該当） ----
    public function convertToViewForm(Reservation $reservation): array
    {
        return [
            'reservation' => $reservation,
            'start' => [
                'day' => Carbon::parse($reservation->start)->format('Y-m-d'),
                'hour' => Carbon::parse($reservation->start)->hour,
            ],
            'end' => [
                'day' => Carbon::parse($reservation->end)->format('Y-m-d'),
                'hour' => Carbon::parse($reservation->end)->hour,
            ],
            'runTime' => [
                'hour' => intdiv($reservation->run_time, 60),
                'minute' => $reservation->run_time % 60,
            ],
        ];
    }
    public function update(array $form, int $reservationId): void
    {
        $form['status'] = $this->setStatus($form['start'], $form['end']);
        $form['run_time'] = $this->calcConvertToMinute($form['run_time_hour'], $form['run_time_minute']);

        // 分離レベルを変更するとテスト時のみエラーとなる
        // （本番環境ではSERIALIZABLEとしても正常に動作することは手動で確認済み）
        if (!App::environment('testing')) {
            DB::statement('SET TRANSACTION ISOLATION LEVEL SERIALIZABLE');
        }
        DB::transaction(function () use ($form, $reservationId) {
            if ($this->hasOverlappingReservation($form, $reservationId)) {
                throw new OverlappingReservationException();
            }

            $reservation = Reservation::findOrFail($reservationId);

            // 管理者以外のユーザがメンテナンス予約を更新しようとした場合はエラーとして扱う
            if ($reservation->is_maintenance == true) {
                Gate::authorize('access-admin-only');
            }

            $reservation->fill($form)->update();
        });
    }

    // ---- これ以降は共通使用のメソッドを記載 ----
    // 予約に対して「自動承認 or 承認制」のどちらを適応させるかを判定
    private function setStatus(string $formStart, string $formEnd): string
    {
        $start = Carbon::parse($formStart);
        $end = Carbon::parse($formEnd);
        $setting = Setting::where('is_selected', true)->first();

        // 初期値は設定が承認制であるとして扱う
        $isAutoApproval = false;

        // 設定が自動承認であるかを判定
        if ($setting->is_auto_approval === true) {
            $isAutoApproval = true;
        }

        // 管理者による予約は予約可能であれば自動で承認済扱いとする
        if (Auth::user()->role === 'admin') {
            $isAutoApproval = true;
        }

        // 予約期間が指定日数よりも短ければ自動承認扱いとする
        $thresholdDay = $setting->approval_threshold_days;
        $useDay = $start->diffInDays($end);
        if ($useDay < $thresholdDay) {
            $isAutoApproval = true;
        }

        return $isAutoApproval === true ? 'approved' : 'pending';
    }

    // 入力欄の「●時間●●分」を分単位に変換する
    private function calcConvertToMinute($hour, $minute)
    {
        return ($hour * 60 + $minute);
    }

    private function hasOverlappingReservation(array $form, string $reservationId = ''): bool
    {
        return Reservation::where('start', '<', $form['end'])
            ->where('end', '>', $form['start'])
            ->whereNot('id', $reservationId)
            ->whereNotIn('status', ['rejected'])
            ->exists();
    }
}
