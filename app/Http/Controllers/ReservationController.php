<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ReservationRequest;
use App\Models\Reservation;
use Exception;
use PDOException;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        $form['user_id'] = Auth::id();
        $form['approval_status_id'] = 1;
        $form['run_time'] = $request->input('run_time_hour') * 60 + $request->input('run_time_minute');

        try {
            DB::statement('SET TRANSACTION ISOLATION LEVEL SERIALIZABLE');
            DB::transaction(function () use ($form) {
                $reservation = Reservation::where('start_datetime', '<', $form['end_datetime'])
                    ->where('end_datetime', '>', $form['start_datetime'])
                    ->exists();

                if ($reservation) {
                    throw new Exception();
                }

                Reservation::create($form);
            });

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
