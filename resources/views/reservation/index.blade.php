@extends('default.layouts.page')
@section('sidebar')
    <x-sidebars.user-sidebar></x-sidebars.user-sidebar>
@endsection

@section('title', '予約履歴')
@section('content-title', '予約履歴')

@section('content')
    <div class="flex flex-col justify-center items-center h-full">
        @if (count($reservations) > 0)
            <div class="text-center w-9/10 xl:4/5 max-w-5xl">
                <header class="flex justify-center items-center text-left">
                    <p class="flex-1 px-2 py-4 text-center">承認ステータス</p>
                    <p class="flex-1 px-2 py-4">
                        <x-sort sort="start" label="利用開始日時" routeName="reservation.index"></x-sort>
                    </p>
                    <p class="flex-1 px-2 py-4">
                        <x-sort sort="end" label="利用終了日時" routeName="reservation.index"></x-sort>
                    </p>
                    <p class="flex-1 xl:flex-2 px-2 py-4 text-left">タイトル</p>
                    <p class="w-16 text-center">削除</p>
                </header>

                @foreach ($reservations as $reservation)
                    <a href="{{ route('reservation.edit', $reservation->id) }}">
                        <div @class([
                            'flex',
                            'w-full',
                            'my-1',
                            'rounded',
                            'text-left',
                            'cursor-pointer',
                            'hover:bg-gray-300',
                        ])>

                            <span class="flex-1 px-2 py-1 flex justify-center items-center text-center">
                                <x-status-card status="{{ $reservation->status }}"></x-status-card>
                            </span>
                            <span class="flex-1 px-2 py-1.5 truncate">{{ $reservation->start->format('Y-m-d H:i') }}</span>
                            <span class="flex-1 px-2 py-1.5 truncate">{{ $reservation->end->format('Y-m-d H:i') }}</span>
                            <span class="flex-1 xl:flex-2 py-1.5 truncate text-left">{{ $reservation->title }}</span>
                            <span class="w-16 flex justify-center items-center">
                                <form action="{{ route('reservation.destroy', $reservation->id) }}" method="POST" class="js-cancel-confirm">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </i>
                            </span>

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
    </div>
@endsection
