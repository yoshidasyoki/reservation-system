<?php

namespace App\Services\Admin;

use App\Models\MaintenanceRecode;
use App\Models\Reservation;

use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MaintenanceService
{
    private const NOZZLE_REPLACE_CATEGORY_ID = 1;
    private const REGULAR_CHECK_CATEGORY_ID = 2;

    private const NOTICE_NEAR_REPLACE_HOURS = 950;
    private const LIMIT_REPLACE_HOURS = 1000;
    private const NOTICE_NEAR_REGULAR_CHECK_DAYS = 25;
    private const LIMIT_REGULAR_CHECK_DAYS = 30;

    public function judgeRegularCheck(): array
    {
        $lastMaintenance = MaintenanceRecode::where('maintenance_category_id', self::REGULAR_CHECK_CATEGORY_ID)
            ->orderBy('maintenance_date', 'desc')
            ->first();

        $maintenance = [];
        if ($lastMaintenance) {
            // 前回点検からの経過期間を算出
            $regularCheckDate = $lastMaintenance->maintenance_date;
            $span = $regularCheckDate->diffInDays(now());
            $maintenance['status'] =  match (true) {
                $span > self::LIMIT_REGULAR_CHECK_DAYS => 'over',
                $span >= self::NOTICE_NEAR_REGULAR_CHECK_DAYS => 'near',
                $span < self::NOTICE_NEAR_REGULAR_CHECK_DAYS => 'ok',
            };
            $maintenance['checkDate'] = $regularCheckDate;
            $maintenance['isInitUse'] = false;
        } else {
            // まだ一度も点検を実施していない場合は初回使用からの経過期間を算出（新品の機械を購入したときを想定）
            $maintenance['checkDate'] = Reservation::where('status', 'approved')
                ->orderBy('start', 'asc')
                ->first()
                ->start;
            $span = $maintenance['checkDate']->diffInDays(now());
            $maintenance['status'] =  match (true) {
                $span > self::LIMIT_REGULAR_CHECK_DAYS => 'over',
                $span >= self::NOTICE_NEAR_REGULAR_CHECK_DAYS => 'near',
                $span < self::NOTICE_NEAR_REGULAR_CHECK_DAYS => 'ok',
            };
            $maintenance['isInitUse'] = true;
        }

        return $maintenance;
    }

    public function judgeNozzleReplace(): array
    {
        $sumRunHours = $this->calcRunHours();
        $status = match (true) {
            $sumRunHours > self::LIMIT_REPLACE_HOURS => 'over',
            $sumRunHours >= self::NOTICE_NEAR_REPLACE_HOURS => 'near',
            $sumRunHours < self::NOTICE_NEAR_REPLACE_HOURS => 'ok',
        };

        return [
            'hours' => $this->calcRunHours(),
            'status' => $status,
        ];
    }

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
            'maintenance_category_id' => self::NOZZLE_REPLACE_CATEGORY_ID,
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
            'maintenance_category_id' => self::REGULAR_CHECK_CATEGORY_ID,
            'title' => '1ヶ月定期点検',
            'maintenance_date' => Carbon::now(),
        ];

        $maintenanceRecode->fill($setData)->save();
    }

    // 前回のノズル交換からの稼働時間を計算するメソッド
    private function calcRunHours(): int
    {
        $lastMaintenance = MaintenanceRecode::where('maintenance_category_id', self::NOZZLE_REPLACE_CATEGORY_ID)
            ->orderBy('updated_at', 'desc')
            ->first();

        if ($lastMaintenance) {
            $sumRunMinutes = Reservation::where('status', 'approved')
                ->where('updated_at', '>', $lastMaintenance->created_at)
                ->where('end', '<', now())
                ->sum('run_time');
            $sumRunHours = ceil($sumRunMinutes / 60);
        } else {
            $sumRunMinutes = Reservation::where('status', 'approved')
                ->where('end', '<', now())
                ->sum('run_time');
            $sumRunHours = ceil($sumRunMinutes / 60);
        }

        return $sumRunHours;
    }
}
