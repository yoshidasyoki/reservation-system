<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\Admin\SettingService;
use App\Http\Requests\Admin\SettingRequest;
use Exception;

class SettingController extends Controller
{
    public function __construct(private SettingService $settingService) {}
    public function index()
    {
        $setting = Setting::where('is_selected', true)->first();
        return view('admin.setting.index', ['setting' => $setting]);
    }

    public function edit()
    {
        $setting = Setting::where('is_selected', true)->first();
        return view('admin.setting.edit', ['setting' => $setting]);
    }

    public function update(SettingRequest $request, string $id)
    {
        $form = $request->validated();

        try {
            $this->settingService->setApprovalSetting($form, $id);
            return to_route('admin.setting.index')
                ->with('success', '変更が完了しました');
        } catch (Exception $e) {
            dd($e->getMessage());
            return to_route('admin.setting.edit')
                ->with('failure', '処理に失敗しました');
        }
    }
}
