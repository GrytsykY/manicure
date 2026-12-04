<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Вхід в адмін-панель</title>
    <link
        rel="icon"
        type="image/png"
        href="{{ asset('favicon.png') }}"
    >

    <link
        rel="apple-touch-icon"
        href="{{ asset('favicon.png') }}"
    >

    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center px-4">

<div class="w-full max-w-md">

    <div class="bg-white rounded-2xl shadow-xl p-8">

        {{-- Логотип / назва --}}
        <div class="text-center mb-8">

            <h1 class="text-3xl font-bold text-gray-800">
                Ейфорія
            </h1>

            <p class="text-gray-500 mt-2">
                Вхід в адміністративну панель
            </p>

        </div>


        {{-- Помилки --}}
        @if ($errors->any())
            <div class="mb-5 rounded-lg bg-red-50 border border-red-200 p-4">

                @foreach ($errors->all() as $error)
                    <p class="text-sm text-red-600">
                        {{ $error }}
                    </p>
                @endforeach

            </div>
        @endif


        <form
            method="POST"
            action="{{ route('admin.login.store') }}"
        >

            @csrf


            {{-- Email --}}
            <div class="mb-5">

                <label
                    for="email"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Email
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3
                           focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200
                           outline-none"
                    placeholder="admin@example.com"
                >

            </div>


            {{-- Пароль --}}
            <div class="mb-5">

                <label
                    for="password"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Пароль
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3
                           focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200
                           outline-none"
                    placeholder="Введіть пароль"
                >

            </div>


            {{-- Запам'ятати --}}
            <div class="flex items-center mb-6">

                <input
                    id="remember"
                    type="checkbox"
                    name="remember"
                    value="1"
                    class="w-4 h-4 rounded border-gray-300"
                >

                <label
                    for="remember"
                    class="ml-2 text-sm text-gray-600"
                >
                    Запам'ятати мене
                </label>

            </div>


            {{-- Кнопка --}}
            <button
                type="submit"
                class="w-full rounded-lg bg-indigo-600 px-4 py-3
                       font-semibold text-white
                       hover:bg-indigo-700
                       transition"
            >
                Увійти
            </button>

        </form>

    </div>

</div>

</body>
</html>
