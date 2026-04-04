<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MaintenanceRequest;
use App\Models\MaintenanceRecode;
use App\Models\MaintenanceCategory;
use App\Services\Admin\MaintenanceService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Exception;
use UnhandledMatchError;

class MaintenanceController extends Controller
{
    public function __construct(private MaintenanceService $maintenanceService) {}

    public function checklist()
    {
        $sumRunHours = $this->maintenanceService->calcRunHours();
        $maintenance = $this->maintenanceService->calcMaintenanceSpan();

        return view('admin.maintenance.checklist', [
            'sumRunHours' => $sumRunHours,
            'maintenance' => $maintenance,
        ]);
    }

    public function storeFromChecklist(Request $request)
    {
        try {
            $resource = $request->query('resource');
            match ($resource) {
                'nozzle-change' => $this->maintenanceService->storeNozzleChange(Auth::id()),
                'month-maintenance' => $this->maintenanceService->storeMonthMaintenance(Auth::id()),
            };

            return to_route('admin.maintenance.checklist')->with('success', '記録を保存しました');
        } catch (UnhandledMatchError) {
            return to_route('admin.maintenance.checklist')->with('failure', '不正なリクエストです');
        } catch (Exception) {
            return to_route('admin.maintenance.checklist')->with('failure', '処理に失敗しました');
        }
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $maintenanceRecodes = MaintenanceRecode::with(['user', 'maintenanceCategory'])
            ->orderBy('created_at', 'desc')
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
        $categories = MaintenanceCategory::all();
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
            $this->maintenanceService->storeCustomMaintenance(Auth::id(), $form);
            return to_route('admin.maintenance.checklist')->with('success', '記録を保存しました');
        } catch (Exception) {
            return to_route('admin.maintenance.create')->with('failure', '処理に失敗しました')->withInput();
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
        $categories = MaintenanceCategory::all();
        return view ('admin.maintenance.edit', [
            'maintenanceRecode' => $maintenanceRecode,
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
            return to_route('admin.maintenance.index')->with('success', '記録を更新しました');
        } catch (Exception) {
            return to_route('admin.maintenance.edit', ['maintenance' => $id])->with('failure', '処理に失敗しました')->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        MaintenanceRecode::findOrFail($id)->delete();
        return to_route('admin.maintenance.index')->with('success', '記録を削除しました');
    }
}
