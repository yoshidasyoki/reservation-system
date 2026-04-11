<?php

namespace App\Services\Admin;

use App\Models\Setting;
use App\Http\Requests\Admin\SettingRequest;

class SettingService
{
    public function setApprovalSetting(array $form)
    {
        $setData = [];

        // 承認設定の情報を取得（現段階では1件のみで運用している）
        $setting = Setting::findOrfail(1);

        // 「承認設定」部分に処理を記述
        if ($form['is_auto_approval']) {
            $setData['is_auto_approval'] = true;
        } else {
            $setData['is_auto_approval'] = false;
            $setData = $this->setThresholdDays($setData, $form);
        }

        $setting->update($setData);
    }

    // 「承認条件」部分の処理を記述
    private function setThresholdDays(array $setData, array $form): array
    {
        // 日数指定 or すべて承認制を選択したときの処理を記述
        if ($form['is_input_threshold']) {
            $setData['approval_threshold_days'] = $form['approval_threshold_days'];
            return $setData;
        }

        $setData['approval_threshold_days'] = 0;
        return $setData;
    }
}
