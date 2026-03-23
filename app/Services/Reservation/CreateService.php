<?php

namespace App\Services\Reservation;

use App\Models\Reservation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Exception;

class CreateService
{
    public function store(array $form): void
    {
        $form = $this->prevProcess($form);

        // ToDo: 管理者操作実装時に変更する
        $form['status'] = 'approved';

        if (now() > Carbon::parse($form['end'])) {
            throw new Exception();
        }

        DB::statement('SET TRANSACTION ISOLATION LEVEL SERIALIZABLE');
        DB::transaction(function () use ($form) {
            if ($this->hasOverlappingReservation($form)) {
                throw new Exception();
            }

            Reservation::create($form);
        });
    }

    private function prevProcess(array $form): array
    {
        $form['user_id'] = Auth::id();
        $form['run_time'] = $form['run_time_hour'] * 60 + $form['run_time_minute'];
        return $form;
    }

    // ToDo: Serviceにも同様の関数があるので集約する
    private function hasOverlappingReservation(array $form): bool
    {
        return Reservation::where('start', '<', $form['end'])
            ->where('end', '>', $form['start'])
            ->whereNotIn('status', ['rejected'])
            ->exists();
    }
}
