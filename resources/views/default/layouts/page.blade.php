<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://unpkg.com/sanitize.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
    @vite('resources/js/calendar.js')
    <title>@yield('title')</title>
</head>

<body>
    <div class="flex justify-center">
        <x-message></x-message>
    </div>

    <div class="flex h-screen overflow-hidden">
        {{-- サイドバー --}}
        @include('default.parts.sidebar')

        {{-- メインコンテンツ --}}
        <div class="flex flex-col flex-1 bg-gray-100">
            <header class="p-5 border-b border-gray-400">
                <h2 class="px-6 text-2xl text-gray-600">@yield('content-title')</h2>
            </header>

            <main class="overflow-auto">
                @yield('content')
            </main>

        </div>

    </div>
</body>

</html>
