<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequests\CreateRequest;
use App\Http\Requests\UserRequests\UpdateRequest;
use App\Models\User;

class UserController extends Controller
{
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
        $form['password'] = Hash::make($request->password);

        $user = new User();
        $user->fill($form)->save();
        return redirect()->route('login')->with('success', 'ユーザ登録が完了しました。');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return view('user.show', ['user' => $user]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, string $id)
    {
        $resource = $request->query('resource');
        $whiteLists = ['personal-info', 'email', 'password'];
        if (!in_array($resource, $whiteLists)) {
            abort(404);
        }

        $user = User::findOrFail($id);
        return view("user.edit.$resource", ['user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        $resource = $request->query('resource');
        $form = $request->validated();
        $user = User::findOrFail($id);

        switch ($resource) {
            case 'personal-info':
                $user->fill($form)->save();
                return to_route('user.show', $user->id)->with('success', '更新しました');
            case 'email':
                if (!Hash::check($form['password'], $user->password)) {
                    return back()->withErrors([
                        'password' => 'パスワードが一致しません',
                    ])->withInput();
                }
                $user->fill(['email' => $form['email']])->save();
                return to_route('user.show', $user->id)->with('success', '更新しました');
            case 'password':
                if (!Hash::check($form['pres_pass'], $user->password)) {
                    return back()->withErrors([
                        'pres_pass' => 'パスワードが一致しません',
                    ])->withInput();
                }
                $hashedPass = Hash::make($form['password']);
                $user->fill(['password' => $hashedPass])->save();
                return to_route('user.show', $user->id)->with('success', '更新しました');
            default:
            abort(404);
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
