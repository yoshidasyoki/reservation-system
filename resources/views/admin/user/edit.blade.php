@extends('default.layouts.page')
@section('sidebar')
    @include('default.parts.admin-sidebar')
@endsection

@section('content-title', 'ユーザ操作')
@section('content')
    <div class="flex flex-col items-center my-15">
        <form action="{{ route('admin.user.update', ['user' => $user->id, 'resource' => 'admin-role']) }}"
            class="text-md block w-1/2 space-y-4" method="POST">
            @csrf
            @method('PATCH')

            <div class="flex flex-col gap-1.5">
                <p class="block text-gray-600">名前</p>
                <span class="cursor-not-allowed text-gray-600 border border-gray-400 rounded px-4 py-1 w-full">{{ $user->name }}</span>
            </div>

            <div class="flex flex-col gap-1.5">
                <p class="block text-gray-600">所属</p>
                <span class="cursor-not-allowed text-gray-600 border border-gray-400 rounded px-4 py-1 w-full">{{ $user->group }}</span>
            </div>

            <div class="flex flex-col gap-1.5">
                <p class="block text-gray-600">メールアドレス</p>
                <span class="cursor-not-allowed text-gray-600 border border-gray-400 rounded px-4 py-1 w-full">{{ $user->email }}</span>
            </div>

            <div class="my-8 space-y-5 border border-gray-300 rounded bg-white p-6">
                <div>
                    <div class="mb-2">
                        <span class="text-gray-600">仮パスワード：</span>
                        <a href="" class="text-sky-600 underline px-4">
                            <span>発行操作</span>
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    </div>
                    <p class="text-sm text-gray-600">※ 利用者よりパスワードの再設定依頼があった場合に使用してください</p>
                </div>

                <div>
                    <div class="flex">
                        <p class="text-gray-600">権限設定：</p>
                        <div class="space-x-5 mx-8">
                            <label for="master" class="cursor-pointer inline-flex items-center gap-1">
                                <input type="radio" name="role" id="master" value="master"
                                    {{ old('role', $user->role) === 'master' ? 'checked' : '' }}
                                    class="cursor-pointer">管理者権限
                            </label>
                            <label for="user" class="cursor-pointer inline-flex items-center gap-1">
                                <input type="radio" name="role" id="user" value="user"
                                    {{ old('role', $user->role) === 'user' ? 'checked' : '' }}
                                    class="cursor-pointer">利用者権限
                            </label>
                        </div>
                    </div>

                    @if ($errors->has('role'))
                        <p class="flex-col text-sm text-red-500">※ {{ $errors->first('role') }}</p>
                    @endif
                </div>

            </div>


            <div class="flex justify-between gap-3 w-full">
                <a href="{{ route('admin.user.index') }}" class="w-1/2 text-sm text-center cancel-btn">
                    キャンセル
                </a>
                <button type="submit" class="w-1/2 text-sm exe-btn">更新</button>
            </div>

        </form>
    </div>
@endsection
