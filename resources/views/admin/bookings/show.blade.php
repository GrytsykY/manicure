@extends('admin.layouts.app')

@section('title', 'Перегляд запису')
@section('page_title', 'Перегляд запису')

@section('content')

    <div class="space-y-6">

        {{-- =========================================================
             HEADER
        ========================================================== --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <div class="flex items-center gap-3">

                    <h2 class="text-2xl font-bold text-gray-900">
                        Запис #{{ $booking->id }}
                    </h2>

                    {{-- Статус --}}
                    @if($booking->status === 'confirmed')

                        <span class="inline-flex rounded-full bg-blue-100
                                 px-3 py-1 text-xs font-semibold text-blue-700">
                        Підтверджено
                    </span>

                    @elseif($booking->status === 'completed')

                        <span class="inline-flex rounded-full bg-green-100
                                 px-3 py-1 text-xs font-semibold text-green-700">
                        Завершено
                    </span>

                    @elseif($booking->status === 'cancelled')

                        <span class="inline-flex rounded-full bg-red-100
                                 px-3 py-1 text-xs font-semibold text-red-700">
                        Скасовано
                    </span>

                    @elseif($booking->status === 'no_show')

                        <span class="inline-flex rounded-full bg-gray-100
                                 px-3 py-1 text-xs font-semibold text-gray-700">
                        Не прийшов
                    </span>

                    @endif

                </div>

                <p class="mt-1 text-sm text-gray-500">
                    Детальна інформація про запис клієнта.
                </p>

            </div>


            <a
                href="{{ route('admin.bookings.index') }}"
                class="inline-flex items-center justify-center
                   rounded-xl border border-gray-300
                   bg-white px-4 py-2.5
                   text-sm font-medium text-gray-700
                   transition hover:bg-gray-50"
            >
                ← До списку записів
            </a>

        </div>


        {{-- =========================================================
             FLASH MESSAGES
        ========================================================== --}}

        @if(session('success'))

            <div class="rounded-xl border border-green-200
                    bg-green-50 px-4 py-3 text-sm
                    font-medium text-green-700">
                {{ session('success') }}
            </div>

        @endif


        @if(session('error'))

            <div class="rounded-xl border border-red-200
                    bg-red-50 px-4 py-3 text-sm
                    font-medium text-red-700">
                {{ session('error') }}
            </div>

        @endif


        {{-- =========================================================
             MAIN GRID
        ========================================================== --}}

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">


            {{-- =====================================================
                 LEFT COLUMN
            ====================================================== --}}

            <div class="space-y-6 lg:col-span-2">


                {{-- Дані клієнта --}}
                <div class="overflow-hidden rounded-2xl
                        border border-gray-200 bg-white shadow-sm">

                    <div class="border-b border-gray-200 px-5 py-4">

                        <h3 class="font-semibold text-gray-900">
                            Дані клієнта
                        </h3>

                    </div>


                    <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2">


                        {{-- Ім'я --}}
                        <div>

                            <p class="text-xs font-medium uppercase
                                  tracking-wide text-gray-500">
                                Ім'я
                            </p>

                            <p class="mt-1 text-base font-semibold text-gray-900">
                                {{ $booking->client_name }}
                            </p>

                        </div>


                        {{-- Телефон --}}
                        <div>

                            <p class="text-xs font-medium uppercase
                                  tracking-wide text-gray-500">
                                Телефон
                            </p>

                            <a
                                href="tel:{{ $booking->client_phone }}"
                                class="mt-1 block text-base font-semibold
                                   text-indigo-600 hover:text-indigo-700"
                            >
                                {{ $booking->client_phone }}
                            </a>

                        </div>


                        {{-- Email --}}
                        @if($booking->client_email)

                            <div>

                                <p class="text-xs font-medium uppercase
                                      tracking-wide text-gray-500">
                                    Email
                                </p>

                                <a
                                    href="mailto:{{ $booking->client_email }}"
                                    class="mt-1 block text-sm font-medium
                                       text-indigo-600 hover:text-indigo-700"
                                >
                                    {{ $booking->client_email }}
                                </a>

                            </div>

                        @endif

                    </div>

                </div>


                {{-- Послуга --}}
                <div class="overflow-hidden rounded-2xl
                        border border-gray-200 bg-white shadow-sm">

                    <div class="border-b border-gray-200 px-5 py-4">

                        <h3 class="font-semibold text-gray-900">
                            Послуга
                        </h3>

                    </div>


                    <div class="p-5">

                        <div class="flex flex-col gap-4 sm:flex-row
                                sm:items-center sm:justify-between">

                            <div>

                                <p class="text-lg font-semibold text-gray-900">
                                    {{ $booking->service?->name ?? 'Послугу видалено' }}
                                </p>

                                @if($booking->service?->description)

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $booking->service->description }}
                                    </p>

                                @endif

                            </div>


                            @if($booking->service?->duration)

                                <div class="shrink-0 rounded-xl bg-gray-50 px-4 py-3">

                                    <p class="text-xs text-gray-500">
                                        Тривалість
                                    </p>

                                    <p class="mt-0.5 text-sm font-semibold text-gray-900">
                                        {{ $booking->service->duration }} хв
                                    </p>

                                </div>

                            @endif

                        </div>

                    </div>

                </div>


                {{-- Дата та час --}}
                <div class="overflow-hidden rounded-2xl
                        border border-gray-200 bg-white shadow-sm">

                    <div class="border-b border-gray-200 px-5 py-4">

                        <h3 class="font-semibold text-gray-900">
                            Дата та час
                        </h3>

                    </div>


                    <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-3">


                        {{-- Дата --}}
                        <div class="rounded-xl bg-gray-50 p-4">

                            <p class="text-xs font-medium text-gray-500">
                                Дата
                            </p>

                            <p class="mt-1 text-base font-semibold text-gray-900">
                                {{ $booking->appointment_date->format('d.m.Y') }}
                            </p>

                        </div>


                        {{-- Початок --}}
                        <div class="rounded-xl bg-gray-50 p-4">

                            <p class="text-xs font-medium text-gray-500">
                                Початок
                            </p>

                            <p class="mt-1 text-base font-semibold text-gray-900">
                                {{ substr($booking->appointment_start, 0, 5) }}
                            </p>

                        </div>


                        {{-- Кінець --}}
                        <div class="rounded-xl bg-gray-50 p-4">

                            <p class="text-xs font-medium text-gray-500">
                                Кінець
                            </p>

                            <p class="mt-1 text-base font-semibold text-gray-900">
                                {{ substr($booking->appointment_end, 0, 5) }}
                            </p>

                        </div>

                    </div>

                </div>


                {{-- Коментар --}}
                @if($booking->comment)

                    <div class="overflow-hidden rounded-2xl
                            border border-gray-200 bg-white shadow-sm">

                        <div class="border-b border-gray-200 px-5 py-4">

                            <h3 class="font-semibold text-gray-900">
                                Коментар
                            </h3>

                        </div>

                        <div class="p-5">

                            <p class="whitespace-pre-line text-sm leading-6 text-gray-700">
                                {{ $booking->comment }}
                            </p>

                        </div>

                    </div>

                @endif


            </div>


            {{-- =====================================================
                 RIGHT COLUMN
            ====================================================== --}}

            <div class="space-y-6">


                {{-- Майстер --}}
                <div class="overflow-hidden rounded-2xl
                        border border-gray-200 bg-white shadow-sm">

                    <div class="border-b border-gray-200 px-5 py-4">

                        <h3 class="font-semibold text-gray-900">
                            Майстер
                        </h3>

                    </div>


                    <div class="p-5">

                        @if($booking->master)

                            <div class="flex items-center gap-4">

                                @if($booking->master->photo)

                                    <img
                                        src="{{ asset('storage/' . $booking->master->photo) }}"
                                        alt="{{ $booking->master->name }}"
                                        class="h-14 w-14 rounded-full
                                           object-cover"
                                    >

                                @else

                                    <div class="flex h-14 w-14 shrink-0
                                            items-center justify-center
                                            rounded-full bg-indigo-100
                                            text-lg font-bold text-indigo-600">

                                        {{ mb_strtoupper(
                                            mb_substr($booking->master->name, 0, 1)
                                        ) }}

                                    </div>

                                @endif


                                <div>

                                    <p class="font-semibold text-gray-900">
                                        {{ $booking->master->name }}
                                    </p>

                                    @if($booking->master->phone)

                                        <a
                                            href="tel:{{ $booking->master->phone }}"
                                            class="mt-1 block text-sm
                                               text-indigo-600
                                               hover:text-indigo-700"
                                        >
                                            {{ $booking->master->phone }}
                                        </a>

                                    @endif

                                </div>

                            </div>

                        @else

                            <p class="text-sm text-gray-500">
                                Майстра не знайдено.
                            </p>

                        @endif

                    </div>

                </div>


                {{-- Статус --}}
                <div class="overflow-hidden rounded-2xl
                        border border-gray-200 bg-white shadow-sm">

                    <div class="border-b border-gray-200 px-5 py-4">

                        <h3 class="font-semibold text-gray-900">
                            Статус запису
                        </h3>

                    </div>


                    <div class="p-5">


                        @if($booking->status === 'confirmed')

                            <div class="rounded-xl bg-blue-50 p-4">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-10 w-10 shrink-0
                                            items-center justify-center
                                            rounded-full bg-blue-100
                                            text-blue-600">

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-5 w-5"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M5 13l4 4L19 7"
                                            />
                                        </svg>

                                    </div>

                                    <div>

                                        <p class="font-semibold text-blue-800">
                                            Підтверджено
                                        </p>

                                        <p class="mt-0.5 text-xs text-blue-700">
                                            Клієнт записаний на прийом.
                                        </p>

                                    </div>

                                </div>

                            </div>


                        @elseif($booking->status === 'completed')

                            <div class="rounded-xl bg-green-50 p-4">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-10 w-10 shrink-0
                                            items-center justify-center
                                            rounded-full bg-green-100
                                            text-green-600">

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-5 w-5"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M5 13l4 4L19 7"
                                            />
                                        </svg>

                                    </div>

                                    <div>

                                        <p class="font-semibold text-green-800">
                                            Завершено
                                        </p>

                                        <p class="mt-0.5 text-xs text-green-700">
                                            Прийом завершено.
                                        </p>

                                    </div>

                                </div>

                            </div>


                        @elseif($booking->status === 'cancelled')

                            <div class="rounded-xl bg-red-50 p-4">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-10 w-10 shrink-0
                                            items-center justify-center
                                            rounded-full bg-red-100
                                            text-red-600">

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-5 w-5"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M6 18L18 6M6 6l12 12"
                                            />
                                        </svg>

                                    </div>

                                    <div>

                                        <p class="font-semibold text-red-800">
                                            Скасовано
                                        </p>

                                        <p class="mt-0.5 text-xs text-red-700">
                                            Запис було скасовано.
                                        </p>

                                    </div>

                                </div>

                            </div>


                        @elseif($booking->status === 'no_show')

                            <div class="rounded-xl bg-gray-100 p-4">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-10 w-10 shrink-0
                                            items-center justify-center
                                            rounded-full bg-gray-200
                                            text-gray-600">

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-5 w-5"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M12 9v4m0 4h.01M10.29 3.86l-7.2 12.5A2 2 0 004.83 19h14.34a2 2 0 001.74-2.64l-7.2-12.5a2 2 0 00-3.42 0z"
                                            />
                                        </svg>

                                    </div>

                                    <div>

                                        <p class="font-semibold text-gray-800">
                                            Не прийшов
                                        </p>

                                        <p class="mt-0.5 text-xs text-gray-600">
                                            Клієнт не прийшов на прийом.
                                        </p>

                                    </div>

                                </div>

                            </div>

                        @endif

                    </div>

                </div>


                {{-- Дії --}}
                <div class="overflow-hidden rounded-2xl
                        border border-gray-200 bg-white shadow-sm">

                    <div class="border-b border-gray-200 px-5 py-4">

                        <h3 class="font-semibold text-gray-900">
                            Дії
                        </h3>

                    </div>


                    <div class="space-y-2 p-5">


                        {{-- Редагування --}}
                        @if(
                            $booking->status !== 'cancelled' &&
                            $booking->status !== 'completed'
                        )

                            <a
                                href="{{ route('admin.bookings.edit', $booking) }}"
                                class="flex w-full items-center justify-center
                                   rounded-xl bg-indigo-600
                                   px-4 py-2.5 text-sm font-semibold
                                   text-white transition
                                   hover:bg-indigo-700"
                            >
                                Редагувати запис
                            </a>

                        @endif


                        {{-- Завершити --}}
                        @if($booking->status === 'confirmed')

                            <form
                                method="POST"
                                action="{{ route('admin.bookings.complete', $booking) }}"
                                onsubmit="return confirm('Позначити запис як завершений?')"
                            >
                                @csrf
                                @method('PUT')

                                <button
                                    type="submit"
                                    class="w-full rounded-xl bg-green-600
                                       px-4 py-2.5 text-sm font-semibold
                                       text-white transition
                                       hover:bg-green-700"
                                >
                                    Завершити запис
                                </button>

                            </form>


                            {{-- Не прийшов --}}
                            <form
                                method="POST"
                                action="{{ route('admin.bookings.no-show', $booking) }}"
                                onsubmit="return confirm('Позначити клієнта як такого, що не прийшов?')"
                            >
                                @csrf
                                @method('PUT')

                                <button
                                    type="submit"
                                    class="w-full rounded-xl border
                                       border-gray-300 bg-white
                                       px-4 py-2.5 text-sm
                                       font-medium text-gray-700
                                       transition hover:bg-gray-50"
                                >
                                    Не прийшов
                                </button>

                            </form>


                            {{-- Скасувати --}}
                            <form
                                method="POST"
                                action="{{ route('admin.bookings.cancel', $booking) }}"
                                onsubmit="return confirm('Скасувати цей запис? Клієнту буде відправлено SMS.')"
                            >
                                @csrf
                                @method('PUT')

                                <button
                                    type="submit"
                                    class="w-full rounded-xl border
                                       border-orange-200 bg-orange-50
                                       px-4 py-2.5 text-sm font-medium
                                       text-orange-700 transition
                                       hover:bg-orange-100"
                                >
                                    Скасувати запис
                                </button>

                            </form>

                        @endif


                        {{-- Назад --}}
                        <a
                            href="{{ route('admin.bookings.index') }}"
                            class="flex w-full items-center justify-center
                               rounded-xl border border-gray-300
                               bg-white px-4 py-2.5
                               text-sm font-medium text-gray-700
                               transition hover:bg-gray-50"
                        >
                            ← До списку записів
                        </a>

                    </div>

                </div>


                {{-- Системна інформація --}}
                <div class="rounded-2xl border border-gray-200
                        bg-gray-50 p-5">

                    <h3 class="text-sm font-semibold text-gray-700">
                        Інформація
                    </h3>

                    <dl class="mt-3 space-y-2 text-xs">

                        <div class="flex justify-between gap-4">

                            <dt class="text-gray-500">
                                ID запису
                            </dt>

                            <dd class="font-medium text-gray-700">
                                #{{ $booking->id }}
                            </dd>

                        </div>


                        <div class="flex justify-between gap-4">

                            <dt class="text-gray-500">
                                Створено
                            </dt>

                            <dd class="text-right font-medium text-gray-700">
                                {{ $booking->created_at->format('d.m.Y H:i') }}
                            </dd>

                        </div>


                        @if($booking->updated_at)

                            <div class="flex justify-between gap-4">

                                <dt class="text-gray-500">
                                    Оновлено
                                </dt>

                                <dd class="text-right font-medium text-gray-700">
                                    {{ $booking->updated_at->format('d.m.Y H:i') }}
                                </dd>

                            </div>

                        @endif

                    </dl>

                </div>


            </div>

        </div>

    </div>

@endsection
