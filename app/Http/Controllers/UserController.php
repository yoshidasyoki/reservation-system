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
        return view('user.registration.index');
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
        return redirect()->route('login')->with('success', '登録が完了しました。');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return view('user.account.index', ['user' => $user]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id, Request $request)
    {
        $user = User::findOrFail($id);
        $resource = $request->query('resource');

        $whiteLists = ['personal-info', 'email', 'password'];
        if (!in_array($resource, $whiteLists)) {
            abort(404);
        }

        return view('user.edit.' . $resource, ['user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(string $id, UpdateRequest $request)
    {
        $form = $request->validated();
        $resource = $request->query('resource');

        $user = User::findOrFail($id);

        switch ($resource) {
            case 'personal-info':
                $user->fill($form)->save();
                break;

            case 'email':
                if (!Hash::check($form['password'], $user->password)) {
                    return back()->withErrors([
                        'password' => 'パスワードが一致しません'
                    ])->withInput();
                }
                $form['password'] = Hash::make($form['password']);
                $user->fill($form)->save();
                break;

            case 'password':
                if (!Hash::check($form['pres_pass'], $user->password)) {
                    return back()->withErrors([
                        'pres_pass' => 'パスワードが一致しません'
                    ])->withInput();
                }
                $form['password'] = Hash::make($form['password']);
                $user->fill($form)->save();
                break;
            default:
                abort(404);
        }

        return to_route('user.show', $user->id)->with('success', '更新が完了しました');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
