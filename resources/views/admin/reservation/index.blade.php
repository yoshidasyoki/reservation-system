@extends('default.layouts.page')
@section('sidebar')
    <x-sidebars.admin-sidebar></x-sidebars.admin-sidebar>
@endsection

@section('title', '予約管理ページ')
@section('content-title', '予約管理ページ')
@section('content')
    <div class="flex flex-col justify-center items-center h-full">
        @if (count($reservations) > 0)
            <div class="text-center w-full px-2 lg:px-4 xl:w-4/5 xl:px-0 max-w-5xl">
                <header class="flex items-center text-left">
                    <p class="flex-1 px-2 py-4 text-center">承認ステータス</p>
                    <p class="flex-1 px-2 py-4">
                        <x-sort sort="start" label="利用開始日時" routeName="admin.reservation.index"></x-sort>
                    </p>
                    <p class="flex-1 px-2 py-4">
                        <x-sort sort="end" label="利用終了日時" routeName="admin.reservation.index"></x-sort>
                    </p>
                    <p class="flex-1 px-2 py-4">タイトル</p>
                    <p class="flex-1 px-2">予約者</p>
                </header>

                @foreach ($reservations as $reservation)
                    <a href="{{ route('admin.reservation.edit', $reservation->id) }}">
                        <div @class([
                            'flex',
                            'w-full',
                            'my-1',
                            'rounded',
                            'text-left',
                            'cursor-pointer',
                            'hover:bg-gray-300',
                            'bg-amber-100' => $reservation->status === 'pending',
                        ])>
                            <span class="flex-1 px-2 py-1 flex justify-center items-center">
                                <x-status-card status="{{ $reservation->status }}"></x-status-card>
                            </span>
                            <span class="flex-1 px-2 py-1.5 truncate">{{ $reservation->start->format('Y-m-d H:i') }}</span>
                            <span class="flex-1 px-2 py-1.5 truncate">{{ $reservation->end->format('Y-m-d H:i') }}</span>
                            <span class="flex-1 py-1.5 truncate text-left">{{ $reservation->title }}</span>
                            <span class="flex-1 px-2 py-1.5 truncate">{{ $reservation->user->name }}</span>
                        </div>
                    </a>
                @endforeach

                {{-- 件数がページネーション数に満たない場合は空行を入れてレイアウト調整 --}}
                @for ($row = count($reservations); $row < $reservations->perPage(); $row++)
                    <div class="flex w-full my-1">
                        <span class="py-1.5">&nbsp;</span>
                    </div>
                @endfor
            </div>

            <div class="m-8">
                {{ $reservations->links() }}
            </div>
        @else
            <p class="text-xl text-gray-600">現在予約はありません</p>
        @endif

    </div>

@endsection
