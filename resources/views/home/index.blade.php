@extends('default.layouts.page')
@section('sidebar')
    @include('default.parts.sidebar')
@endsection

@section('content-title', 'トップページ')

@section('content')
    <div class="flex-1 m-4">
        <div id="calendar" class="h-full"></div>
    </div>
@endsection
