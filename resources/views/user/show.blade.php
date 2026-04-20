@extends('default.layouts.page')
@section('sidebar')
    <x-sidebars.user-sidebar></x-sidebars.user-sidebar>
@endsection

@section('title', 'アカウント情報')
@section('content-title', 'アカウント情報')

@section('content')
    <div class="flex justify-center my-24">

        <div class="space-y-10 w-7/10 xl:w-3/5 max-w-3xl">

            <div class="flex justify-between border text-lg border-gray-600 rounded-md px-12 py-4">
                <div>
                    <div class="flex w-full space-x-6">
                        <p>ユーザ名：</p>
                        <p class="truncate">{{ $user->name }}</p>
                    </div>
                    <div class="flex w-full space-x-6">
                        <p>所属部署：</p>
                        <p class="truncate">{{ $user->group }}</p>
                    </div>
                </div>

                <div>
                    <form action="{{ route('user.edit', $user->id) }}">
                        <button class="cursor-pointer" type="submit" name="resource" value="personal-info">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="flex justify-between border text-lg border-gray-600 rounded-md px-12 py-4">
                <div class="flex w-full space-x-6">
                    <p>メールアドレス：</p>
                    <p class="truncate">{{ $user->email }}</p>
                </div>

                <div>
                    <form action="{{ route('user.edit', $user->id) }}">
                        <button class="cursor-pointer" type="submit" name="resource" value="email">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="flex justify-between border text-lg border-gray-600 rounded-md px-12 py-4">
                <div class="flex w-full space-x-6">
                    <p>パスワード：</p>
                    <p>・・・・・・・・・・</p>
                </div>

                <div>
                    <form action="{{ route('user.edit', $user->id) }}">
                        <button class="cursor-pointer" type="submit" name="resource" value="password">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
