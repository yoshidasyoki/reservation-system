<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\Admin\SettingService;
use App\Http\Requests\Admin\SettingRequest;

class SettingController extends Controller
{
    public function __construct(private SettingService $settingService) {}
    public function index()
    {
        // 承認設定の情報を取得（現段階では1件のみで運用している）
        $setting = Setting::findOrFail(1);
        return view('admin.setting.index', ['setting' => $setting]);
    }

    public function update(SettingRequest $request)
    {
        $form = $request->validated();
        $this->settingService->setApprovalSetting($form);

        return to_route('admin.setting')->with('success', '変更が完了しました');
    }
}
