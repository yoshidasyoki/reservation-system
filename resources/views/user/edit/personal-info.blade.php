@extends('default.layouts.page')
@section('sidebar')
    <x-sidebars.user-sidebar></x-sidebars.user-sidebar>
@endsection

@section('title', 'アカウント情報の編集')
@section('content-title', 'ユーザ名・所属部署の編集')

@section('content')
    <div class="px-25 py-15 text-lg space-y-10">

        <div class="flex justify-center">
            <form action="{{ route('user.update', ['user' => $user->id, 'resource' => 'personal-info']) }}" method="POST"
                class="min-w-lg">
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
                        <label for="name" class="block text-gray-500 mb-2">ユーザ名：</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                            class="w-full input-form">
                        @if ($errors->has('name'))
                            <p class="text-sm text-red-500">
                                ※ {{ $errors->first('name') }}
                            </p>
                        @endif
                    </div>

                    <div>
                        <label for="group" class="block text-gray-500 mb-2">所属部署：</label>
                        <input type="text" id="group" name="group" value="{{ old('group', $user->group) }}"
                            class="w-full input-form">
                        @if ($errors->has('group'))
                            <p class="text-sm text-red-500">
                                ※ {{ $errors->first('group') }}
                            </p>
                        @endif
                    </div>

                </div>

                <div class="flex justify-between gap-3">
                    <a href="{{ route('user.show', $user->id) }}" class="w-1/2 text-sm text-center cancel-btn">キャンセル</a>
                    <button type="submit" class="w-1/2 text-sm exe-btn">
                        更新
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
