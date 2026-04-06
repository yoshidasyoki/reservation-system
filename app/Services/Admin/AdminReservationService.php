<?php

namespace App\Services\Admin;

use App\Models\Reservation;
use Exception;
use \Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AdminReservationService
{
    public function findReservations(): LengthAwarePaginator
    {
        // 削除アカウントの予約ステータスも変更できるように実装
        return Reservation::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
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
