<?php

namespace App\Services\Reservation;

use App\Models\Reservation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Exception;

class UpdateService
{
    public function edit(string $reservationId): array
    {
        $reservation = Reservation::findOrFail($reservationId);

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
        $form['run_time'] = $form['run_time_hour'] * 60 + $form['run_time_minute'];

        DB::statement('SET TRANSACTION ISOLATION LEVEL SERIALIZABLE');
        DB::transaction(function () use ($form, $reservationId) {
            if ($this->hasOverlappingReservation($form, $reservationId)) {
                throw new Exception();
            }

            $reservation = Reservation::findOrFail($reservationId);
            $reservation->fill($form)->update();
        });
    }

    // ToDo: CreateServiceにも同様の関数があるので集約する
    private function hasOverlappingReservation(array $form, int $reservationId): bool
    {
        return Reservation::where('start', '<', $form['end'])
            ->where('end', '>', $form['start'])
            ->whereNot('id', $reservationId)
            ->whereNotIn('status', ['rejected'])
            ->exists();
    }
}
