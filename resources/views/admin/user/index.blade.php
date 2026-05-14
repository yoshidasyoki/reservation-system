@extends('default.layouts.page')
@section('sidebar')
    <x-sidebars.admin-sidebar></x-sidebars.admin-sidebar>
@endsection

@section('title', 'ユーザ管理ページ')
@section('content-title', 'ユーザ管理')
@section('content')
    <div class="flex flex-col justify-center items-center h-full">
        <div class="w-full px-10 lg:w-7/8 lg:px-0 xl:w-4/5 max-w-5xl">

            @if (count($users) > 0)
                <div>
                    <header class="flex px-6">
                        <p class="flex-1 py-4">名前</p>
                        <p class="flex-1 py-4">所属</p>
                        <p class="flex-2 py-4">メールアドレス</p>
                        <p class="w-50 py-4 text-center">権限</p>
                        <p class="w-12 py-4 text-center">操作</p>
                    </header>

                    @foreach ($users as $row => $user)
                        <a href="{{ route('admin.user.show', $user->id) }}">
                            <div @class([
                                'flex',
                                'w-full',
                                'px-6',
                                'py-0.5',
                                'rounded',
                                'hover:bg-gray-300',
                                'bg-stone-200' => $row % 2 === 0,
                            ])>
                                <span class="flex-1 py-1.5 truncate">{{ $user->name }}</span>
                                <span class="flex-1 py-1.5 truncate">{{ $user->group }}</span>
                                <span class="flex-2 py-1.5 truncate">{{ $user->email }}</span>
                                <span class="w-50 py-1.5 text-center">
                                    @if ($user->role === 'master')
                                        <span class="text-sm text-gray-800">※ ユーザ権限管理のみ可</span>
                                    @else
                                    <div class="flex gap-3 items-center justify-center">
                                        <div>
                                            <i class="fa-regular fa-square-check"></i>
                                            <span>一般</span>
                                        </div>
                                        <div>
                                            @if ($user->role === 'admin')
                                                <i class="fa-regular fa-square-check"></i>
                                            @else
                                                <i class="fa-regular fa-square text-gray-400"></i>
                                            @endif
                                            <span @class(['text-gray-400' => $user->role === 'user'])>管理者</span>
                                        </div>
                                    </div>
                                    @endif
                                </span>

                                <span class="w-12 py-1.5 flex justify-center items-center gap-2">
                                    @if ($user->id !== Auth::id() && $user->role !== 'master')
                                        <form action="{{ route('admin.user.edit', $user->id) }}">
                                            <button type="submit">
                                                <i class="fa-regular fa-pen-to-square cursor-pointer"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="js-disable-account-confirm cursor-pointer">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endif
                                </span>

                            </div>
                        </a>
                    @endforeach

                    {{-- 件数がページネーション数に満たない場合は空行を入れてレイアウト調整 --}}
                    @for ($row = count($users); $row < $users->perPage(); $row++)
                        <div class="flex w-full my-1">
                            <span class="py-1.5">&nbsp;</span>
                        </div>
                    @endfor
                </div>

                <div class="m-8">
                    {{ $users->links() }}
                </div>
            @else
                <p class="text-xl text-gray-600">ユーザ情報はありません</p>
            @endif

        </div>
    </div>
@endsection
