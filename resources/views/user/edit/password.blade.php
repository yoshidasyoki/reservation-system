@extends('default.layouts.page')
@section('sidebar')
    <x-sidebars.user-sidebar></x-sidebars.user-sidebar>
@endsection

@section('title', 'アカウント情報の編集')
@section('content-title', 'パスワード変更')

@section('content')
    <div class="px-25 py-15 text-lg space-y-10">

        <div class="flex justify-center">
            <form action="{{ route('user.update', ['user' => $user->id, 'resource' => 'password']) }}" method="POST" class="min-w-lg">
                @csrf
                @method('PATCH')

                <div class="space-y-6 mb-10">

                    @if ($errors->any())
                        <div class="w-full rounded-md border border-red-300 bg-red-50 px-4 py-2 text-center text-red-700">
                            <p>更新に失敗しました</p>
                            <p class="text-sm">入力内容をご確認ください</p>
                        </div>
                    @endif

                    <div>
                        <label for="current_password" class="block text-gray-500 mb-2">現在のパスワード：</label>
                        <input type="password" id="current_password" name="current_password" class="w-full input-form">

                        @if ($errors->has('current_password'))
                            <p class="text-sm text-red-500">
                                ※ {{ $errors->first('current_password') }}
                            </p>
                        @endif
                    </div>

                    <div>
                        <label for="password" class="block text-gray-500 mb-2">新しいパスワード：</label>
                        <input type="password" id="password" name="password" class="w-full input-form">

                        @if ($errors->has('password'))
                            <p class="text-sm text-red-500">
                                ※ {{ $errors->first('password') }}
                            </p>
                        @endif
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-gray-500 mb-2">新しいパスワード（確認用）：</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="w-full input-form">
                    </div>

                    <div class="flex justify-between gap-3">
                        <a href="{{ route('user.show', $user->id) }}" class="w-1/2 text-sm text-center cancel-btn">キャンセル</a>
                        <button type="submit" class="w-1/2 text-sm exe-btn">
                            変更
                        </button>
                    </div>
            </form>
        </div>
    </div>
@endsection
