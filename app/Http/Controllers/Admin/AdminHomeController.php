<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\AdminHomeService;
use App\Services\Admin\MaintenanceService;

class AdminHomeController extends Controller
{
    public function __construct(
        private AdminHomeService $adminHomeService,
        private MaintenanceService $maintenanceService
    ) {}

    public function index()
    {
        $pendingReservations = $this->adminHomeService->findPendingReservations();
        $nozzleReplace = $this->maintenanceService->judgeNozzleReplace();
        $regularCheck = $this->maintenanceService->judgeRegularCheck();

        return view('admin.home.index', [
            'pendingReservations' => $pendingReservations,
            'nozzleReplace' => $nozzleReplace,
            'regularCheck' => $regularCheck,
        ]);
    }
}
