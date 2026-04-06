<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\FormErrorMsgException;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\UserRequests\UpdateRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::paginate(10);
        return view('admin.user.index', ['users' => $users]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.show', ['user' => $user]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', ['user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        $form = $request->validated();
        $user = User::findOrFail($id);

        try {
            // 自分のアカウントは管理者権限を変更できないように制御
            if ($id == Auth::id()) {
                return redirect()->route('admin.user.edit', ['user' => $id])->withErrors(['role' => '自分の管理者権限は変更できません'])->withInput();
            }

            // 管理人(adminアカウントは除く)が0人にならないように制御

            DB::statement('SET TRANSACTION ISOLATION LEVEL SERIALIZABLE');
            DB::transaction(function () use ($form, $user) {
                $user->update($form);
                $hasAdminAccount = User::where('role', 'master')->exists();
                if (!$hasAdminAccount) {
                    throw new FormErrorMsgException('role', '管理者が0人となるため処理を実行できません');
                }
            });

            return redirect()->route('admin.user.index')->with('success', '更新が完了しました。');
        } catch (FormErrorMsgException $e) {
            return redirect()->route('admin.user.edit', ['user' => $id])->withErrors([$e->getName() => $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function regenerate(string $id)
    {
        $user = User::findOrFail($id);

        $tempPass = Str::random(10);
        $hashedTempPass = Hash::make($tempPass);
        $user->update(['temp_pass' => $hashedTempPass]);

        return view('admin.user.reissue', [
            'user' => $user,
            'tempPass' => $tempPass,
        ])->with('success', '発行が完了しました');
    }
}
