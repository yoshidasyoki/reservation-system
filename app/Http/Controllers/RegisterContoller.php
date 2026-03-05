<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use App\Models\User;

class RegisterContoller extends Controller
{
    public function index()
    {
        return view('registration.index');
    }

    public function store(RegisterRequest $request)
    {
        $form = $request->validated();
        $form['password'] = Hash::make($request->password);

        $user = new User();
        $user->fill($form)->save();
        return redirect()->route('login')->with('success', 'ユーザ登録が完了しました。');
    }
}
