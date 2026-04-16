<?php

namespace App\Services\Admin;

use App\Models\Reservation;
use Exception;

use \Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AdminReservationService
{
    public function findReservations(?string $sort = '', ?string $order): LengthAwarePaginator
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

    public function updateReservationStatus(string $id, string $status): string
    {
        $reservation = Reservation::findOrfail($id);
        $reservation->fill(['status' => $status])->save();

        if ($status === 'approved') {
            return '予約を承認しました。';
        } elseif ($status === 'rejected') {
            return '予約を拒否しました。';
        } else {
            throw new Exception();
        }
    }
}
