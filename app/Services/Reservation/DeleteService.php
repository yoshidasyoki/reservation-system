<?php

namespace App\Services\Reservation;

use App\Models\Reservation;

class DeleteService
{
    public function delete(Reservation $reservation): void
    {
        $reservation->delete();
    }
}
