@extends('default.layout')

@section('title', 'トップページ')
@section('content')
    <div>
        <h2>トップページ</h2>
        <x-message></x-message>
    </div>
    @if (!Auth::check())
        <a href="{{ route('login') }}">ログイン</a>
    @elseif (Auth::check())
        <form action="{{ route('logout') }}">
            <button type="submit">ログアウト</button>
        </form>
    @endif
@endsection
