<?php

namespace App\Services\Admin;

use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class SettingService
{
    public function setApprovalSetting(array $form, string $settingId)
    {
        DB::transaction(function () use ($settingId, $form) {
            Setting::find($settingId)
                ->update(['is_selected' => false]);

            $setData = $this->makeUpdateData($form);
            $setting = $this->getUpdateModel($setData);
            unset($setData['approval_condition']);
            $setting->update($setData);
        });
    }

    private function makeUpdateData(array $form): array
    {
        if ($form['is_auto_approval'] === '1') {
            return [
                'is_selected' => true,
                'approval_condition' => 'auto',
            ];
        }

        return [
            'is_selected' => true,
            'approval_condition' => $form['approval_condition'],
            'approval_threshold_days' => $form['approval_threshold_days'] ?? null,
        ];
    }

    private function getUpdateModel(array $setData): Setting
    {
        return Setting::where('approval_condition', $setData['approval_condition'])->first();
    }
}
