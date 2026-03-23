<?php

namespace App\Services\Reservation;

use App\Models\Reservation;

class DeleteService
{
    public function delete(string $reservationId): void
    {
        Reservation::findOrFail($reservationId)->delete();
    }
}
