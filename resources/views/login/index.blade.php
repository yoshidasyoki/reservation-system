@extends('default.layouts.card')

@section('title', 'ログイン')
@section('card-title', 'ログイン')

@section('card-content')
    @if ($errors->any())
        <div
            class="mx-auto my-4 w-full rounded-md border border-red-300 bg-red-50 px-4 py-2 text-center text-sm text-red-700">
            <p class="font-bold">ログインに失敗しました</p>
            <p class="text-sm"></p>{{ $errors->first('login') }}</p>
        </div>
    @endif

    <form action="{{ route('login.auth') }}" method="POST">
        @csrf
        <div class="my-6 space-y-2">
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
        </div>

        <button type="submit"
            class="w-full bg-sky-400 text-white font-bold py-2 rounded
                                   hover:bg-sky-500 transition-all duration-300 cursor-pointer">
            ログイン
        </button>
    </form>

    <p class="text-center mt-4">
        <a href="{{ route('user.create') }}" class="text-gray-600 hover:underline">
            新規登録はこちら
        </a>
    </p>
@endsection
