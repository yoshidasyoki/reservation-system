@extends('default.layouts.page')
@section('sidebar')
    <x-sidebars.admin-sidebar></x-sidebars.admin-sidebar>
@endsection

@section('title', 'メンテナンスページ')
@section('content-title', 'メンテナンス（履歴）')
@section('content')
    <div class="flex flex-col justify-center items-center h-full">

        @if (count($maintenanceRecodes) > 0)
            <div class="w-7/8 lg:px-0 xl:w-4/5  max-w-5xl">
                <header class="flex text-left">
                    <p class="w-32 py-4 text-center">実施日</p>
                    <p class="flex-2 py-4 text-left">タイトル</p>
                    <p class="flex-2 py-4">分類</p>
                    <p class="flex-2 py-4">実施者</p>
                    <p class="flex-1 py-4 text-center">操作</p>
                </header>

                @foreach ($maintenanceRecodes as $row => $maintenanceRecode)
                    <a href="{{ route('admin.maintenance.show', $maintenanceRecode->id) }}">
                        <div @class([
                            'flex',
                            'w-full',
                            'py-0.5',
                            'text-left',
                            'rounded',
                            'hover:bg-gray-300',
                            'bg-stone-200' => $row % 2 === 0,
                        ])>
                            <span
                                class="w-32 py-1.5 text-center truncate">{{ $maintenanceRecode->maintenance_date->format('Y-m-d') }}</span>
                            <span class="flex-2 py-1.5 truncate text-left">{{ $maintenanceRecode->title }}</span>
                            <span class="flex-2 py-1.5 truncate">{{ $maintenanceRecode->maintenanceCategory->name }}</span>
                            <span class="flex-2 py-1.5 text-left truncate">{{ $maintenanceRecode->user->name }}</span>
                            <span class="flex-1 py-1.5 truncate flex justify-center items-center gap-3">

                                <form action="{{ route('admin.maintenance.edit', $maintenanceRecode->id) }}">
                                    <button type="submit">
                                        <i class="fa-regular fa-pen-to-square cursor-pointer"></i>
                                    </button>
                                </form>

                                <form action="{{ route('admin.maintenance.destroy', $maintenanceRecode->id) }}"
                                    method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="js-cancel-confirm">
                                        <i class="fa-regular fa-trash-can cursor-pointer"></i>
                                    </button>
                                </form>
                            </span>
                        </div>
                    </a>
                @endforeach

                {{-- 件数がページネーション数に満たない場合は空行を入れてレイアウト調整 --}}
                @for ($row = count($maintenanceRecodes); $row < $maintenanceRecodes->perPage(); $row++)
                    <div class="flex w-full my-1">
                        <span class="w-full py-1.5">&nbsp;</span>
                    </div>
                @endfor
            </div>

            <div class="m-8">
                {{ $maintenanceRecodes->links() }}
            </div>
        @else
            <p class="text-xl text-gray-600">メンテナンス履歴はありません</p>
        @endif

    </div>
@endsection
