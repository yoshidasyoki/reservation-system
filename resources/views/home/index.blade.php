@extends('default.layouts.page')
@section('sidebar')
    <x-sidebars.user-sidebar></x-sidebars.user-sidebar>
@endsection

@section('title', 'トップページ')
@section('content-title', 'トップページ')

@section('content')
    <div class="flex-1 m-4">
        <div id="calendar" class="h-full"></div>
    </div>
@endsection
