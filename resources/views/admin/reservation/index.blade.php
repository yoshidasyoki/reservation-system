@extends('default.layouts.page')
@section('sidebar')
    @include('default.parts.admin-sidebar')
@endsection

@section('content-title', '予約管理ページ')
@section('content')
    <div class="flex flex-col justify-center items-center h-full">
        @if (count($reservations) > 0)
            <div class="text-center">
                <header class="flex justify-center items-center">
                    <p class="w-32 py-4">承認ステータス</p>
                    <p class="w-36 py-4">利用開始日時</p>
                    <p class="w-36 py-4">利用終了日時</p>
                    <p class="w-48 py-4">タイトル</p>
                    <p class="w-32">予約者</p>
                    <p class="w-20 py-4">操作</p>
                </header>

                @foreach ($reservations as $reservation)

                    <div @class([
                        'flex',
                        'w-full',
                        'my-1',
                        'rounded',
                        'bg-amber-100' => $reservation->status === 'pending',
                    ])>
                        <span class="w-32 py-1 flex justify-center items-center">
                            <x-status-card status="{{ $reservation->status }}"></x-status-card>
                        </span>
                        <span class="w-36 py-1.5">{{ substr($reservation->start, 0, -3) }}</span>
                        <span class="w-36 py-1.5">{{ substr($reservation->end, 0, -3) }}</span>
                        <span class="w-48 py-1.5 pl-5 flex justify-start">{{ $reservation->title }}</span>
                        <span class="w-32 py-1.5">{{ $reservation->user->name }}</span>
                        <span class="w-20 py-1.5">
                            <a href="{{ route('admin.reservation.edit', $reservation->id) }}">
                                <i class="fa-regular fa-pen-to-square cursor-pointer"></i>
                            </a>
                        </span>
                    </div>
                @endforeach

                {{-- 件数がページネーション数に満たない場合は空行を入れてレイアウト調整 --}}
                @for ($row = count($reservations); $row < $reservations->perPage(); $row++)
                    <div class="flex w-full my-1">
                        <span class="w-32 py-1.5">&nbsp;</span>
                        <span class="w-36 py-1.5">&nbsp;</span>
                        <span class="w-36 py-1.5">&nbsp;</span>
                        <span class="w-48 py-1.5 pl-5">&nbsp;</span>
                        <span class="w-32 py-1.5">&nbsp;</span>
                        <span class="w-20 py-1.5">&nbsp;</span>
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
