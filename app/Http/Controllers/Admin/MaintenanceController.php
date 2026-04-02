<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\Maintenance\ChecklistService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Exception;
use UnhandledMatchError;

class MaintenanceController extends Controller
{
    public function __construct(private ChecklistService $checklistService) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sumRunHours = $this->checklistService->calcRunHours();
        $maintenance = $this->checklistService->calcMaintenanceSpan();

        return view('admin.maintenance.checklist', [
            'sumRunHours' => $sumRunHours,
            'maintenance' => $maintenance,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $resource = $request->query('resource');
            match ($resource) {
                'nozzle-change' => $this->checklistService->storeNozzleChange(Auth::id()),
                'month-maintenance' => $this->checklistService->storeMonthMaintenance(Auth::id()),
            };

            return to_route('admin.maintenance.index')->with('success', '記録を保存しました');
        } catch (UnhandledMatchError) {
            return to_route('admin.maintenance.index')->with('failure', '不正なリクエストです');
        } catch (Exception) {
            return to_route('admin.maintenance.index')->with('failure', '処理に失敗しました');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
