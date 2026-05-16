<?php

namespace App\Services\Admin;

use App\Models\MaintenanceRecode;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use UnhandledMatchError;

class MaintenanceService
{
    private const NOZZLE_REPLACE_CATEGORY_ID = 1;

    private const REGULAR_CHECK_CATEGORY_ID = 2;

    private const NOTICE_NEAR_REPLACE_HOURS = 950;

    private const LIMIT_REPLACE_HOURS = 1000;

    private const NOTICE_NEAR_REGULAR_CHECK_DAYS = 25;

    private const LIMIT_REGULAR_CHECK_DAYS = 30;

    public function storeFromChecklist(string $resource)
    {
        match ($resource) {
            'nozzle-replace' => $this->storeNozzleReplace(Auth::id()),
            'regular-check' => $this->storeRegularMaintenance(Auth::id()),
            default => throw new UnhandledMatchError('Invalid resource: '.$resource),
        };
    }

    public function judgeRegularCheck(): array
    {
        $lastMaintenance = MaintenanceRecode::where('maintenance_category_id', self::REGULAR_CHECK_CATEGORY_ID)
            ->orderBy('maintenance_date', 'desc')
            ->first();

        $maintenance = [];
        if ($lastMaintenance) {
            $maintenance = $this->judgeStatusAlreadyHadChecked($lastMaintenance);
        } else {
            $maintenance = $this->judgeStatusHadnotChecked();
        }

        return $maintenance;
    }

    public function judgeNozzleReplace(): array
    {
        $sumRunHours = $this->calcRunHours();
        $status = match (true) {
            $sumRunHours > self::LIMIT_REPLACE_HOURS => 'over',
            $sumRunHours >= self::NOTICE_NEAR_REPLACE_HOURS => 'near',
            default => 'ok',
        };

        return [
            'hours' => $this->calcRunHours(),
            'status' => $status,
        ];
    }

    public function storeCustomMaintenance(string $userId, array $form): MaintenanceRecode
    {
        $maintenanceRecode = new MaintenanceRecode;

        $setData = [
            'user_id' => $userId,
            'maintenance_category_id' => $form['maintenance_category_id'],
            'title' => $form['title'],
            'maintenance_date' => $form['maintenance_date'],
            'comment' => $form['comment'] ?? null,
        ];

        $maintenanceRecode->fill($setData)->save();

        return $maintenanceRecode;
    }

    private function storeNozzleReplace(string $userId): void
    {
        $maintenanceRecode = new MaintenanceRecode;
        $setData = [
            'user_id' => $userId,
            'maintenance_category_id' => self::NOZZLE_REPLACE_CATEGORY_ID,
            'title' => 'ノズル交換',
            'maintenance_date' => Carbon::now(),
        ];

        $maintenanceRecode->fill($setData)->save();
    }

    private function storeRegularMaintenance(string $userId): void
    {
        $maintenanceRecode = new MaintenanceRecode;
        $setData = [
            'user_id' => $userId,
            'maintenance_category_id' => self::REGULAR_CHECK_CATEGORY_ID,
            'title' => '1ヶ月定期点検',
            'maintenance_date' => Carbon::now(),
        ];

        $maintenanceRecode->fill($setData)->save();
    }

    // 前回のノズル交換からの稼働時間を計算するメソッド
    private function calcRunHours(): float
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

    // 過去1回以上定期点検を実施している場合の、前回点検日とstatusを出力するメソッド
    private function judgeStatusAlreadyHadChecked(MaintenanceRecode $lastMaintenance): array
    {
        $regularCheckDate = Carbon::parse($lastMaintenance->maintenance_date);
        $span = $regularCheckDate->diffInDays(now());

        $maintenance = [];
        $maintenance['status'] = match (true) {
            $span > self::LIMIT_REGULAR_CHECK_DAYS => 'over',
            $span >= self::NOTICE_NEAR_REGULAR_CHECK_DAYS => 'near',
            default => 'ok',
        };
        $maintenance['checkDate'] = $regularCheckDate;
        $maintenance['isInitUse'] = false;

        return $maintenance;
    }

    // まだ一度も定期点検を実施していない場合の、初回使用日とstatusを出力するメソッド
    private function judgeStatusHadnotChecked(): array
    {
        // 初回使用日を取得
        $firstUseReservation = Reservation::where('status', 'approved')
            ->where('end', '<=', now())
            ->orderBy('start', 'asc')
            ->first();

        // まだ一度も使用されていない場合は点検不要とみなす
        if (! $firstUseReservation) {
            return [
                'status' => 'ok',
                'checkDate' => null,
                'isInitUse' => true,
            ];
        }

        $maintenance['checkDate'] = $firstUseReservation->start;
        $span = Carbon::parse($maintenance['checkDate'])->diffInDays(now());
        $maintenance['status'] = match (true) {
            $span > self::LIMIT_REGULAR_CHECK_DAYS => 'over',
            $span >= self::NOTICE_NEAR_REGULAR_CHECK_DAYS => 'near',
            default => 'ok',
        };
        $maintenance['isInitUse'] = true;

        return $maintenance;
    }
}
