@extends('default.layouts.page')
@section('sidebar')
    <x-sidebars.admin-sidebar></x-sidebars.admin-sidebar>
@endsection

@section('title', 'メンテナンス履歴')
@section('content-title', 'メンテナンス（履歴）')

@section('content')
    <div class="flex flex-col items-center my-15 ">
        <div class="text-md block w-1/2 max-w-3xl space-y-4">

            <div class="flex items-center gap-4">
                <span class="text-gray-600 w-20">実施日時</span>
                <span class="text-lg">{{ $maintenanceRecode->maintenance_date->format('Y-m-d') }}</span>
            </div>

            <div class="flex items-center gap-4">
                <span class="text-gray-600 w-20">タイトル</span>
                <span class="text-lg">{{ $maintenanceRecode->title }}</span>
            </div>

            <div class="flex items-center gap-4">
                <span class="text-gray-600 w-20">カテゴリー</span>
                <span class="text-lg">{{ $maintenanceRecode->maintenanceCategory->name }}</span>
            </div>

            <div>
                <p class="text-gray-600 mb-1">備考欄</p>
                <p class="border border-gray-400 rounded px-4 py-2 text-sm w-full h-20 whitespace-pre-line">{{ $maintenanceRecode->comment }}</p>
            </div>

            <div class="flex justify-between w-full gap-3 mt-8">
                <a href="{{ route('admin.maintenance.index') }}" class="w-1/2 text-sm text-center cancel-btn">
                    戻る
                </a>
                <a href="{{ route('admin.maintenance.edit', $maintenanceRecode->id) }}"
                    class="w-1/2 text-sm text-center exe-btn">
                    修正する
                </a>
            </div>
        </div>

    </div>
@endsection
