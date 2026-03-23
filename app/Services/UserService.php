<?php

namespace App\Services;

use App\Models\User;
use Exception;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Exceptions\FormErrorMsgException;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function store(array $form): void
    {
        $form['password'] = Hash::make($form['password']);

        $user = new User();
        $user->fill($form)->save();
    }

    public function show(string $userId): User
    {
        return User::findOrFail($userId);
    }

    public function edit(string $resource, string $userId): User
    {
        $whiteLists = ['personal-info', 'email', 'password'];
        if (!in_array($resource, $whiteLists)) {
            throw new NotFoundHttpException();
        }

        return User::findOrFail($userId);
    }

    public function update(string $resource, array $form, string $userId): void
    {
        $user = User::findOrFail($userId);

        switch ($resource) {
            case 'personal-info':
                $user->fill($form)->save();
                break;

            case 'email':
                if (!Hash::check($form['password'], $user->password)) {
                    throw new FormErrorMsgException('password', 'パスワードが一致しません');
                }
                $user->fill(['email' => $form['email']])->save();
                break;

            case 'password':
                if (!Hash::check($form['pres_pass'], $user->password)) {
                    throw new FormErrorMsgException('pres_pass', 'パスワードが一致しません');
                }
                $hashedPass = Hash::make($form['password']);
                $user->fill(['password' => $hashedPass])->save();
                break;

            default:
                throw new Exception;
        }
    }
}
