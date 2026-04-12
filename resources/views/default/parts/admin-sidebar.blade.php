<aside class="bg-gray-800 text-gray-200 flex flex-col h-screen">

    <div class="px-8 py-6 text-lg font-bold border-b border-gray-700">
        管理者ページ
    </div>

    <nav class="flex-1 p-8 space-y-1">
        <p class="text-xs text-gray-400 mb-2">メニュー</p>

        <a href="{{ route('admin.home') }}" @class([
            'block',
            'px-3',
            'py-2',
            'rounded',
            'hover:bg-gray-700',
            'underline underline-offset-4' => request()->routeIs('admin.home'),
        ])>
            トップ
        </a>
        <a href="{{ route('admin.reservation.index') }}" @class([
            'block',
            'px-3',
            'py-2',
            'rounded',
            'hover:bg-gray-700',
            'underline underline-offset-4' => request()->routeIs(
                'admin.reservation.index'),
        ])>
            予約管理
        </a>

        <div @class([
            'block',
            'px-3',
            'py-2',
            'rounded',
        ])>
            メンテナンス管理

            <a href="{{ route('admin.maintenance.checklist') }}" @class([
                'block',
                'mt-2',
                'ml-4',
                'px-3',
                'py-2',
                'rounded',
                'hover:bg-gray-700',
                'underline underline-offset-4' => request()->routeIs('admin.maintenance.checklist'),
            ])>
                チェックリスト
            </a>

            <a href="{{ route('admin.maintenance.index') }}" @class([
                'block',
                'ml-4',
                'px-3',
                'py-2',
                'rounded',
                'hover:bg-gray-700',
                'underline underline-offset-4' => request()->routeIs('admin.maintenance.index'),
            ])>
                メンテナンス履歴
            </a>

        </div>

        <a href="{{ route('admin.user.index') }}" @class([
            'block',
            'px-3',
            'py-2',
            'rounded',
            'hover:bg-gray-700',
            'underline underline-offset-4' => request()->routeIs(
                'admin.user.index'),
        ])>
            ユーザ管理
        </a>

        <a href="{{ route('admin.setting.index') }}" @class([
            'block',
            'px-3',
            'py-2',
            'rounded',
            'hover:bg-gray-700',
            'underline underline-offset-4' => request()->routeIs(
                'admin.setting.index'),
        ])>
            設定
        </a>
    </nav>

    <div class="p-8 border-t border-gray-700 space-y-1">

        <a href="{{ route('home') }}" class="block px-3 py-2 rounded hover:bg-gray-700">
            一般利用はこちら
        </a>
        <a href="{{ route('logout') }}" class="block px-3 py-2 rounded hover:bg-gray-700">
            ログアウト
        </a>

    </div>
</aside>
