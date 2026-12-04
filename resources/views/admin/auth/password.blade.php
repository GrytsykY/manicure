<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    <link
        rel="icon"
        type="image/png"
        href="{{ asset('favicon.png') }}"
    >

    <link
        rel="apple-touch-icon"
        href="{{ asset('favicon.png') }}"
    >

    <title>Зміна пароля — Ейфорія</title>

    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center px-4">

<div class="w-full max-w-md">

    <div class="bg-white rounded-2xl shadow-xl p-8">

        <div class="text-center mb-8">

            <h1 class="text-3xl font-bold text-gray-800">
                Зміна пароля
            </h1>

            <p class="text-gray-500 mt-2">
                Ейфорія
            </p>

        </div>


        {{-- Повідомлення про успіх --}}
        @if (session('success'))
            <div class="mb-5 rounded-lg bg-green-50 border border-green-200 p-4">
                <p class="text-sm text-green-700">
                    {{ session('success') }}
                </p>
            </div>
        @endif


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
            action="{{ route('admin.password.update') }}"
        >

            @csrf
            @method('PUT')


            {{-- Поточний пароль --}}
            <div class="mb-5">

                <label
                    for="current_password"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Поточний пароль
                </label>

                <input
                    id="current_password"
                    type="password"
                    name="current_password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3
                           focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200
                           outline-none"
                >

            </div>


            {{-- Новий пароль --}}
            <div class="mb-5">

                <label
                    for="password"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Новий пароль
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3
                           focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200
                           outline-none"
                >

            </div>


            {{-- Підтвердження --}}
            <div class="mb-6">

                <label
                    for="password_confirmation"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Повторіть новий пароль
                </label>

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3
                           focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200
                           outline-none"
                >

            </div>


            <div class="flex gap-3">

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="flex-1 text-center rounded-lg border border-gray-300
                           px-4 py-3 font-semibold text-gray-700
                           hover:bg-gray-50 transition"
                >
                    Скасувати
                </a>

                <button
                    type="submit"
                    class="flex-1 rounded-lg bg-indigo-600 px-4 py-3
                           font-semibold text-white
                           hover:bg-indigo-700 transition"
                >
                    Змінити пароль
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>
