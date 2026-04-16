<?php

namespace App\View\Components\Sidebars;

use Closure;

use App\Services\Admin\AdminHomeService;
use App\Services\Admin\MaintenanceService;
use App\Models\Reservation;

use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class UserSidebar extends Component
{
    // private AdminHomeService $adminHomeService;
    // private MaintenanceService $maintenanceService;

    public bool $isLoggedIn;
    public bool $isAdmin;
    public bool $hasAdminNotification;

    /**
     * Create a new component instance.
     */
    public function __construct(
        private AdminHomeService $adminHomeService,
        private MaintenanceService $maintenanceService
    ) {
        $this->isLoggedIn = Auth::check();
        $this->isAdmin = $this->checkAdmin();
        $this->hasAdminNotification = $this->checkAdminNotification();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.sidebars.user-sidebar');
    }

    private function checkAdmin(): bool
    {
        return Auth::check() && Auth::user()->role === 'master';
    }

    private function checkAdminNotification(): bool
    {
        $hasPendingReservations = $this->adminHomeService->findPendingReservations()->isNotEmpty();
        $nozzleReplaceStatus = $this->maintenanceService->judgeNozzleReplace()['status'];
        $regularCheckStatus = $this->maintenanceService->judgeRegularCheck()['status'];

        if (
            $hasPendingReservations ||
            $nozzleReplaceStatus !== 'ok' ||
            $regularCheckStatus !== 'ok'
        ) {
            return true;
        }
        return false;
    }
}
