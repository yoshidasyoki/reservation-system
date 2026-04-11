<?php

namespace App\Services\Admin;

use App\Models\MaintenanceRecode;
use App\Models\Reservation;

use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MaintenanceService
{
    public function calcRunHours(): int
    {
        $lastMaintenance = MaintenanceRecode::where('maintenance_category_id', 1)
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
        $lastMaintenance = MaintenanceRecode::where('maintenance_category_id', 2)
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

    //
    public function storeCustomMaintenance(string $userId, array $form): void
    {
        $maintenanceRecode = new MaintenanceRecode();

        $setData = [
            'user_id' => $userId,
            'maintenance_category_id' => $form['maintenance_category_id'],
            'title' => $form['title'],
            'maintenance_date' => $form['maintenance_date'],
            'comment' => $form['comment'],
        ];

        $maintenanceRecode->fill($setData)->save();
    }

    public function storeFromChecklist(string $resource)
    {
        match ($resource) {
            'nozzle-change' => $this->storeNozzleChange(Auth::id()),
            'month-maintenance' => $this->storeMonthMaintenance(Auth::id()),
        };
    }

    private function storeNozzleChange(string $userId): void
    {
        $maintenanceRecode = new MaintenanceRecode();
        $setData = [
            'user_id' => $userId,
            'maintenance_category_id' => 1,
            'title' => 'ノズル交換',
            'maintenance_date' => Carbon::now(),
        ];

        $maintenanceRecode->fill($setData)->save();
    }

    private function storeMonthMaintenance(string $userId): void
    {
        $maintenanceRecode = new MaintenanceRecode();
        $setData = [
            'user_id' => $userId,
            'maintenance_category_id' => 2,
            'title' => '1ヶ月定期点検',
            'maintenance_date' => Carbon::now(),
        ];

        $maintenanceRecode->fill($setData)->save();
    }
}
