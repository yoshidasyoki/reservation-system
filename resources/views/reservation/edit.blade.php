@extends('default.layouts.page')
@section('sidebar')
    <x-sidebars.user-sidebar></x-sidebars.user-sidebar>
@endsection

@section('title', '変更フォーム')
@section('content-title', '変更フォーム')

@section('content')
    <div class="flex flex-col items-center my-10">
        <div class="w-1/2 max-w-3xl">

            <form action="{{ route('reservation.update', ['reservation' => $reservation->id]) }}"
                class="text-md block space-y-4" method="POST">
                @csrf
                @method('PATCH')

                <div>
                    <label for="title" class="block text-gray-600 mb-1">タイトル</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $reservation->title) }}"
                        class="w-full input-form">
                    @if ($errors->has('title'))
                        <p class="val-error">※ {{ $errors->first('title') }}</p>
                    @endif
                </div>

                <div>
                    <p class="block text-gray-600 mb-1">予約日時</p>

                    <input type="date" id="start_day" name="start_day" class="input-form"
                        value="{{ old('start_day', $start['day']) }}">

                    <select name="start_hour" id="start_hour" class="input-form w-16">
                        @for ($i = 0; $i < 24; $i++)
                            <option value="{{ $i }}" @if ($i === $start['hour']) selected @endif>
                                {{ sprintf('%02d', $i) }}
                            </option>
                        @endfor
                    </select>
                    <span>時</span>

                    <span class="px-4">から</span>

                    @if ($errors->has('start'))
                        <p class="val-error">※ {{ $errors->first('start') }}</p>
                    @endif
                </div>

                <div>

                    <input type="date" id="end_day" name="end_day" class="input-form"
                        value="{{ old('end_day', $end['day']) }}">

                    <select name="end_hour" id="end_hour" class="input-form w-16">
                        @for ($i = 0; $i < 24; $i++)
                            <option value="{{ $i }}" @if ($i === $end['hour']) selected @endif>
                                {{ sprintf('%02d', $i) }}
                            </option>
                        @endfor
                    </select>
                    <span>時</span>

                    <span class="px-4">まで</span>

                    @if ($errors->has('end'))
                        <p class="val-error">※ {{ $errors->first('end') }}</p>
                    @endif
                </div>

                @if ($reservation->is_maintenance)
                    <input type="checkbox" name="is_maintenance" value="1" checked hidden>
                    <input type="number" name="run_time_hour" value="0" hidden>
                    <input type="number" name="run_time_minute" value="0" hidden>
                @else
                    <div>
                        <p class="block text-gray-600">稼働時間</p>
                        <p class="text-sm text-gray-500 mb-2">
                            ※ 3Dモデルの推定造形時間を入力してください<br>
                            ※ 1時間に満たない場合は「0時間●分」という形で入力ください
                        </p>

                        <input type="number" name="run_time_hour" min="0"
                            value="{{ old('run_time_hour', $runTime['hour']) }}"
                            class="text-center input-form w-16 spin_erase">
                        <span class="px-2">時間</span>
                        <input type="number" name="run_time_minute" min="0" max="59"
                            value="{{ old('run_time_minute', $runTime['minute']) }}"
                            class="text-center input-form w-16 spin_erase">
                        <span class="px-2">分</span>

                        @if ($errors->has('run_time_hour'))
                            <p class="val-error">※ {{ $errors->first('run_time_hour') }}</p>
                        @elseif ($errors->has('run_time_minute'))
                            <p class="val-error">※ {{ $errors->first('run_time_minute') }}</p>
                        @endif

                    </div>
                @endif


                <div>
                    <label for="comment" class="block text-gray-600 mb-1">備考欄</label>
                    <textarea name="comment" id="comment" class="input-form text-sm w-full h-20">{{ old('comment', $reservation->comment) }}</textarea>
                </div>

                <div class="flex justify-between gap-3 mt-8">
                    <a href="{{ route('reservation.index') }}" class="w-1/2 text-sm text-center cancel-btn">
                        戻る
                    </a>
                    <button type="submit" class="w-1/2 text-sm exe-btn js-update-confirm">変更</button>
                </div>
            </form>

            <form action="{{ route('reservation.destroy', $reservation->id) }}" class="my-4" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit" class="text-left text-red-500 cursor-pointer hover:underline js-cancel-confirm">
                    ※ 予約取消しはこちらをクリック
                </button>
            </form>

        </div>
    </div>

    </div>
@endsection
