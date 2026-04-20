@extends('default.layouts.page')
@section('sidebar')
    <x-sidebars.user-sidebar></x-sidebars.user-sidebar>
@endsection

@section('title', '予約フォーム')
@section('content-title', '予約フォーム')

@section('content')
    <div class="flex flex-col items-center my-10">
        <form action="{{ route('reservation.store') }}" class="text-md block w-1/2 max-w-3xl space-y-4" method="POST">
            @csrf

            <div>
                <label for="title" class="block mb-1">タイトル</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" class="w-full input-form">
                @if ($errors->has('title'))
                    <p class="val-error">※ {{ $errors->first('title') }}</p>
                @endif
            </div>

            <div>
                <p class="block mb-1">予約日時</p>

                <input type="date" id="start_day" name="start_day" class="input-form"
                    value="{{ old('start_day', today()->format('Y-m-d')) }}">

                <select name="start_hour" id="start_hour" class="input-form w-16">
                    @for ($i = 0; $i < 24; $i++)
                        <option value="{{ $i }}" @if ($i === (int) old('start_hour', '08')) selected @endif>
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
                    value="{{ old('end_day', today()->format('Y-m-d')) }}">

                <select name="end_hour" id="end_hour" class="input-form w-16">
                    @for ($i = 0; $i < 24; $i++)
                        <option value="{{ $i }}" @if ($i === (int) old('end_hour', '17')) selected @endif>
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

            @if (Auth::user()->role === 'master')
                <div class="my-6">
                    <p>メンテナンス予約</p>
                    <p class="text-sm">
                        ※ メンテナンスの予約を行う場合は以下の項目にチェックしてください
                    </p>

                    <div class="pt-2">
                        <input type="checkbox" name="is_maintenance" id="is_maintenance" value="1" @checked(old('is_maintenance'))>
                        <label for="is_maintenance" class="cursor-pointer">メンテナンスを実施</label>
                    </div>

                    @if ($errors->has('is_maintenance'))
                        <p class="val-error">※ {{ $errors->first('is_maintenance') }}</p>
                    @endif
                </div>
            @endif

            <div id="js-runtime-toggle">
                <p class="block">稼働時間</p>
                <p class="text-sm mb-2">
                    ※ 3Dモデルの推定造形時間を入力してください<br>
                    ※ 1時間に満たない場合は「0時間●分」という形で入力ください
                </p>

                <input type="number" name="run_time_hour" min="0" value="{{ old('run_time_hour') }}"
                    class="text-center input-form w-16 spin_erase">
                <span class="px-2">時間</span>
                <input type="number" name="run_time_minute" min="0" max="59"
                    value="{{ old('run_time_minute') }}" class="text-center input-form w-16 spin_erase">
                <span class="px-2">分</span>

                @if ($errors->has('run_time_hour'))
                    <p class="val-error">※ {{ $errors->first('run_time_hour') }}</p>
                @elseif ($errors->has('run_time_minute'))
                    <p class="val-error">※ {{ $errors->first('run_time_minute') }}</p>
                @endif

            </div>

            <div>
                <label for="comment" class="block mb-1">備考欄</label>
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
