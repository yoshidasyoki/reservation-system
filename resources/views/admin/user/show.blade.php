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

                <h2>権限設定</h2>
                @if ($user->role === 'master')
                    <div class="text-gray-600 text-sm mt-1 my-3">
                        <p>このユーザはマスターユーザです</p>
                        <p>※ 登録ユーザの管理者権限に関する処理のみ可能です</p>
                        <p>※ 予約やメンテナンスの管理は行えませんのでご注意ください</p>
                    </div>
                @else
                    <div class="text-gray-600 text-sm mt-1 my-3">
                        <p>※ 管理者権限ではすべての権限を付与します</p>
                        <p>※ 利用者権限では予約権限のみ付与します</p>
                    </div>

                    <div class="flex">
                        <div class="space-x-5">
                            <label for="admin" class="cursor-pointer inline-flex items-center gap-1">
                                <input type="radio" name="role" id="admin" value="admin" disabled
                                    {{ old('role', $user->role) === 'admin' ? 'checked' : '' }} class="cursor-pointer">管理者権限
                            </label>
                            <label for="user" class="cursor-pointer inline-flex items-center gap-1">
                                <input type="radio" name="role" id="user" value="user" disabled
                                    {{ old('role', $user->role) === 'user' ? 'checked' : '' }} class="cursor-pointer">利用者権限
                            </label>
                        </div>
                    </div>
                @endif

            </div>


            <div class="flex justify-between gap-3 w-full">
                @if ($user->id === Auth::id() || $user->role === 'master')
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
