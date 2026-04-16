@extends('default.layouts.page')
@section('sidebar')
    <x-sidebars.admin-sidebar></x-sidebars.admin-sidebar>
@endsection

@section('title', 'パスワード再発行')
@section('content-title', 'パスワード再発行')

@section('content')
    <div class="flex flex-col items-center my-15">
        <div class="block w-1/2 space-y-4">

            <div class="my-6 flex items-center text-lg">
                <span class="text-gray-600 pr-2">対象ユーザ：</span>
                <span class="border border-gray-400 rounded flex-1 px-2 py-1">{{ $user->name }}</span>
            </div>

            <div class="text-gray-600">

                <div class="mt-2">
                    <p>再設定用の仮パスワードを発行しました。</p>
                    <p>仮パスワードは、</p>
                </div>

                <div class="my-3">
                    <div class="input-form flex justify-between items-center text-lg text-gray-800">
                        <p id="js-clipboard-target">{{ $tempPass }}</p>
                        <i id="js-clipboard-btn" class="fa-regular fa-copy cursor-pointer"></i>
                    </div>

                    <div id="js-coppied-message" class="text-green-600 hidden">
                        <i class="fa-regular fa-circle-check"></i>
                        <span>グリップボードにコピーしました</span>
                    </div>
                </div>

                <p>です。</p>
            </div>

            <div class="border border-gray-400 rounded-lg p-4 mb-10">
                <h2 class="text-gray-600">※ 注意事項</h2>
                <ul class="text-gray-600 list-disc list-inside py-2">
                    <li>仮パスワード発行後はTeams等で利用者にお伝えください。</li>
                    <li>発行後は速やかに再設定していただくよう依頼してください。</li>
                </ul>
            </div>

            <div class="flex justify-between gap-3 w-full">
                <a href="{{ route('admin.user.show', $user->id) }}" class="w-1/2 text-sm text-center cancel-btn">
                    戻る
                </a>

                <form action="{{ route('admin.user.reissue', $user->id) }}" method="POST" class="w-1/2">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="w-full text-sm text-center exe-btn">
                        再度発行する
                    </button>
                </form>
            </div>

        </div>
    </div>
@endsection
