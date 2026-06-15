<?php

namespace App\Http\Controllers;

use App\Exceptions\FormErrorMsgException;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\UserRequests\UpdateRequest;
use App\Models\User;
use App\Services\LoginService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function __construct(private LoginService $loginService) {}

    public function index()
    {
        return view('login.index');
    }

    public function auth(LoginRequest $request)
    {
        $form = $request->validated();

        try {
            if ($this->loginService->attemptAuth($form)) {
                // 仮パスワード発行後に思い出してログインできた場合は安全性のため仮パスワードは破棄する
                $user = User::where('email', $form['email'])->first();
                $user->update(['temp_pass' => null]);

                $request->session()->regenerate();

                Log::info('[login] success authorization', [
                    'user_id' => Auth::id(),
                ]);

                return redirect()->intended(route('home'))
                    ->with('success', 'ログインに成功しました');
            }

            return redirect()->route('login')->withErrors([
                'login' => 'メールアドレスまたはパスワードに誤りがあります',
            ])->withInput();
        } catch (Exception $e) {
            Log::error('[login] auth process', [
                'exception' => $e,
            ]);
        }
    }

    public function logout(Request $request)
    {
        Log::info('[login] requested logout', [
            'user_id' => Auth::id(),
        ]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home')->with('success', 'ログアウトしました');
    }

    public function reset()
    {
        return view('login.reset');
    }

    public function regenerate(UpdateRequest $request)
    {
        $form = $request->validated();

        try {
            $user = User::where('email', $form['email'])->first();
            if (! $user) {
                throw new FormErrorMsgException('email', '照合に失敗しました');
            }

            if (! Hash::check($form['temp_pass'], $user->temp_pass)) {
                throw new FormErrorMsgException('temp_pass', '仮パスワードの値が異なります');
            }

            $setData = [
                'password' => Hash::make($form['password']),
                'temp_pass' => null,
            ];
            $user->update($setData);

            return to_route('login')->with('success', '再設定が完了しました');
        } catch (FormErrorMsgException $e) {
            return to_route('login.reset')->withErrors([$e->getName() => $e->getMessage()])->withInput();
        } catch (Exception $e) {
            Log::error('[login] password reset', [
                'exception' => $e,
            ]);

            return to_route('login.reset')->with('failure', '処理に失敗しました')->withInput();
        }
    }
}
