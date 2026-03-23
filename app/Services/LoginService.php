<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class LoginService
{
    public function attemptAuth(array $form): bool
    {
        return Auth::attempt([
            'email' => $form['email'],
            'password' => $form['password'],
        ]);
    }
}
