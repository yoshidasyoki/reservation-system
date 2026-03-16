@extends('default.layouts.page')
@section('title', '予約フォーム')
@section('content-title', '予約フォーム')

@section('content')
    <div class="flex flex-col items-center my-10">
        <form action="{{ route('reservation.store') }}" class="text-md block w-1/2 space-y-4" method="POST">
            @csrf

            <div>
                <label for="title" class="block text-gray-600 mb-1">タイトル</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" class="w-full input-form">
                @if ($errors->has('title'))
                    <p class="val-error">※ {{ $errors->first('title') }}</p>
                @endif
            </div>

            <div>
                <p class="block text-gray-600 mb-1">予約日時</p>

                <input type="date" id="start_day" name="start_day" class="input-form"
                value="{{ old('start_day', today()->format('Y-m-d')) }}">

                <select name="start_hour" id="start_hour" class="input-form w-16">
                    @for ($i = 0; $i < 24; $i++)
                        <option value="{{ $i }}"
                        @if ($i === (int)old('start_hour', '08')) selected @endif>
                            {{ sprintf('%02d', $i) }}
                        </option>
                    @endfor
                </select>
                <span>時</span>

                <select name="start_minute" id="start_minute" class="input-form w-16">
                    @for ($i = 0; $i < 60; $i += 30)
                        <option value="{{ $i }}"
                        @if ($i === (int)old('start_minute', '00')) selected @endif>
                            {{ sprintf('%02d', $i) }}
                        </option>
                    @endfor
                </select>
                <span>分</span>

                <span class="px-4">から</span>

                @if ($errors->has('start_datetime'))
                    <p class="val-error">※ {{ $errors->first('start_datetime') }}</p>
                @endif
            </div>

            <div>

                <input type="date" id="end_day" name="end_day" class="input-form"
                value="{{ old('end_day', today()->format('Y-m-d')) }}">

                <select name="end_hour" id="end_hour" class="input-form w-16">
                    @for ($i = 0; $i < 24; $i++)
                        <option value="{{ $i }}"
                        @if ($i === (int)old('end_hour', '17')) selected @endif>
                            {{ sprintf('%02d', $i) }}
                        </option>
                    @endfor
                </select>
                <span>時</span>

                <select name="end_minute" id="end_minute" class="input-form w-16">
                    @for ($i = 0; $i < 60; $i += 30)
                        <option value="{{ $i }}"
                        @if ($i === (int)old('end_minute', '30')) selected @endif>
                            {{ sprintf('%02d', $i) }}
                        </option>
                    @endfor
                </select>
                <span>分</span>

                <span class="px-4">まで</span>

                @if ($errors->has('end_datetime'))
                    <p class="val-error">※ {{ $errors->first('end_datetime') }}</p>
                @endif
            </div>

            <div>
                <p class="block text-gray-600">稼働時間</p>
                <p class="text-sm text-gray-500 mb-2">
                    ※ 3Dモデルの推定造形時間を入力してください<br>
                    ※ 1時間に満たない場合は「0時間●分」という形で入力ください
                </p>

                <input type="number" name="run_time_hour" min="0"
                    value="{{ old('run_time_hour') }}"
                    class="text-center input-form w-16 spin_erase">
                <span class="px-2">時間</span>
                <input type="number" name="run_time_minute" min="0" max="59"
                    value="{{ old('run_time_minute') }}"
                    class="text-center input-form w-16 spin_erase">
                <span class="px-2">分</span>

                @if ($errors->has('run_time_hour'))
                    <p class="val-error">※ {{ $errors->first('run_time_hour') }}</p>
                @elseif ($errors->has('run_time_minute'))
                    <p class="val-error">※ {{ $errors->first('run_time_minute') }}</p>
                @endif

            </div>

            <div>
                <label for="comment" class="block text-gray-600 mb-1">備考欄</label>
                <textarea name="comment" id="comment" class="input-form text-sm w-full h-20">{{ old('comment') }}</textarea>
            </div>

            <div class="flex justify-between gap-3 mt-8">
                <a href="{{ route('home') }}" class="w-1/2 text-sm text-center cancel-btn">
                    キャンセル
                </a>
                <button type="submit" class="w-1/2 text-sm exe-btn">予約</button>
            </div>
        </form>
    </div>
@endsection
