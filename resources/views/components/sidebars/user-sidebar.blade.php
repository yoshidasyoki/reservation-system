<aside class="w-64 bg-gray-800 text-gray-200 flex flex-col h-screen">

    <div class="px-8 py-6 text-lg font-bold border-b border-gray-700">
        予約ページ
    </div>

    <nav class="flex-1 p-8 space-y-1">
        <p class="text-xs text-gray-400 mb-2">メニュー</p>

        @if ($isLoggedIn)
            <a href="{{ route('home') }}" @class([
                'block',
                'px-3',
                'py-2',
                'rounded',
                'hover:bg-gray-700',
                'underline underline-offset-4' => request()->routeIs('home'),
            ])>
                トップ
            </a>
            <a href="{{ route('user.show', ['user' => Auth::id()]) }}" @class([
                'block',
                'px-3',
                'py-2',
                'rounded',
                'hover:bg-gray-700',
                'underline underline-offset-4' => request()->routeIs('user.show', 'user.edit'),
            ])>
                アカウント
            </a>
            <a href="{{ route('reservation.create') }}" @class([
                'block',
                'px-3',
                'py-2',
                'rounded',
                'hover:bg-gray-700',
                'underline underline-offset-4' => request()->routeIs('reservation.create'),
            ])>
                予約追加
            </a>
            <a href="{{ route('reservation.index') }}" @class([
                'block',
                'px-3',
                'py-2',
                'rounded',
                'hover:bg-gray-700',
                'underline underline-offset-4' => request()->routeIs(
                    'reservation.index',
                    'reservation.edit'),
            ])>
                履歴
            </a>
        @else
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded hover:bg-gray-700">
                トップ
            </a>
            <a href="{{ route('login') }}" class="block px-3 py-2 rounded hover:bg-gray-700">
                ログイン
            </a>
            <a href="{{ route('reservation.create') }}" class="block px-3 py-2 rounded hover:bg-gray-700">
                予約追加
            </a>
        @endif
    </nav>

    @if ($isLoggedIn)
        <div class="p-8 border-t border-gray-700 space-y-1">

            @if ($isAdmin)
                <a href="{{ route('admin.home') }}" class="flex items-center gap-2 px-3 py-2 rounded hover:bg-gray-700">
                    <span>管理者はこちら</span>
                    @if ($hasAdminNotification)
                        <i class="fa-solid fa-circle-exclamation text-amber-400"></i>
                    @endif
                </a>
            @endif
            <a href="{{ route('logout') }}" class="block px-3 py-2 rounded hover:bg-gray-700">
                ログアウト
            </a>

        </div>
    @endif
</aside>
