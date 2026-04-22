<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservationRequests\ReservationRequest;
use App\Http\Requests\ReservationRequests\FetchRequest;

use App\Services\ReservationService;
use App\Models\Reservation;

use App\Exceptions\OverlappingReservationException;
use Exception;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(
        private ReservationService $reservationService,
    ) {}

    // 非同期処理によるリクエストを扱う（トップ画面に表示されている月の予約情報を取得する処理）
    public function fetchReservations(FetchRequest $request)
    {
        $queryParams = $request->validated();
        return $this->reservationService->fetchReservations($queryParams['start'], $queryParams['end']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();
        return view('reservation.index', [
            'reservations' => $this->reservationService->findReservationsByUser($userId, $request->input('sort'), $request->input('order')),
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

        // 管理者以外のユーザがメンテナンス予約をした場合はエラーとして扱う
        if ($form['is_maintenance'] == true) {
            Gate::authorize('access-admin-only');
        }

        try {
            $this->reservationService->store($form);
            return to_route('home')->with('success', '処理が完了しました');
        } catch (OverlappingReservationException) {
            return to_route('reservation.create')->with('failure', '既に予約が入っています')->withInput();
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

        $reservationData = $this->reservationService->convertToViewForm($reservation);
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
            $this->reservationService->update($form, $id);
            return to_route('reservation.index')->with('success', '変更が完了しました');
        } catch (OverlappingReservationException) {
            return to_route('reservation.edit', $id)->with('failure', '既に予約が入っています')->withInput();
        } catch (Exception) {
            return to_route('reservation.edit', $id)->with('failure', '処理に失敗しました')->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reservation = Reservation::findOrfail($id);
        $this->authorize('delete', $reservation);

        try {
            $reservation->delete();
            return to_route('reservation.index')->with('success', '取消が完了しました');
        } catch (Exception) {
            return back()->with('failure', '処理に失敗しました');
        }
    }
}
