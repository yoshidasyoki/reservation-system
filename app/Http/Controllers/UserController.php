<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequests\CreateRequest;
use App\Http\Requests\UserRequests\UpdateRequest;
use App\Models\User;
use App\Services\UserService;

use Exception;
use UnhandledMatchError;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Exceptions\FormErrorMsgException;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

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
            $user = $this->userService->store($form);

            Log::info('[user] create new user', [
                'create_user_id' => $user->id,
            ]);

            return to_route('login')
                ->with('success', '登録が完了しました');
        } catch (Exception $e) {
            Log::error('[user] create new user', [
                'exception' => $e
            ]);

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
        $user = User::findOrfail($id);
        $this->authorize('view', User::findOrfail($id));

        return view('user.show', ['user' => $user]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $this->authorize('update', $user);

        $resource = $request->query('resource');

        $whiteLists = ['personal-info', 'email', 'password'];
        if (!in_array($resource, $whiteLists)) {
            throw new NotFoundHttpException();
        }

        return view("user.edit.$resource", ['user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        $user = User::findOrfail($id);
        $this->authorize('update', $user);

        $form = $request->validated();

        try {
            $this->userService->update($request->query('resource'), $form, $user);

            Log::info('[user] update user', [
                'user_id' => $id,
                'resource' => $request->query('resource'),
            ]);

            return to_route('user.show', $id)->with('success', '更新しました');
        } catch (UnhandledMatchError $e) {

            Log::error('[user] update user by invalid request parameter', [
                'user_id' => $id,
                'resource' => $request->query('resource'),
                'exception' => $e
            ]);

            return back()
                ->with('failure', '無効なリクエストです')
                ->withInput();
        } catch (FormErrorMsgException $e) {
            return back()
                ->withErrors([$e->getName() => $e->getMessage()])
                ->withInput();
        } catch (Exception $e) {
            Log::error('[user] update user', [
                'resource' => $request->query('resource'),
                'user_id' => $id,
                'exception' => $e
            ]);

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
