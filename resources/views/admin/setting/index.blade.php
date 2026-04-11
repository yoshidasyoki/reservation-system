@extends('default.layouts.page')
@section('sidebar')
    @include('default.parts.admin-sidebar')
@endsection

@section('content-title', '設定')
@section('content')
    <div class="flex justify-center">
        <form action="{{ route('admin.setting.approval') }}" class="w-3/5 py-12 text-gray-600 space-y-8" method="POST">
            @csrf
            @method('PUT')

            {{-- 承認設定欄 --}}
            <div class="border border-gray-400 rounded-lg px-6 py-4">
                <h2 class="text-xl">承認設定</h2>
                <div class="my-4">
                    <p>承認フローを切り替えることができます</p>
                    <p class="text-sm">※ 管理者による予約はすべて自動承認として扱われます</p>
                </div>

                @if ($errors->has('is_auto_approval'))
                    <span class="text-red-500 text-sm">※ {{ $errors->first('is_auto_approval') }}</span>
                @endif

                <div class="space-y-2">
                    <div>
                        <label for="auto_approval" class="cursor-pointer flex items-center gap-1 text-lg">
                            <input type="radio" name="is_auto_approval" id="auto_approval" value="1"
                                @checked($setting->is_auto_approval == true) class="cursor-pointer">自動承認
                        </label>
                        <p class="text-sm">※ 予約に空きがある場合は自動で予約が承認されます</p>
                    </div>

                    <div>
                        <label for="manual_approval" class="cursor-pointer flex items-center gap-1 text-lg">
                            <input type="radio" name="is_auto_approval" id="manual_approval" value="0"
                                @checked($setting->is_auto_approval == false) class="cursor-pointer">承認制
                        </label>
                        <p class="text-sm">※ 管理者による承認が必要となります（管理者による予約は自動承認扱い）</p>
                    </div>

                </div>

            </div>

            {{-- 承認条件欄 --}}
            <div id="js-approval-settings" class="border border-gray-400 rounded-lg px-6 py-4">
                <h2 class="text-xl">承認条件</h2>
                <div class="my-4">
                    <p>指定の日数を超えた場合のみ承認制に切り替えることができます</p>
                    <p class="text-sm">※ 上記項目を「承認制」に設定する必要があります</p>
                </div>

                @if ($errors->has('is_input_threshold'))
                    <span class="text-red-500 text-sm">※ {{ $errors->first('is_input_threshold') }}</span>
                @endif

                <div class="space-y-3">
                    <div>
                        <label for="non_input_threshold" class="cursor-pointer flex items-center gap-1 text-lg">
                            <input type="radio" id="non_input_threshold" name="is_input_threshold" value="0"
                                @checked($setting->approval_threshold_days === 0) class="cursor-pointer">すべて承認制
                        </label>
                        <p class="text-sm">※ すべての予約は管理者による承認が必要となります</p>
                    </div>

                    <div class="space-y-1">
                        <div>
                            <label for="input_threshold" class="cursor-pointer flex items-center gap-1 text-lg">
                                <input type="radio" name="is_input_threshold" id="input_threshold" value="1"
                                    @checked($setting->approval_threshold_days !== 0) class="cursor-pointer">日数指定
                            </label>
                            <p class="text-sm">※ 指定日数を越える予約の場合のみ承認制とします</p>
                            <p class="text-sm">（指定日数に満たない予約は自動承認されます）</p>
                        </div>

                        <div id="js-input-threshold-days">
                            <label>指定したい日数値：
                                <span class="mx-2">
                                    <input type="number" name="approval_threshold_days"
                                        value="{{ old('approval_threshold_days', $setting->approval_threshold_days) }}"
                                        class="input-form w-16 text-center spin_erase" min="0">
                                </span>
                                <span>日</span>
                            </label>

                            @if ($errors->has('approval_threshold_days'))
                                <p class="text-red-500 text-sm">※ {{ $errors->first('approval_threshold_days') }}</p>
                            @endif
                        </div>

                    </div>

                </div>

            </div>

            <button type="submit" class="exe-btn px-4 py-1">登録する</button>
        </form>
    </div>
@endsection
