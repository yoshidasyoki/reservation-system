@extends('default.layout')

@section('title', 'トップページ')
@section('content')

<div class="flex h-screen overflow-hidden">
    @include('default.sidebar')

    <div class="flex flex-col flex-1 bg-gray-100">

        <header class="p-5 border-b border-gray-400">
            <h2 class="px-6 text-2xl text-gray-600">トップページ</h2>
        </header>

        <main class="flex-1 p-10 overflow-auto">
            <div id="calendar"></div>
        </main>

    </div>

</div>

@endsection
