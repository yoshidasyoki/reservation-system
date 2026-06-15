<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\FormErrorMsgException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRoleRequest;
use App\Models\User;
use App\Services\Admin\AdminUserService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AdminUserController extends Controller
{
    public function __construct(private AdminUserService $adminUserService) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Log::info('[view] access to admin.user.index', [
            'admin_user_id' => Auth::id(),
        ]);

        return view('admin.user.index', ['users' => $this->adminUserService->findUsers()]);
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
        $this->authorize('adminView', $user);

        Log::info('[view] access to admin.user.show', [
            'admin_user_id' => Auth::id(),
        ]);

        return view('admin.user.show', ['user' => $user]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        $this->authorize('changeRole', $user);

        Log::info('[view] access to admin.user.edit', [
            'admin_user_id' => Auth::id(),
        ]);

        return view('admin.user.edit', ['user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRoleRequest $request, string $id)
    {
        $form = $request->validated();

        // 管理人(adminアカウントは除く)が0人にならないように自分の権限は操作不能に制御
        $user = User::findOrfail($id);
        $this->authorize('changeRole', $user);

        try {
            $this->adminUserService->updateRole($user, $form);

            Log::info('[admin-user] update user role', [
                'admin_user_id' => Auth::id(),
                'target_user_id' => $user->id,
                'updated_role' => $form['role'],
            ]);

            return to_route('admin.user.index')
                ->with('success', '更新が完了しました。');
        } catch (FormErrorMsgException $e) {
            Log::warning('[admin-user] update user role', [
                'admin_user_id' => Auth::id(),
                'admin_user_role' => Auth::user()->role,
                'target_user_id' => $user->id,
                'target_user_role' => $user->role,
                'updated_role' => $form['role'],
                'exception' => $e->getMessage(),
            ]);

            return to_route('admin.user.edit', ['user' => $id])
                ->with('failure', '登録に失敗しました')
                ->withErrors([$e->getName() => $e->getMessage()])
                ->withInput();
        } catch (Exception $e) {
            Log::error('[admin-user] update user role', [
                'admin_user_id' => Auth::id(),
                'admin_user_role' => Auth::user()->role,
                'target_user_id' => $user->id,
                'target_user_role' => $user->role,
                'updated_role' => $form['role'],
                'exception' => $e,
            ]);

            return to_route('admin.user.edit', ['user' => $id])
                ->with('failure', '登録に失敗しました')
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrfail($id);
        $this->authorize('disableAccount', $user);

        try {
            $user->delete();

            Log::info('[admin-user] account disable', [
                'admin_user_id' => Auth::id(),
                'admin_user_role' => Auth::user()->role,
                'target_user_id' => $user->id,
                'target_user_role' => $user->role,
            ]);

            return to_route('admin.user.index')
                ->with('success', '無効化が完了しました');
        } catch (Exception $e) {
            Log::error('[admin-user] account disable', [
                'admin_user_id' => Auth::id(),
                'admin_user_role' => Auth::user()->role,
                'target_user_id' => $user->id,
                'target_user_role' => $user->role,
                'exception' => $e,
            ]);

            return to_route('admin.user.index')
                ->with('failure', '処理に失敗しました');
        }
    }

    public function reset(string $id)
    {
        $user = User::findOrFail($id);

        try {
            $tempPass = $this->adminUserService->createTempPass($user);

            Log::info('[admin-user] password reset', [
                'admin_user_id' => Auth::id(),
                'admin_user_role' => Auth::user()->role,
                'target_user_id' => $user->id,
                'target_user_role' => $user->role,
            ]);

            return view('admin.user.reset', [
                'user' => $user,
                'tempPass' => $tempPass,
            ]);
        } catch (Exception $e) {
            Log::error('[admin-user] password reset', [
                'admin_user_id' => Auth::id(),
                'admin_user_role' => Auth::user()->role,
                'target_user_id' => $user->id,
                'target_user_role' => $user->role,
                'exception' => $e,
            ]);

            return to_route('admin.user.edit', $user->id)
                ->with('failure', '処理に失敗しました');
        }
    }
}
