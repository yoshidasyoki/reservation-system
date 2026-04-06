@extends('default.layouts.card')

@section('title', 'パスワード再発行')
@section('card-title', 'パスワード再発行')

@section('card-content')
    {{-- @if ($errors->any())
        <div
            class="mx-auto my-4 w-full rounded-md border border-red-300 bg-red-50 px-4 py-2 text-center text-sm text-red-700">
            <p class="font-bold">ログインに失敗しました</p>
            <p class="text-sm"></p>{{ $errors->first('login') }}</p>
        </div>
    @endif --}}

    <form action="{{ route('login.reissue', ['resource' => 'password-reissue']) }}" method="POST" class="text-sm text-gray-600 my-6 space-y-3" method="POST">
        @csrf
        @method('PATCH')

        <div>
            <p>① 管理者へパスワード失念の旨を連絡ください</p>
        </div>

        <div>
            <p class="mb-1">② メールアドレスを入力ください</p>
            <input type="text" id="email" name="email" value="{{ old('email') }}" class="w-full input-form">
            @if ($errors->has('email'))
                <p class="val-error">※ {{ $errors->first('email') }}</p>
            @endif
        </div>

        <div>
            <p class="mb-1">③ 仮パスワードを入力ください</p>
            <input type="password" id="temp_pass" name="temp_pass" class="w-full input-form">
            @if ($errors->has('temp_pass'))
                <p class="val-error">※ {{ $errors->first('temp_pass') }}</p>
            @endif
        </div>

        <div>
            <p class="mb-1">④ 新しいパスワードを入力ください</p>
            <div class="flex flex-col gap-2">
                <input type="password" id="password" name="password" class="w-full input-form">

                <input type="password" id="password_confirmation" name="password_confirmation" class="w-full input-form" placeholder="※ 確認入力用">
            </div>
            @if ($errors->has('password'))
                <p class="val-error">※ {{ $errors->first('password') }}</p>
            @endif
        </div>

        <button type="submit" class="w-full exe-btn">
            パスワード再設定
        </button>
    </form>

    <div class="text-center text-gray-600">
        <a href="{{ route('login') }}" class="hover:underline">ログインフォームへ戻る</a>
    </div>
@endsection
