<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\OverlappingReservationException;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReservationRequests\ReservationRequest;
use App\Models\Reservation;
use App\Services\Admin\AdminReservationService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AdminReservationController extends Controller
{
    public function __construct(
        private AdminReservationService $adminReservationService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $reservation = $this->adminReservationService
            ->findReservations($request->input('sort'), $request->input('order'));

        return view('admin.reservation.index', [
            'reservations' => $reservation,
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
        //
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
        $reservation = Reservation::findOrfail($id);

        return view('admin.reservation.edit', ['reservation' => $reservation]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ReservationRequest $request, string $id)
    {
        $form = $request->validated();

        try {
            $message = $this->adminReservationService->updateReservationStatus($id, $form);

            Log::info('[admin-reservation] update reservation status', [
                'admin_user_id' => Auth::id(),
                'reservation_id' => $id,
                'updated_status' => $form['status'],
            ]);

            return to_route('admin.reservation.index')->with('success', $message);
        } catch (OverlappingReservationException) {
            return to_route('admin.reservation.edit', $id)->with('failure', '重複予約が存在します')->withInput();
        } catch (Exception $e) {
            Log::error('[admin-reservation] update reservation status', [
                'admin_user_id' => Auth::id(),
                'admin_user_role' => Auth::user()->role,
                'reservation_id' => $id,
                'updated_status' => $form['status'],
                'exception' => $e,
            ]);

            return back()
                ->with('failure', '処理に失敗しました')
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
