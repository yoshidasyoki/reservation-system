<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ReservationRequests\ReservationRequest;
use App\Http\Requests\ReservationRequests\FetchRequest;
use App\Http\Requests\UserRequests\UpdateRequest;
use App\Services\Reservation\CreateService;
use App\Services\Reservation\UpdateService;
use App\Services\Reservation\DeleteService;
use App\Models\Reservation;
use App\Services\Reservation\FindService;
use Carbon\Carbon;
use Exception;

class ReservationController extends Controller
{
    public function __construct(
        private FindService $findService,
        private CreateService $createService,
        private UpdateService $updateService,
        private DeleteService $deleteService,
    ) {}

    public function fetchReservations(FetchRequest $request)
    {
        $queryParams = $request->validated();
        return $this->findService->fetchReservations($queryParams['start'], $queryParams['end']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = Auth::id();
        return view('reservation.index', [
            'reservations' => $this->findService->findReservationsbyUser($userId)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('reservation.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ReservationRequest $request)
    {
        $form = $request->validated();

        try {
            $this->createService->store($form);
            return to_route('home')->with('success', '処理が完了しました');
        } catch (Exception) {
            return back()->with('failure', '処理に失敗しました')->withInput();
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
        $reservation = Reservation::findOrFail($id);
        $this->authorize('update', $reservation);

        $reservationData = $this->updateService->convertToViewForm($reservation);
        return view('reservation.edit', $reservationData);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ReservationRequest $request, string $id)
    {
        $this->authorize('update', Reservation::findOrfail($id));

        $form = $request->validated();
        try {
            $this->updateService->update($form, $id);
            return to_route('reservation.index')->with('success', '変更が完了しました');
        } catch (Exception) {
            return back()->with('failure', '処理に失敗しました')->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reservation = Reservation::findOrfail($id);
        $this->authorize('delete', $reservation);

        $this->deleteService->delete($reservation);
        return to_route('reservation.index')->with('success', '取消が完了しました');
    }
}
