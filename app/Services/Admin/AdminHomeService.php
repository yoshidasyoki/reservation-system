<?php

namespace App\Services\Admin;

use App\Models\Reservation;

use \Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AdminHomeService
{
    public function findPendingReservations(): LengthAwarePaginator
    {
        return Reservation::where('status', 'pending')
            ->with('user')
            ->where('end', '>', now())
            ->orderBy('updated_at', 'desc')
            ->paginate(3);
    }
}
