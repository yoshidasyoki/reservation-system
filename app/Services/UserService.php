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

    public function update(string $resource, array $form, User $user): void
    {
        $whiteLists = ['personal-info', 'email', 'password'];
        if (!in_array($resource, $whiteLists)) {
            throw new Exception();
        }

        match ($resource) {
            'personal-info' => $this->updateUserInfo($user, $form),
            'email' => $this->updateEmail($user, $form),
            'password' => $this->updatePassword($user, $form),
        };
    }

    private function updateUserInfo(User $user, array $form): void
    {
        $user->fill($form)->save();
    }

    private function updateEmail(User $user, array $form): void
    {
        if (!Hash::check($form['password'], $user->password)) {
            throw new FormErrorMsgException('password', 'パスワードが一致しません');
        }
        $user->fill(['email' => $form['email']])->save();
    }

    private function updatePassword(User $user, array $form): void
    {
        if (!Hash::check($form['pres_pass'], $user->password)) {
            throw new FormErrorMsgException('pres_pass', 'パスワードが一致しません');
        }
        $hashedPass = Hash::make($form['password']);
        $user->fill(['password' => $hashedPass])->save();
    }
}
