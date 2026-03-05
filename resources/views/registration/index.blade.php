<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://unpkg.com/sanitize.css" rel="stylesheet" />
    @vite('resources/css/app.css')
    <title>ユーザ登録</title>
</head>

<body class="bg-gray-100">
    <div class="flex items-center justify-center min-h-screen">
        <div class="w-full max-w-md">
            <div class="bg-white border border-gray-200 rounded-2xl px-12 py-8 shadow">
                <h2 class="text-center text-2xl text-gray-600 font-bold mb-6">
                    新規ユーザ登録
                </h2>

                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="my-6 space-y-2">
                        <div>
                            <label for="name" class="block text-sm text-gray-600 mb-1">
                                ユーザ名
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                class="w-full bg-gray-50 rounded px-3 py-1 border border-gray-300
                                       focus:outline-none focus:ring-2 focus:ring-gray-300">
                            @if ($errors->has('name'))
                                <p class="text-red-500 text-sm">※ {{ $errors->first('name') }}</p>
                            @endif
                        </div>

                        <div>
                            <label for="group" class="block text-sm text-gray-600 mb-1">
                                所属部署
                            </label>
                            <input type="text" id="group" name="group" value="{{ old('group') }}"
                                class="w-full bg-gray-50 rounded px-3 py-1 border border-gray-300
                                       focus:outline-none focus:ring-2 focus:ring-gray-300">
                            @if ($errors->has('group'))
                                <p class="text-red-500 text-sm">※ {{ $errors->first('group') }}</p>
                            @endif
                        </div>

                        <div>
                            <label for="email" class="block text-sm text-gray-600 mb-1">
                                メールアドレス
                            </label>
                            <input type="text" id="email" name="email" value="{{ old('email') }}"
                                class="w-full bg-gray-50 rounded px-3 py-1 border border-gray-300
                                       focus:outline-none focus:ring-2 focus:ring-gray-300">
                            @if ($errors->has('email'))
                                <p class="text-red-500 text-sm">※ {{ $errors->first('email') }}</p>
                            @endif
                        </div>

                        <div>
                            <label for="password" class="block text-sm text-gray-600 mb-1">
                                パスワード
                            </label>
                            <input type="password" id="password" name="password"
                                class="w-full bg-gray-50 rounded px-3 py-1 border border-gray-300
                                       focus:outline-none focus:ring-2 focus:ring-gray-300">
                            @if ($errors->has('password'))
                                <p class="text-red-500 text-sm">※ {{ $errors->first('password') }}</p>
                            @endif
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm text-gray-600 mb-1">
                                パスワード（確認）
                            </label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="w-full bg-gray-50 rounded px-3 py-1 border border-gray-300
                                       focus:outline-none focus:ring-2 focus:ring-gray-300">
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-sky-400 text-white font-bold py-2 rounded
                               hover:bg-sky-500 transition-all duration-300 cursor-pointer">
                        登録
                    </button>
                </form>
            </div>
            <p class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-gray-600 hover:underline">
                    ログインはこちら
                </a>
            </p>
        </div>
    </div>
</body>

</html>
