@extends('default.layouts.card')

@section('title', '新規ユーザ登録')
@section('card-title', '新規ユーザ登録')

@section('card-content')

    <form action="{{ route('user.store') }}" method="POST">
        @csrf
        <div class="my-6 space-y-2">
            <div>
                <label for="name" class="block text-sm text-gray-600 mb-1">
                    ユーザ名
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                    class="w-full input-form">
                @if ($errors->has('name'))
                    <p class="text-red-500 text-sm">※ {{ $errors->first('name') }}</p>
                @endif
            </div>

            <div>
                <label for="group" class="block text-sm text-gray-600 mb-1">
                    所属部署
                </label>
                <input type="text" id="group" name="group" value="{{ old('group') }}"
                    class="w-full input-form">
                @if ($errors->has('group'))
                    <p class="text-red-500 text-sm">※ {{ $errors->first('group') }}</p>
                @endif
            </div>

            <div>
                <label for="email" class="block text-sm text-gray-600 mb-1">
                    メールアドレス
                </label>
                <input type="text" id="email" name="email" value="{{ old('email') }}"
                    class="w-full input-form">
                @if ($errors->has('email'))
                    <p class="text-red-500 text-sm">※ {{ $errors->first('email') }}</p>
                @endif
            </div>

            <div>
                <label for="password" class="block text-sm text-gray-600 mb-1">
                    パスワード
                </label>
                <input type="password" id="password" name="password"
                    class="w-full input-form">
                @if ($errors->has('password'))
                    <p class="text-red-500 text-sm">※ {{ $errors->first('password') }}</p>
                @endif
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm text-gray-600 mb-1">
                    パスワード（確認）
                </label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                    class="w-full input-form">
            </div>
        </div>

        <button type="submit"
            class="w-full bg-sky-400 text-white font-bold py-2 rounded
                               hover:bg-sky-500 transition-all duration-300 cursor-pointer">
            登録
        </button>
    </form>
    <p class="text-center mt-4">
        <a href="{{ route('login') }}" class="text-gray-600 hover:underline">
            ログインはこちら
        </a>
    </p>
    </div>
    </div>
    </div>
    </div>

@endsection
