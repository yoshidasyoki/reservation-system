<?php

namespace App\Services;

use App\Exceptions\FormErrorMsgException;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use UnhandledMatchError;

class UserService
{
    public function store(array $form): User
    {
        $form['password'] = Hash::make($form['password']);

        $user = new User;
        $user->fill($form)->save();

        return $user;
    }

    public function update(string $resource, array $form, User $user): void
    {
        match ($resource) {
            'personal-info' => $this->updateUserInfo($user, $form),
            'email' => $this->updateEmail($user, $form),
            'password' => $this->updatePassword($user, $form),
            default => throw new UnhandledMatchError('Invalid resource: '.$resource)
        };
    }

    private function updateUserInfo(User $user, array $form): void
    {
        $user->fill($form)->save();
    }

    private function updateEmail(User $user, array $form): void
    {
        if (! Hash::check($form['password'], $user->password)) {
            throw new FormErrorMsgException('password', 'パスワードが一致しません');
        }
        $user->fill(['email' => $form['email']])->save();
    }

    private function updatePassword(User $user, array $form): void
    {
        if (! Hash::check($form['current_password'], $user->password)) {
            throw new FormErrorMsgException('current_password', 'パスワードが一致しません');
        }
        $hashedPass = Hash::make($form['password']);
        $user->fill(['password' => $hashedPass])->save();
    }
}
