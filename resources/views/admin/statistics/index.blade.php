@extends('admin.layouts.app')

@section('title', 'Статистика')
@section('page_title', 'Статистика')

@section('content')

    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">
                    Статистика
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Аналіз записів, доходу, майстрів та послуг.
                </p>
            </div>

            {{-- Period filter --}}
            <form
                method="GET"
                action="{{ route('admin.statistics.index') }}"
                class="flex flex-col gap-3 sm:flex-row sm:items-end"
            >

                <div>
                    <label
                        for="from"
                        class="mb-1 block text-xs font-semibold text-gray-500"
                    >
                        Від
                    </label>

                    <input
                        type="date"
                        id="from"
                        name="from"
                        value="{{ $from->format('Y-m-d') }}"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5
                           text-sm text-gray-700 outline-none transition
                           focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                    >
                </div>

                <div>
                    <label
                        for="to"
                        class="mb-1 block text-xs font-semibold text-gray-500"
                    >
                        До
                    </label>

                    <input
                        type="date"
                        id="to"
                        name="to"
                        value="{{ $to->format('Y-m-d') }}"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5
                           text-sm text-gray-700 outline-none transition
                           focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                    >
                </div>

                <button
                    type="submit"
                    class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold
                       text-white shadow-sm transition hover:bg-indigo-700"
                >
                    Показати
                </button>

            </form>

        </div>


        {{-- Quick periods --}}
        <div class="flex flex-wrap gap-2">

            @php
                $today = now();

                $periods = [
                    [
                        'title' => 'Сьогодні',
                        'from' => $today->copy()->startOfDay()->format('Y-m-d'),
                        'to' => $today->copy()->endOfDay()->format('Y-m-d'),
                    ],
                    [
                        'title' => 'Цей тиждень',
                        'from' => $today->copy()->startOfWeek()->format('Y-m-d'),
                        'to' => $today->copy()->endOfWeek()->format('Y-m-d'),
                    ],
                    [
                        'title' => 'Цей місяць',
                        'from' => $today->copy()->startOfMonth()->format('Y-m-d'),
                        'to' => $today->copy()->endOfMonth()->format('Y-m-d'),
                    ],
                    [
                        'title' => 'Попередній місяць',
                        'from' => $today->copy()->subMonth()->startOfMonth()->format('Y-m-d'),
                        'to' => $today->copy()->subMonth()->endOfMonth()->format('Y-m-d'),
                    ],
                ];
            @endphp

            @foreach($periods as $period)

                <a
                    href="{{ route('admin.statistics.index', [
                    'from' => $period['from'],
                    'to' => $period['to'],
                ]) }}"
                    class="rounded-xl border border-gray-200 bg-white px-4 py-2
                       text-sm font-medium text-gray-600 shadow-sm
                       transition hover:border-indigo-200 hover:bg-indigo-50
                       hover:text-indigo-600"
                >
                    {{ $period['title'] }}
                </a>

            @endforeach

        </div>


        {{-- Main statistics --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total bookings --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                <div class="flex items-start justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Всього записів
                        </p>

                        <p class="mt-2 text-3xl font-bold text-gray-900">
                            {{ $totalBookings }}
                        </p>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">

                        <svg
                            class="h-6 w-6"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                            />
                        </svg>

                    </div>

                </div>

                <p class="mt-3 text-xs text-gray-400">
                    За вибраний період
                </p>

            </div>


            {{-- Completed --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                <div class="flex items-start justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Завершено
                        </p>

                        <p class="mt-2 text-3xl font-bold text-gray-900">
                            {{ $completedCount }}
                        </p>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">

                        <svg
                            class="h-6 w-6"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M5 13l4 4L19 7"
                            />
                        </svg>

                    </div>

                </div>

                <p class="mt-3 text-xs text-gray-400">
                    Успішно виконані записи
                </p>

            </div>


            {{-- Revenue --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                <div class="flex items-start justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Дохід
                        </p>

                        <p class="mt-2 text-3xl font-bold text-gray-900">
                            {{ number_format($totalRevenue, 0, ',', ' ') }}
                            ₴
                        </p>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">

                        <svg
                            class="h-6 w-6"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 8c-2.21 0-4 1.343-4 3s1.79 3 4 3 4 1.343 4 3-1.79 3-4 3m0-14V4m0 16v-2m8-6a8 8 0 11-16 0 8 8 0 0116 0z"
                            />
                        </svg>

                    </div>

                </div>

                <p class="mt-3 text-xs text-gray-400">
                    Тільки завершені записи
                </p>

            </div>


            {{-- Cancelled --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                <div class="flex items-start justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Скасовано
                        </p>

                        <p class="mt-2 text-3xl font-bold text-gray-900">
                            {{ $cancelledCount }}
                        </p>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-red-600">

                        <svg
                            class="h-6 w-6"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"
                            />
                        </svg>

                    </div>

                </div>

                <p class="mt-3 text-xs text-gray-400">
                    Скасовані записи
                </p>

            </div>

        </div>


        {{-- Additional statuses --}}
        <div class="grid gap-4 sm:grid-cols-2">

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Підтверджено
                        </p>

                        <p class="mt-1 text-2xl font-bold text-gray-900">
                            {{ $confirmedCount }}
                        </p>
                    </div>

                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                    Підтверджені
                </span>

                </div>

            </div>


            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Не прийшли
                        </p>

                        <p class="mt-1 text-2xl font-bold text-gray-900">
                            {{ $noShowCount }}
                        </p>
                    </div>

                    <span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-600">
                    No-show
                </span>

                </div>

            </div>

        </div>


        {{-- Masters + Services --}}
        <div class="grid gap-6 xl:grid-cols-2">

            {{-- Masters --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-100 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Статистика по майстрах
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Кількість завершених процедур та дохід.
                    </p>

                </div>

                @if($masterStatistics->isNotEmpty())

                    <div class="divide-y divide-gray-100">

                        @foreach($masterStatistics as $item)

                            <div class="flex items-center justify-between gap-4 px-6 py-4">

                                <div class="flex min-w-0 items-center gap-3">

                                    @if($item['master']?->photo)

                                        <img
                                            src="{{ asset('storage/' . $item['master']->photo) }}"
                                            alt="{{ $item['master']->name }}"
                                            class="h-11 w-11 shrink-0 rounded-full object-cover"
                                        >

                                    @else

                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-sm font-bold text-indigo-600">
                                            {{ mb_strtoupper(mb_substr($item['master']?->name ?? '?', 0, 1)) }}
                                        </div>

                                    @endif

                                    <div class="min-w-0">

                                        <p class="truncate text-sm font-semibold text-gray-900">
                                            {{ $item['master']?->name ?? 'Майстер видалений' }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            {{ $item['count'] }} процедур
                                        </p>

                                    </div>

                                </div>

                                <div class="shrink-0 text-right">

                                    <p class="text-sm font-bold text-gray-900">
                                        {{ number_format($item['revenue'], 0, ',', ' ') }} ₴
                                    </p>

                                    <p class="text-xs text-gray-400">
                                        дохід
                                    </p>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="px-6 py-12 text-center text-sm text-gray-400">
                        За вибраний період завершених записів немає.
                    </div>

                @endif

            </div>


            {{-- Services --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-100 px-6 py-5">

                    <h3 class="text-lg font-semibold text-gray-900">
                        Популярність послуг
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Які послуги замовляють найчастіше.
                    </p>

                </div>

                @if($serviceStatistics->isNotEmpty())

                    <div class="divide-y divide-gray-100">

                        @foreach($serviceStatistics as $item)

                            <div class="flex items-center justify-between gap-4 px-6 py-4">

                                <div class="flex min-w-0 items-center gap-3">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-xl">
                                        {{ $item['service']?->icon ?? '✦' }}
                                    </div>

                                    <div class="min-w-0">

                                        <p class="truncate text-sm font-semibold text-gray-900">
                                            {{ $item['service']?->name ?? 'Послуга видалена' }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            {{ $item['count'] }} процедур
                                        </p>

                                    </div>

                                </div>

                                <div class="shrink-0 text-right">

                                    <p class="text-sm font-bold text-gray-900">
                                        {{ number_format($item['revenue'], 0, ',', ' ') }} ₴
                                    </p>

                                    <p class="text-xs text-gray-400">
                                        дохід
                                    </p>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="px-6 py-12 text-center text-sm text-gray-400">
                        За вибраний період завершених записів немає.
                    </div>

                @endif

            </div>

        </div>


        {{-- Daily statistics --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-6 py-5">

                <h3 class="text-lg font-semibold text-gray-900">
                    Динаміка за днями
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Записи та дохід за кожен день вибраного періоду.
                </p>

            </div>

            @if($dailyStatistics->isNotEmpty())

                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">

                        <tr>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Дата
                            </th>

                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Записи
                            </th>

                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Завершено
                            </th>

                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Дохід
                            </th>

                        </tr>

                        </thead>

                        <tbody class="divide-y divide-gray-100">

                        @foreach($dailyStatistics as $day)

                            <tr class="transition hover:bg-gray-50">

                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ \Carbon\Carbon::parse($day['date'])->format('d.m.Y') }}
                                </td>

                                <td class="px-6 py-4 text-center text-sm text-gray-600">
                                    {{ $day['bookings'] }}
                                </td>

                                <td class="px-6 py-4 text-center text-sm text-gray-600">
                                    {{ $day['completed'] }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-semibold text-gray-900">
                                    {{ number_format($day['revenue'], 0, ',', ' ') }} ₴
                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="px-6 py-12 text-center">

                    <p class="text-sm font-medium text-gray-600">
                        Даних за вибраний період немає.
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Спробуйте вибрати інший період.
                    </p>

                </div>

            @endif

        </div>

    </div>

@endsection
