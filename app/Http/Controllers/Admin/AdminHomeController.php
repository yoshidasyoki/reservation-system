<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Services\Admin\AdminHomeService;
use App\Services\Admin\MaintenanceService;
use App\Models\Reservation;

use Illuminate\Http\Request;

class AdminHomeController extends Controller
{
    private const NOTICE_NEAR_REPLACE_TIME = 900;
    private const LIMIT_REPLACE_TIME = 1000;
    private const NOTICE_NEAR_REGULAR_CHECK_DAYS = 25;
    private const LIMIT_REGULAR_CHECK_DAYS = 30;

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
