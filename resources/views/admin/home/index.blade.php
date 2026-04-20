@extends('default.layouts.page')
@section('sidebar')
    <x-sidebars.admin-sidebar></x-sidebars.admin-sidebar>
@endsection

@section('title', '管理者トップページ')
@section('content-title', '管理者トップページ')

@section('content')
    <div class="flex justify-center">
        <div class="w-4/5 xl:w-2/3 mt-12 max-w-5xl">
            <h2 class="text-2xl">お知らせ</h2>

            <div class="my-8">
                <h3 class="text-lg">予約管理</h3>
                <div @class([
                    'my-4',
                    'border',
                    'rounded',
                    'px-8',
                    'py-4',
                    'border-gray-400' => count($pendingReservations) == 0,
                    'border-amber-500' => count($pendingReservations) > 0,
                ])>
                    @if (count($pendingReservations) > 0)
                    <p>
                        <i class="fa-solid fa-triangle-exclamation text-amber-500"></i>
                        <span class="text-amber-600">予約の承認を実施してください</span>
                    </p>

                        @foreach ($pendingReservations as $pendingReservation)
                            <a href="{{ route('admin.reservation.edit', $pendingReservation->id) }}"
                                class="py-0.5 flex gap-4 w-full">
                                <span class="text-gray-500 whitespace-nowrap">
                                    {{ $pendingReservation->updated_at->format('Y/m/d H:i') }}
                                </span>
                                <p class="truncate hover:underline">{{ $pendingReservation->user->name }}さんより承認依頼が入りました</p>
                            </a>
                        @endforeach
                    @elseif (count($pendingReservations) === 0)
                        <p class="text-gray-500">タスクは現在ありません</p>
                    @endif
                </div>
            </div>

            @php
                $isOver = false;
                if ($nozzleReplace['status'] === 'over' || $regularCheck['status'] === 'over') {
                    $isOver = true;
                }
            @endphp

            <div class="my-8">
                <h3 class="text-lg">メンテナンス管理</h3>
                <div @class([
                    'my-4',
                    'border',
                    'rounded',
                    'px-6',
                    'py-4',
                    'border-gray-400',
                    'border-red-500' => $isOver,
                    'bg-red-50' => $isOver,
                ])>

                    <div class="flex text-gray-600 gap-1">
                        <p>定期点検　：</p>
                        @if ($regularCheck['status'] === 'near')
                            <a href="{{ route('admin.maintenance.checklist') }}">
                                <i class="fa-solid fa-triangle-exclamation text-amber-500"></i>
                                <span class="text-amber-600 hover:underline">定期点検の実施を推奨します</span>
                            </a>
                        @elseif ($regularCheck['status'] === 'over')
                            <a href="{{ route('admin.maintenance.checklist') }}">
                                <i class="fa-solid fa-circle-exclamation text-red-500"></i>
                                <span class="text-red-500 hover:underline">定期点検を実施してください</span>
                            </a>
                        @elseif ($regularCheck['status'] === 'ok')
                            <p class="text-gray-600">現在お知らせはありません</p>
                        @endif
                    </div>

                    <div class="flex text-gray-600 gap-1">
                        <p>ノズル交換：</p>
                        @if ($nozzleReplace['status'] === 'near')
                            <a href="{{ route('admin.maintenance.checklist') }}">
                                <i class="fa-solid fa-triangle-exclamation text-amber-500"></i>
                                <span class="text-amber-600 hover:underline">ノズルの交換を推奨します</span>
                            </a>
                        @elseif ($nozzleReplace['status'] === 'over')
                            <a href="{{ route('admin.maintenance.checklist') }}">
                                <i class="fa-solid fa-circle-exclamation text-red-500"></i>
                                <span class="text-red-500 hover:underline">ノズルの交換を実施してください</span>
                            </a>
                        @elseif ($nozzleReplace['status'] === 'ok')
                            <p class="text-gray-600">現在お知らせはありません</p>
                        @endif
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection
