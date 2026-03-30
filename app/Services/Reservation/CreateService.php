<?php

namespace App\Services\Reservation;

use App\Models\Reservation;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Exception;

class CreateService
{
    public function store(array $form): void
    {
        $form = $this->prevProcess($form);
        $startDate = Carbon::parse($form['start']);
        $endDate = Carbon::parse($form['end']);

        $form['status'] = $this->isAutoApproval($startDate, $endDate)
            ? 'approved'
            : 'pending';

        if (now() > $endDate) {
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

    private function isAutoApproval(Carbon $start, Carbon $end): bool
    {
        $isAutoApproval = Setting::first()->is_auto_approval;
        if ($isAutoApproval) {
            return true;
        }

        $thresholdDay = Setting::first()->threshold_date;
        $useDay = $start->diffInDays($end);
        if ($useDay < $thresholdDay) {
            return true;
        }

        return false;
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
