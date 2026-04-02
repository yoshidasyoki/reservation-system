<?php

namespace App\Services\Admin\Maintenance;

use App\Models\Maintenance_recode;
use App\Models\Reservation;
use Carbon\Carbon;

class ChecklistService
{
    public function calcRunHours(): int
    {
        $lastMaintenance = Maintenance_recode::where('maintenance_category_id', 1)
            ->orderBy('updated_at', 'desc')
            ->first();

        if ($lastMaintenance) {
            $sumRunMinutes = Reservation::where('status', 'approved')
                ->where('updated_at', '>', $lastMaintenance->created_at)
                ->sum('run_time');
            $sumRunHours = ceil($sumRunMinutes / 60);
        } else {
            $sumRunMinutes = Reservation::where('status', 'approved')
                ->sum('run_time');
            $sumRunHours = ceil($sumRunMinutes / 60);
        }

        return $sumRunHours;
    }

    public function calcMaintenanceSpan(): array
    {
        $lastMaintenance = Maintenance_recode::where('maintenance_category_id', 2)
            ->orderBy('updated_at', 'desc')
            ->first();

        $maintenance = [];
        if ($lastMaintenance) {
            $maintenance['checkDate'] = $lastMaintenance->created_at;
            $maintenance['span'] = Carbon::parse($lastMaintenance['day'])->diffInDays(now());
            $maintenance['isInitUse'] = false;
        } else {
            $maintenance['checkDate'] = Reservation::where('status', 'approved')
                ->orderBy('start', 'asc')
                ->first()
                ->start;
            $maintenance['span'] = Carbon::parse($maintenance['checkDate'])->diffInDays(now());
            $maintenance['isInitUse'] = true;
        }

        return $maintenance;
    }

    public function storeNozzleChange(string $userId): void
    {
        $maintenanceRecode = new Maintenance_recode();
        $setData = [
            'user_id' => $userId,
            'maintenance_category_id' => 1,
            'title' => 'ノズル交換',
            'maintenance_date' => Carbon::now(),
        ];

        $maintenanceRecode->fill($setData)->save();
    }

    public function storeMonthMaintenance(string $userId): void
    {
        $maintenanceRecode = new Maintenance_recode();
        $setData = [
            'user_id' => $userId,
            'maintenance_category_id' => 2,
            'title' => '1ヶ月定期点検',
            'maintenance_date' => Carbon::now(),
        ];

        $maintenanceRecode->fill($setData)->save();
    }
}
