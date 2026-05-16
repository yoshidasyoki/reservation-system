<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        if (Auth::check() && Auth::user()->role === 'master') {
            return to_route('admin.user.index');
        }

        return view('home.index');
    }
}
