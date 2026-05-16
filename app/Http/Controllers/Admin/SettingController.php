<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;
use App\Services\Admin\SettingService;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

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

            Log::info('[admin-setting] update setting', [
                'admin_user_id' => Auth::id(),
            ]);

            return to_route('admin.setting.index')
                ->with('success', '変更が完了しました');
        } catch (Exception $e) {
            Log::error('[admin-setting] update setting', [
                'admin_user_id' => Auth::id(),
                'admin_user_role' => Auth::user()->role,
                'exception' => $e,
            ]);

            return to_route('admin.setting.edit')
                ->with('failure', '処理に失敗しました');
        }
    }
}
