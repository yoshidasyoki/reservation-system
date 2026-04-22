<aside class="bg-gray-800 text-gray-200 flex flex-col h-screen">

    <div class="px-8 py-6 text-lg font-bold border-b border-gray-700">
        管理者ページ
    </div>

    <nav class="flex-1 p-8 space-y-1">
        <p class="text-xs text-gray-400 mb-2">メニュー</p>

        @if ($isAdmin)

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
                'flex',
                'gap-2',
                'items-center',
                'hover:bg-gray-700',
                'underline underline-offset-4' => request()->routeIs(
                    'admin.reservation.index',
                    'admin.reservation.edit'),
            ])>
                @if ($hasPendingReservation == true)
                    <span class="inline-block w-2 h-2 bg-amber-600 rounded-full"></span>
                @endif
                <span>予約管理</span>
            </a>

            <div @class(['block', 'px-3', 'py-2', 'rounded'])>
                メンテナンス管理

                <a href="{{ route('admin.maintenance.checklist') }}" @class([
                    'block',
                    'mt-2',
                    'ml-4',
                    'px-3',
                    'py-2',
                    'rounded',
                    'flex',
                    'gap-2',
                    'items-center',
                    'hover:bg-gray-700',
                    'underline underline-offset-4' => request()->routeIs(
                        'admin.maintenance.checklist',
                        'admin.maintenance.create'),
                ])>
                    @if ($maintenanceNotificationLevel === 'alert')
                        <span class="inline-block w-2 h-2 bg-red-500 rounded-full"></span>
                    @elseif ($maintenanceNotificationLevel === 'caution')
                        <span class="inline-block w-2 h-2 bg-amber-600 rounded-full"></span>
                    @endif
                    <span>チェックリスト</span>

                </a>

                <a href="{{ route('admin.maintenance.index') }}" @class([
                    'block',
                    'ml-4',
                    'px-3',
                    'py-2',
                    'rounded',
                    'hover:bg-gray-700',
                    'underline underline-offset-4' => request()->routeIs(
                        'admin.maintenance.index',
                        'admin.maintenance.show',
                        'admin.maintenance.edit'),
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
                    'admin.user.index',
                    'admin.user.show',
                    'admin.user.edit',
                    'admin.user.reset'),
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
                    'admin.setting.index',
                    'admin.setting.edit'),
            ])>
                設定
            </a>
        @else
            <a href="{{ route('admin.user.index') }}" @class([
                'block',
                'px-3',
                'py-2',
                'rounded',
                'hover:bg-gray-700',
                'underline underline-offset-4' => request()->routeIs(
                    'admin.user.index',
                    'admin.user.show',
                    'admin.user.edit',
                    'admin.user.reset'),
            ])>
                ユーザ管理
            </a>

        @endif
    </nav>

    <div class="p-8 border-t border-gray-700 space-y-1">

        @if ($isAdmin)
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded hover:bg-gray-700">
                一般利用はこちら
            </a>
        @endif
        <a href="{{ route('logout') }}" class="block px-3 py-2 rounded hover:bg-gray-700">
            ログアウト
        </a>

    </div>
</aside>
