@extends('default.layouts.page')
@section('sidebar')
    @include('default.parts.admin-sidebar')
@endsection

@section('content-title', 'トップページ')
@section('content')
    <div class="flex justify-center">
        <div class="w-2/3 mt-12">
            <h2 class="text-2xl">お知らせ</h2>

            <div class="my-8">
                <h3 class="text-lg">予約管理</h3>
                <div class="my-4 border border-gray-400 rounded px-8 py-4">
                    <div class="py-0.5 flex gap-4 w-full">
                        <span class="text-gray-500 whitespace-nowrap">
                            2026/3/25 11:00
                        </span>
                        <p class="truncate">
                            山田太郎さんより承認依頼が入りました
                        </p>
                    </div>
                    <div class="py-0.5 flex gap-4 w-full">
                        <span class="text-gray-500 whitespace-nowrap">
                            2026/3/23 12:23
                        </span>
                        <p class="truncate">
                            テストさんより承認依頼が入りました
                        </p>
                    </div>
                    <div class="py-0.5 flex gap-4 w-full">
                        <span class="text-gray-500 whitespace-nowrap">
                            2026/3/22 8:33
                        </span>
                        <p class="truncate">テストさんより承認依頼が入りました</p>
                    </div>
                </div>
            </div>

            <div class="my-8">
                <h3 class="text-lg">メンテナンス管理</h3>
                <div class="my-4 border-2 border-red-500 rounded px-10 py-4">
                    <ul>
                        <li class="list-disc text-red-500">
                            1ヶ月点検を実施してください
                        </li>
                        <li class="list-disc">
                            稼働時間が間もなく1000時間に達します。フィラメント交換を推奨します
                        </li>
                        <li class="list-disc text-red-500">
                            稼働時間が1000時間を超えました。フィラメントを交換してください
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
