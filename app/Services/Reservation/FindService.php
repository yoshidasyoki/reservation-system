<?php

namespace App\Services\Reservation;

use App\Models\Reservation;
use Illuminate\Pagination\LengthAwarePaginator;

class FindService
{
    public function fetchReservations(string $start, string $end)
    {
        return Reservation::select('title', 'users.name as user', 'status', 'start', 'end')
            ->join('users', 'users.id', '=', 'reservations.user_id')
            ->where('start', '>=', $start)
            ->where('end', '<=', $end)
            ->whereIn('status', ['pending', 'approved'])
            ->get();
    }

    public function findReservationsbyUser(string $userId): LengthAwarePaginator
    {
        return Reservation::where('user_id', $userId)
            ->where('end', '>=', now()->format('Y-m-d H:i'))
            ->orderBy('start', 'desc')
            ->paginate(10);
    }
}
