<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequests\UpdateRequest;
use App\Services\Admin\AdminUserService;
use App\Models\User;
use App\Exceptions\FormErrorMsgException;

use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function __construct(private AdminUserService $adminUserService) {}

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
            $this->adminUserService->updateRole($id, $form);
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

    public function reissue(string $id)
    {
        $user = User::findOrFail($id);
        $tempPass = $this->adminUserService->generateTempPass($user);

        return view('admin.user.reissue', [
            'user' => $user,
            'tempPass' => $tempPass,
        ]);
    }
}
