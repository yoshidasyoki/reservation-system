<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('login.index');
    }

    public function auth(LoginRequest $request)
    {
        $form = $request->validated();

        if (Auth::attempt([
            'email' => $form['email'],
            'password' => $form['password'],
        ])) {
            $request->session()->regenerate();
            return to_route('home')->with('success', 'ログインに成功しました');
        }

        return back()->withErrors([
            'login' => 'メールアドレスまたはパスワードに誤りがあります'
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home')->with('success', 'ログアウトしました');
    }
}
