<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MaintenanceRequest;
use App\Models\MaintenanceCategory;
use App\Models\MaintenanceRecode;
use App\Services\Admin\MaintenanceService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use UnhandledMatchError;

class MaintenanceController extends Controller
{
    public function __construct(private MaintenanceService $maintenanceService) {}

    public function checklist()
    {
        $nozzleReplace = $this->maintenanceService->judgeNozzleReplace();
        $regularCheck = $this->maintenanceService->judgeRegularCheck();

        return view('admin.maintenance.checklist', [
            'nozzleReplace' => $nozzleReplace,
            'regularCheck' => $regularCheck,
        ]);
    }

    public function storeFromChecklist(Request $request)
    {
        try {
            $resource = $request->query('resource');
            $this->maintenanceService->storeFromChecklist($resource);

            Log::info('[admin-maintenance] store by checklist', [
                'admin_user_id' => Auth::id(),
                'resource' => $request->query('resource'),
            ]);

            return to_route('admin.maintenance.checklist')
                ->with('success', '記録を保存しました');
        } catch (UnhandledMatchError $e) {
            Log::error('[admin-maintenance] store by checklist', [
                'admin_user_id' => Auth::id(),
                'admin_user_role' => Auth::user()->role,
                'resource' => $request->query('resource'),
                'exception' => $e,
            ]);

            return to_route('admin.maintenance.checklist')
                ->with('failure', '不正なリクエストです');
        } catch (Exception $e) {
            Log::error('[admin-maintenance] store by checklist', [
                'admin_user_id' => Auth::id(),
                'admin_user_role' => Auth::user()->role,
                'resource' => $request->query('resource'),
                'exception' => $e,
            ]);

            return to_route('admin.maintenance.checklist')
                ->with('failure', '処理に失敗しました');
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $maintenanceRecodes = MaintenanceRecode::with(['user', 'maintenanceCategory'])
            ->orderBy('maintenance_date', 'desc')
            ->paginate(10);

        return view('admin.maintenance.index', [
            'maintenanceRecodes' => $maintenanceRecodes,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = MaintenanceCategory::whereNot('is_auto_check', true)->get();

        return view('admin.maintenance.create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MaintenanceRequest $request)
    {
        $form = $request->validated();

        try {
            $maintenanceRecode = $this->maintenanceService->storeCustomMaintenance(Auth::id(), $form);

            Log::info('[admin-maiantenance] store by form', [
                'admin_user_id' => Auth::id(),
                'maintenance_recode_id' => $maintenanceRecode->id,
            ]);

            return to_route('admin.maintenance.checklist')
                ->with('success', '記録を保存しました');
        } catch (Exception $e) {
            Log::error('[admin-maiantenance] store by form', [
                'admin_user_id' => Auth::id(),
                'admin_user_role' => Auth::user()->role,
                'exception' => $e,
            ]);

            return to_route('admin.maintenance.create')
                ->with('failure', '処理に失敗しました')
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $maintenanceRecode = MaintenanceRecode::with(['user', 'maintenanceCategory'])->findOrFail($id);

        return view('admin.maintenance.show', [
            'maintenanceRecode' => $maintenanceRecode,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $maintenanceRecode = MaintenanceRecode::findOrFail($id);

        // ワンクリック保存でメンテナンス記録を登録したかをチェック
        $isAutoCheck = $maintenanceRecode->maintenanceCategory->is_auto_check;

        $categories = MaintenanceCategory::whereNot('is_auto_check', true)->get();

        return view('admin.maintenance.edit', [
            'maintenanceRecode' => $maintenanceRecode,
            'isAutoCheck' => $isAutoCheck,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MaintenanceRequest $request, string $id)
    {
        $form = $request->validated();
        $maintenanceRecode = MaintenanceRecode::findOrFail($id);

        try {
            $maintenanceRecode->update($form);

            Log::info('[admin-maintenance] update maintenance recode', [
                'admin_user_id' => Auth::id(),
                'maintenance_recode_id' => $id,
            ]);

            return to_route('admin.maintenance.index')
                ->with('success', '記録を更新しました');
        } catch (Exception $e) {
            Log::error('[admin-maintenance] update maintenance recode', [
                'admin_user_id' => Auth::id(),
                'admin_user_role' => Auth::user()->role,
                'maintenance_recode_id' => $id,
                'exception' => $e,
            ]);

            return to_route('admin.maintenance.edit', ['maintenance' => $id])
                ->with('failure', '処理に失敗しました')
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            MaintenanceRecode::findOrFail($id)->delete();

            Log::info('[admin-maintenance] delete maintenance recode', [
                'admin_user_id' => Auth::id(),
                'maintenance_recode_id' => $id,
            ]);

            return to_route('admin.maintenance.index')
                ->with('success', '記録を削除しました');
        } catch (Exception $e) {
            Log::error('[admin-maintenance] delete maintenance recode', [
                'admin_user_id' => Auth::id(),
                'admin_user_role' => Auth::user()->role,
                'maintenance_recode_id' => $id,
                'exception' => $e,
            ]);

            return to_route('admin.maintenance.index')
                ->with('failure', '処理に失敗しました');
        }
    }
}
