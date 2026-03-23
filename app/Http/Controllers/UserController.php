<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequests\CreateRequest;
use App\Http\Requests\UserRequests\UpdateRequest;
use App\Exceptions\FormErrorMsgException;
use Exception;
use App\Services\UserService;
use App\Models\User;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateRequest $request)
    {
        $form = $request->validated();

        try {
            $this->userService->store($form);
            return redirect()
                ->route('login')
                ->with('success', '登録が完了しました');
        } catch (Exception) {
            return back()
                ->with('failure', '処理に失敗しました')
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = $this->userService->show($id);
        return view('user.show', ['user' => $user]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, string $id)
    {
        $resource = $request->query('resource');
        $user = $this->userService->edit($resource, $id);
        return view("user.edit.$resource", ['user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        $form = $request->validated();

        try {
            $this->userService->update($request->query('resource'), $form, $id);
            return to_route('user.show', $id)->with('success', '更新しました');
        } catch (FormErrorMsgException $e) {
            return back()
                ->withErrors([$e->getName() => $e->getMessage()])
                ->withInput();
        } catch (Exception) {
            return back()
                ->with('failure', '処理に失敗しました')
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
