<?php

namespace App\Services\Admin;

use App\Models\User;
use App\Exceptions\FormErrorMsgException;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminUserService
{
    public function updateRole(string $adminUserId, array $form)
    {
        // 自分のアカウントは管理者権限を変更できないように制御
        if ($adminUserId == Auth::id()) {
            throw new FormErrorMsgException('role', '自分の管理者権限は変更できません');
        }

        // 管理人(adminアカウントは除く)が0人にならないように制御
        $user = User::findOrfail($adminUserId);
        DB::statement('SET TRANSACTION ISOLATION LEVEL SERIALIZABLE');
        DB::transaction(function () use ($form, $user) {
            $user->update($form);
            $hasAdminAccount = User::where('role', 'master')->exists();
            if (!$hasAdminAccount) {
                throw new FormErrorMsgException('role', '管理者が0人となるため処理を実行できません');
            }
        });
    }

    public function generateTempPass(User $user): string
    {
        $tempPass = Str::random(10);
        $hashedTempPass = Hash::make($tempPass);
        $user->update(['temp_pass' => $hashedTempPass]);

        return $tempPass;
    }
}
