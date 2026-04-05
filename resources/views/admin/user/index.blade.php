@extends('default.layouts.page')
@section('sidebar')
    @include('default.parts.admin-sidebar')
@endsection

@section('content-title', 'ユーザ管理')
@section('content')
    <div class="flex flex-col justify-center items-center h-full">
        @if (count($users) > 0)
            <div>
                <header class="flex px-6">
                    <p class="w-40 py-4">名前</p>
                    <p class="w-36 py-4">所属</p>
                    <p class="w-48 py-4">メールアドレス</p>
                    <p class="w-20 py-4">権限</p>
                    <p class="w-20 py-4 flex justify-center">操作</p>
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
                            <span class="w-40 py-1.5">{{ $user->name }}</span>
                            <span class="w-36 py-1.5">{{ $user->group }}</span>
                            <span class="w-48 py-1.5">{{ $user->email }}</span>
                            <span class="w-20 py-1.5">
                                {{ $user->role === 'master' ? '管理者' : '一般' }}
                            </span>
                            <span class="w-20 py-1.5 flex justify-center items-center gap-2">

                                @if ($user->id !== Auth::id())
                                    <form action="{{ route('admin.user.edit', $user->id) }}">
                                        <button type="submit">
                                            <i class="fa-regular fa-pen-to-square cursor-pointer"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="js-cancel-confirm">
                                            <i class="fa-regular fa-trash-can cursor-pointer"></i>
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
@endsection
