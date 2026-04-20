@extends('default.layouts.page')
@section('sidebar')
    <x-sidebars.admin-sidebar></x-sidebars.admin-sidebar>
@endsection

@section('title', '設定')
@section('content-title', '設定')
@section('content')
    <div class="flex justify-center">
        <div class="w-3/5 max-w-4xl py-12 text-gray-600 space-y-8">

            {{-- 承認設定欄 --}}
            <div class="border border-gray-400 rounded-lg px-6 py-4">
                <h2 class="text-xl">承認設定</h2>
                <div class="my-4">
                    <p>承認フローを切り替えることができます</p>
                    <p class="text-sm">※ 管理者による予約はすべて自動承認として扱われます</p>
                </div>

                <div class="space-y-2">
                    <div>
                        <p class="flex items-center gap-1 text-lg">
                            @if ($setting->is_auto_approval == true)
                                <i class="fa-regular fa-square-check"></i>
                            @else
                                <i class="fa-regular fa-square"></i>
                            @endif
                            <span>自動承認</span>
                        </p>
                        <p class="text-sm">※ 予約に空きがある場合は自動で予約が承認されます</p>
                    </div>

                    <div>
                        <p class="flex items-center gap-1 text-lg">
                            @if ($setting->is_auto_approval == false)
                                <i class="fa-regular fa-square-check"></i>
                            @else
                                <i class="fa-regular fa-square"></i>
                            @endif
                            <span>承認制</span>
                        </p>
                        <p class="text-sm">※ 管理者による承認が必要となります（管理者による予約は自動承認扱い）</p>
                    </div>

                </div>

            </div>

            {{-- 承認条件欄 --}}
            <div @class([
                'border',
                'border-gray-400',
                'rounded-lg',
                'px-6',
                'py-4',
                'text-gray-400' => $setting->is_auto_approval == true,
            ])>
                <h2 class="text-xl">承認条件</h2>
                <div class="my-4">
                    <p>指定の日数を超えた場合のみ承認制に切り替えることができます</p>
                    <p class="text-sm">※ 上記項目を「承認制」に設定する必要があります</p>
                </div>

                <div class="space-y-3">
                    <div>
                        <p class="flex items-center gap-1 text-lg">
                            @if ($setting->approval_condition === 'all_approval')
                                <i class="fa-regular fa-square-check"></i>
                            @else
                                <i class="fa-regular fa-square"></i>
                            @endif
                            <span>すべて承認制</span>
                        </p>
                        <p class="text-sm">※ すべての予約は管理者による承認が必要となります</p>
                    </div>

                    <div class="space-y-1">
                        <div>
                            <p class="flex items-center gap-1 text-lg">
                                @if ($setting->approval_condition === 'semi_approval')
                                    <i class="fa-regular fa-square-check"></i>
                                @else
                                    <i class="fa-regular fa-square"></i>
                                @endif
                                <span>日数指定</span>
                            </p>
                            <p class="text-sm">※ 指定日数を越える予約の場合のみ承認制とします</p>
                            <p class="text-sm">（指定日数に満たない予約は自動承認されます）</p>
                        </div>

                        <div
                        @class(['hidden' => $setting->approval_condition !== 'semi_approval'])>
                            <p class="my-2">指定日数：
                                <span class="disabled-form inline-block w-16 text-center mx-2">
                                    {{ $setting->approval_threshold_days }}
                                    @if (!$setting->approval_threshold_days)
                                        &emsp;
                                    @endif
                                </span>
                                <span>日</span>
                            </p>
                        </div>

                    </div>

                </div>

            </div>

            <div class="flex justify-between mt-8">
                <a href="{{ route('admin.setting.edit') }}" class="w-full exe-btn px-4 py-1 text-center">設定変更する</a>
            </div>
        </div>
    </div>
@endsection
