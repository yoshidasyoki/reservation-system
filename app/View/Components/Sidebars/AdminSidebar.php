<?php

namespace App\View\Components\Sidebars;

use App\Services\Admin\AdminHomeService;
use App\Services\Admin\MaintenanceService;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\Component;

class AdminSidebar extends Component
{
    public bool $hasPendingReservation;

    public string $maintenanceNotificationLevel;

    public bool $isAdmin;

    /**
     * Create a new component instance.
     */
    public function __construct(
        private AdminHomeService $adminHomeService,
        private MaintenanceService $maintenanceService
    ) {
        $this->hasPendingReservation = $this->checkExistPendingReservation();
        $this->maintenanceNotificationLevel = $this->judgeMaintenanceNotification();
        $this->isAdmin = Gate::allows('access-admin-only');
    }

    private function checkExistPendingReservation(): bool
    {
        $hasPendingReservations = false;
        $pendingReservations = $this->adminHomeService->findPendingReservations();
        if ($pendingReservations->total() > 0) {
            $hasPendingReservations = true;
        }

        return $hasPendingReservations;
    }

    private function judgeMaintenanceNotification(): string
    {
        $nozzleReplace = $this->maintenanceService->judgeNozzleReplace();
        $regularCheck = $this->maintenanceService->judgeRegularCheck();

        if ($this->isContainStatusOver($nozzleReplace['status'], $regularCheck['status'])) {
            return 'alert';
        } elseif ($this->isContainStatusNear($nozzleReplace['status'], $regularCheck['status'])) {
            return 'caution';
        }

        return 'ok';
    }

    private function isContainStatusOver(string ...$statuses): bool
    {
        foreach ($statuses as $status) {
            if ($status === 'over') {
                return true;
            }
        }

        return false;
    }

    private function isContainStatusNear(string ...$statuses): bool
    {
        foreach ($statuses as $status) {
            if ($status === 'near') {
                return true;
            }
        }

        return false;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.sidebars.admin-sidebar');
    }
}
