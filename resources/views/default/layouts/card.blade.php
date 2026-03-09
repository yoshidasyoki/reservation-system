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
    @vite('resources/js/calendar.js')
    <title>@yield('title')</title>
</head>

<body>
    <div class="flex justify-center">
        <x-message></x-message>
    </div>

    <div class="bg-gray-100">
        <div class="flex items-center justify-center min-h-screen">

            <div class="w-full max-w-md">
                <div class="bg-white border border-gray-200 rounded-2xl px-18 py-12 shadow">

                    <h2 class="text-center text-2xl text-gray-600 font-bold mb-6">
                        @yield('card-title')
                    </h2>

                    @yield('card-content')

                </div>
            </div>
        </div>
    </div>
</body>

</html>
