@extends('default.layouts.page')
@section('sidebar')
    <x-sidebars.admin-sidebar></x-sidebars.admin-sidebar>
@endsection

@section('title', '予約管理ページ')
@section('content-title', '予約管理ページ')
@section('content')
    <div class="flex flex-col items-center my-10">
        <div class="text-md block w-1/2 max-w-3xl space-y-4">

            @if ($errors->has('status'))
                <div class="text-red-500 border border-red-700 mb-8 text-center p-2 bg-red-100 rounded">
                    ※ {{ $errors->first('status') }}
                </div>
            @endif

            <div>
                <span class="text-gray-600 mr-2">承認ステータス：</span>
                <x-status-card status="{{ $reservation->status }}"></x-status-card>
            </div>

            <div>
                <p class="text-gray-600 mb-1">タイトル</p>
                <p class="w-full disabled-form">{{ $reservation->title }}</p>
            </div>

            <div>
                <p class="block text-gray-600 mb-1">予約日時</p>
                <div class="flex items-center mb-4">
                    <span class="inline-block disabled-form mr-1">
                        {{ substr($reservation->start, 0, 10) }}
                    </span>
                    <span class="inline-block disabled-form w-16 text-center mr-2">
                        {{ substr($reservation->start, 11, 2) }}
                    </span>
                    <span>時　から</span>
                </div>

                <div class="flex items-center mb-1">
                    <span class="inline-block disabled-form mr-1">
                        {{ substr($reservation->end, 0, 10) }}
                    </span>
                    <span class="inline-block disabled-form w-16 text-center mr-2">
                        {{ substr($reservation->end, 11, 2) }}
                    </span>
                    <span>時　まで</span>
                </div>
            </div>

            <div>
                <p class="block text-gray-600 mb-2">稼働時間</p>
                <div class="flex items-center">
                    <span class="inline-block disabled-form w-16 text-center">
                        {{ intdiv($reservation->run_time, 60) }}
                    </span>
                    <span class="px-2">時間</span>
                    <span class="inline-block disabled-form w-16 text-center">
                        {{ $reservation->run_time % 60 }}
                    </span>
                    <span class="px-2">分</span>
                </div>
            </div>

            <div>
                <p class="text-gray-600 mb-1">備考欄</p>
                <textarea disabled class="disabled-form text-sm w-full h-20">{{ $reservation->comment }}</textarea>
            </div>

            <form action="{{ route('admin.reservation.update', $reservation->id) }}" method="POST">
                <div class="flex justify-between gap-3 mt-8">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="start" value="{{ $reservation->start }}">
                    <input type="hidden" name="end" value="{{ $reservation->end }}">
                    <button type="submit" name="status" value="rejected"
                        class="w-1/2 text-sm text-center cancel-btn js-reject-confirm">拒否</button>
                    <button type="submit" name="status" value="approved" class="w-1/2 text-sm exe-btn">承認</button>
                </div>
            </form>
        </div>
    </div>
    </div>
@endsection
