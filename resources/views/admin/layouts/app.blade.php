
<!DOCTYPE html>

<html lang="uk">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link
        rel="icon"
        type="image/png"
        href="{{ asset('favicon.png') }}"
    >

    <link
        rel="apple-touch-icon"
        href="{{ asset('favicon.png') }}"
    >

    <title>
        @yield('title', 'Адмін-панель') — Ейфорія
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    @stack('styles')

</head>

<body class="min-h-screen bg-[#F1F8F1] text-gray-900">

<div class="min-h-screen">

    {{-- =========================================================
         SIDEBAR
    ========================================================== --}}

    @include('admin.partials.sidebar')


    {{-- =========================================================
         MAIN CONTENT
    ========================================================== --}}

    <div class="lg:pl-64">


        {{-- =====================================================
             HEADER
        ====================================================== --}}

        @include('admin.partials.header')


        {{-- =====================================================
             PAGE
        ====================================================== --}}

        <main class="min-h-[calc(100vh-4rem)] bg-[#F1F8F1] p-4 sm:p-6 lg:p-8">


            {{-- =================================================
                 SUCCESS MESSAGE
            ================================================== --}}

            @if(session('success'))

                <div
                    data-flash
                    class="mb-6 rounded-2xl border border-green-200 bg-white p-4 shadow-sm"
                >

                    <div class="flex items-start gap-3">


                        {{-- Icon --}}

                        <div
                            class="flex h-9 w-9 shrink-0 items-center justify-center
                               rounded-full bg-[#E4F2E7] text-[#2F6B4F]"
                        >
                            ✓
                        </div>


                        {{-- Text --}}

                        <div class="flex-1">

                            <p class="font-semibold text-[#24543E]">
                                Успішно
                            </p>

                            <p class="mt-1 text-sm text-gray-600">
                                {{ session('success') }}
                            </p>

                        </div>


                        {{-- Close --}}

                        <button
                            type="button"
                            onclick="this.closest('[data-flash]').remove()"
                            class="text-xl leading-none text-gray-400
                               transition hover:text-[#2F6B4F]"
                            aria-label="Закрити"
                        >
                            ×
                        </button>

                    </div>

                </div>

            @endif


            {{-- =================================================
                 ERROR MESSAGE
            ================================================== --}}

            @if(session('error'))

                <div
                    data-flash
                    class="mb-6 rounded-2xl border border-red-200 bg-white p-4 shadow-sm"
                >

                    <div class="flex items-start gap-3">


                        {{-- Icon --}}

                        <div
                            class="flex h-9 w-9 shrink-0 items-center justify-center
                               rounded-full bg-red-50 text-red-600"
                        >
                            !
                        </div>


                        {{-- Text --}}

                        <div class="flex-1">

                            <p class="font-semibold text-red-800">
                                Не вдалося виконати дію
                            </p>

                            <p class="mt-1 text-sm text-red-600">
                                {{ session('error') }}
                            </p>

                        </div>


                        {{-- Close --}}

                        <button
                            type="button"
                            onclick="this.closest('[data-flash]').remove()"
                            class="text-xl leading-none text-red-300
                               transition hover:text-red-600"
                            aria-label="Закрити"
                        >
                            ×
                        </button>

                    </div>

                </div>

            @endif


            {{-- =================================================
                 VALIDATION ERRORS
            ================================================== --}}

            @if($errors->any())

                <div
                    data-flash
                    class="mb-6 rounded-2xl border border-red-200 bg-white p-4 shadow-sm"
                >

                    <div class="flex items-start gap-3">


                        <div
                            class="flex h-9 w-9 shrink-0 items-center justify-center
                               rounded-full bg-red-50 text-red-600"
                        >
                            !
                        </div>


                        <div class="flex-1">

                            <p class="font-semibold text-red-800">
                                Перевірте введені дані
                            </p>

                            <ul class="mt-2 space-y-1 text-sm text-red-600">

                                @foreach($errors->all() as $error)

                                    <li>
                                        • {{ $error }}
                                    </li>

                                @endforeach

                            </ul>

                        </div>


                        <button
                            type="button"
                            onclick="this.closest('[data-flash]').remove()"
                            class="text-xl leading-none text-red-300
                               transition hover:text-red-600"
                            aria-label="Закрити"
                        >
                            ×
                        </button>

                    </div>

                </div>

            @endif


            {{-- =================================================
                 PAGE CONTENT
            ================================================== --}}

            @yield('content')


        </main>

    </div>


</div>

{{-- =========================================================
SCRIPTS
========================================================= --}}

@stack('scripts')

@if(session('booking_created'))

    @php
        $createdBooking = session('booking_created');

        $totalPrice = number_format(
            (float) $createdBooking['total_price'],
            0,
            '.',
            ''
        );

        $overtimeFee = number_format(
            (float) $createdBooking['overtime_fee'],
            0,
            '.',
            ''
        );
    @endphp

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const service = @json($createdBooking['service']);
            const master = @json($createdBooking['master']);

            let message =
                "Запис успішно створено!\n\n" +
                "Дата: {{ $createdBooking['date'] }}\n" +
                "Час: {{ $createdBooking['start'] }}–{{ $createdBooking['end'] }}\n" +
                "Послуга: " + service + "\n" +
                "Майстер: " + master + "\n" +
                "Сума: {{ $totalPrice }} грн";

            @if($createdBooking['is_overtime'])

                message +=
                "\n\nДоплата за позаробочий час: " +
                "+{{ $overtimeFee }} грн";

            @endif

            alert(message);
        });
    </script>

@endif

</body>

</html>
