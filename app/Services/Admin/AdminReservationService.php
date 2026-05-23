<?php

namespace App\Services\Admin;

use App\Exceptions\OverlappingReservationException;
use App\Models\Reservation;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

class AdminReservationService
{
    public function findReservations(?string $sort, ?string $order): LengthAwarePaginator
    {
        $reservations = Reservation::with('user')
            ->where('end', '>', now())
            // 承認待ステータスの予約を先頭に並び替えて出力
            ->orderByRaw("
                CASE
                    WHEN status = 'pending' THEN 0
                    ELSE 1
                END ASC
            ");

        if (is_null($order)) {
            $order = 'asc';
        }

        if ($sort) {
            $reservations = $reservations->orderBy($sort, $order);
        }

        return $reservations->paginate(10)
            ->withQueryString();
    }

    public function updateReservationStatus(string $id, array $form): string
    {
        // 分離レベルを変更するとテスト時のみエラーとなる
        // （本番環境ではSERIALIZABLEとしても正常に動作することは手動で確認済み）
        if (! App::environment('testing')) {
            DB::statement('SET TRANSACTION ISOLATION LEVEL SERIALIZABLE');
        }
        DB::transaction(function () use ($form, $id) {
            // 予約を承認する場合、既に承認された予約が存在しないか確認
            if (
                $this->hasOtherUsersReservatioin($id, $form['start'], $form['end']) &&
                $form['status'] === 'approved'
            ) {
                throw new OverlappingReservationException;
            }

            $reservation = Reservation::findOrFail($id);
            $reservation->fill($form)->update();
        });

        if ($form['status'] === 'approved') {
            return '予約を承認しました。';
        } elseif ($form['status'] === 'rejected') {
            return '予約を拒否しました。';
        } else {
            throw new Exception;
        }
    }

    private function hasOtherUsersReservatioin(string $reservationId, string $start, string $end): bool
    {
        return Reservation::where('id', '!=', $reservationId)
            ->where('status', '<>', 'rejected')
            ->where('start', '<', $end)
            ->where('end', '>', $start)
            ->exists();
    }
}
