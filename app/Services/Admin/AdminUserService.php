<?php

namespace App\Services\Admin;

use App\Exceptions\FormErrorMsgException;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserService
{
    public function findUsers(): LengthAwarePaginator
    {
        // マスターユーザの情報はマスターユーザでログインしたときのみ表示させる
        $otherUsers = User::whereNot('id', Auth::id())->whereNot('role', 'master');
        $myUser = User::where('id', Auth::id());

        // ログイン者本人の情報がトップに来るようにデータを取得
        return $myUser->union($otherUsers)->paginate(10);
    }

    public function updateRole(User $user, array $form): void
    {
        // 分離レベルを変更するとテスト時のみエラーとなる
        // （本番環境ではSERIALIZABLEとしても正常に動作することは手動で確認済み）
        if (! App::environment('testing')) {
            DB::statement('SET TRANSACTION ISOLATION LEVEL SERIALIZABLE');
        }
        DB::transaction(function () use ($form, $user) {
            $user->update($form);
            $hasAdminAccount = User::where('role', 'admin')->exists();
            if (! $hasAdminAccount) {
                throw new FormErrorMsgException('role', '管理者が0人となるため処理を実行できません');
            }
        });
    }

    public function createTempPass(User $user): string
    {
        $tempPass = Str::random(10);
        $hashedTempPass = Hash::make($tempPass);
        $user->update(['temp_pass' => $hashedTempPass]);

        return $tempPass;
    }
}
