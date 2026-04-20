@extends('default.layouts.page')
@section('sidebar')
    <x-sidebars.admin-sidebar></x-sidebars.admin-sidebar>
@endsection

@section('title', 'メンテナンス登録')
@section('content-title', 'メンテナンス（登録画面）')

@section('content')
    <div class="flex flex-col items-center my-15">
        <form action="{{ route('admin.maintenance.store') }}" class="text-md block w-1/2 max-w-3xl space-y-4"
            method="POST">
            @csrf

            <div>
                <div class="flex items-center gap-4">
                    <label for="maintenance_date" class="block text-gray-600 mb-1 w-20">実施日時</label>
                    <input type="date" id="maintenance_date" name="maintenance_date"
                        value="{{ old('maintenance_date', now()->format('Y-m-d')) }}" class="input-form">
                </div>
                @if ($errors->has('maintenance_date'))
                    <p class="val-error">※ {{ $errors->first('maintenance_date') }}</p>
                @endif
            </div>

            <div>
                <div class="flex items-center gap-4">
                    <label for="title" class="block text-gray-600 mb-1 w-20">タイトル</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" class="input-form">
                </div>

                @if ($errors->has('title'))
                    <p class="val-error">※ {{ $errors->first('title') }}</p>
                @endif
            </div>

            <div>
                <div class="flex items-center gap-4">
                    <label for="maintenance_category_id" class="block text-gray-600 mb-1 w-20">カテゴリー</label>
                    <select name="maintenance_category_id" id="maintenance_category_id" class="input-form">
                        <option>-- 選択してください --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('maintenance_category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @if ($errors->has('maintenance_category_id'))
                    <p class="val-error">※ {{ $errors->first('maintenance_category_id') }}</p>
                @endif
            </div>

            <div>
                <label for="comment" class="block text-gray-600 mb-1">備考欄</label>
                <textarea name="comment" id="comment" class="input-form text-sm w-full h-20">{{ old('comment') }}</textarea>
            </div>

            <div class="flex justify-between gap-3 mt-8">
                <a href="{{ route('admin.maintenance.checklist') }}" class="w-1/2 text-sm text-center cancel-btn">
                    キャンセル
                </a>
                <button type="submit" class="w-1/2 text-sm exe-btn">登録</button>
            </div>
        </form>
    </div>
@endsection
