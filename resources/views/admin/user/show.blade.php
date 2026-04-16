@extends('default.layouts.page')
@section('sidebar')
    <x-sidebars.admin-sidebar></x-sidebars.admin-sidebar>
@endsection

@section('title', 'ユーザ確認')
@section('content-title', 'ユーザ操作')

@section('content')
    <div class="flex flex-col items-center my-15">
        <div class="text-md block w-1/2 space-y-4">

            <div class="flex flex-col gap-1.5">
                <p class="block text-gray-600">名前</p>
                <span class="text-gray-600 border border-gray-400 rounded px-4 py-1 w-full">{{ $user->name }}</span>
            </div>

            <div class="flex flex-col gap-1.5">
                <p class="block text-gray-600">所属</p>
                <span class="text-gray-600 border border-gray-400 rounded px-4 py-1 w-full">{{ $user->group }}</span>
            </div>

            <div class="flex flex-col gap-1.5">
                <p class="block text-gray-600">メールアドレス</p>
                <span class="text-gray-600 border border-gray-400 rounded px-4 py-1 w-full">{{ $user->email }}</span>
            </div>

            <div class="my-8 space-y-5 border border-gray-400 rounded p-6">
                <div>
                    <div class="mb-2">
                        <div class="flex">
                            <span class="text-gray-600">仮パスワード：</span>

                            <form action="{{ route('admin.user.reissue', $user->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-sky-600 cursor-pointer hover:underline">
                                    <span>発行操作</span>
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </button>
                            </form>

                        </div>
                    </div>
                    <p class="text-sm text-gray-600">※ 利用者よりパスワードの再設定依頼があった場合に使用してください</p>
                </div>

                <div>
                    <div class="flex">
                        <p class="text-gray-600">権限設定：</p>
                        <div class="space-x-5 mx-8">
                            <label for="master" class="inline-flex items-center gap-1">
                                <input type="radio" name="role" id="master" value="master" disabled
                                    {{ old('role', $user->role) === 'master' ? 'checked' : '' }}
                                    class="cursor-pointer text-gray-600">
                                <span class="text-gray-600">管理者権限</span>
                            </label>
                            <label for="user" class="inline-flex items-center gap-1">
                                <input type="radio" name="role" id="user" value="user" disabled
                                    {{ old('role', $user->role) === 'user' ? 'checked' : '' }}
                                    class="cursor-pointer text-gray-600">
                                <span class="text-gray-600">利用者権限</span>
                            </label>
                        </div>
                    </div>

                    @if ($errors->has('role'))
                        <p class="flex-col text-sm text-red-500">※ {{ $errors->first('role') }}</p>
                    @endif
                </div>

            </div>


            <div class="flex justify-between gap-3 w-full">
                @if ($user->id === Auth::id())
                    <a href="{{ route('admin.user.index') }}" class="w-full text-sm text-center cancel-btn">
                        戻る
                    </a>
                @else
                    <a href="{{ route('admin.user.index') }}" class="w-1/2 text-sm text-center cancel-btn">
                        戻る
                    </a>
                    <a href="{{ route('admin.user.edit', $user->id) }}" class="w-1/2 text-sm text-center exe-btn">権限設定へ</a>
                @endif
            </div>

        </div>
    </div>
@endsection
