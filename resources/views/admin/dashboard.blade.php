@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')

    <div class="space-y-6">

        {{-- =========================================================
             HEADER
        ========================================================== --}}

        <div>
            <h2 class="text-2xl font-bold tracking-tight text-gray-900">
                Панель керування
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Огляд роботи салону «Ейфорія».
            </p>
        </div>


        {{-- =========================================================
             MAIN STATISTICS
        ========================================================== --}}

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Сьогодні --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Записів сьогодні
                        </p>

                        <p class="mt-2 text-3xl font-bold text-gray-900">
                            {{ $todayBookingsCount }}
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">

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

            </div>


            {{-- Підтверджено --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Підтверджено сьогодні
                        </p>

                        <p class="mt-2 text-3xl font-bold text-gray-900">
                            {{ $confirmedTodayCount }}
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">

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

            </div>


            {{-- Завершено --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Завершено сьогодні
                        </p>

                        <p class="mt-2 text-3xl font-bold text-gray-900">
                            {{ $completedTodayCount }}
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-green-600">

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
                                d="M9 12l2 2 4-4m5-2a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>

                    </div>

                </div>

            </div>


            {{-- Дохід --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Дохід за місяць
                        </p>

                        <p class="mt-2 text-3xl font-bold text-gray-900">
                            {{ number_format($monthRevenue, 0, ',', ' ') }} ₴
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">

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
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>

                    </div>

                </div>

                <p class="mt-2 text-xs text-gray-400">
                    Завершених: {{ $monthCompletedCount }}
                </p>

            </div>

        </div>


        {{-- =========================================================
             SECONDARY STATISTICS
        ========================================================== --}}

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                <p class="text-sm text-gray-500">
                    Дохід сьогодні
                </p>

                <p class="mt-2 text-2xl font-bold text-gray-900">
                    {{ number_format($todayRevenue, 0, ',', ' ') }} ₴
                </p>

            </div>


            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                <p class="text-sm text-gray-500">
                    Середній чек
                </p>

                <p class="mt-2 text-2xl font-bold text-gray-900">
                    {{ number_format($averageCheck, 0, ',', ' ') }} ₴
                </p>

            </div>


            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                <p class="text-sm text-gray-500">
                    Записів цього місяця
                </p>

                <p class="mt-2 text-2xl font-bold text-gray-900">
                    {{ $monthBookingsCount }}
                </p>

            </div>


            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                <p class="text-sm text-gray-500">
                    Скасовано цього місяця
                </p>

                <p class="mt-2 text-2xl font-bold text-gray-900">
                    {{ $monthCancelledCount }}
                </p>

            </div>

        </div>


        {{-- =========================================================
             CHART + POPULAR SERVICES
        ========================================================== --}}

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

            {{-- Chart --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm xl:col-span-2">

                <div class="flex items-center justify-between">

                    <div>
                        <h3 class="font-semibold text-gray-900">
                            Записи за останні 7 днів
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Динаміка записів клієнтів
                        </p>
                    </div>

                </div>


                <div class="mt-6">

                    <div class="flex h-56 items-end justify-between gap-3">

                        @php
                            $maxBookings = max(
                                $last7Days->max('count'),
                                1
                            );
                        @endphp

                        @foreach($last7Days as $day)

                            <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">

                            <span class="text-xs font-semibold text-gray-600">
                                {{ $day['count'] }}
                            </span>

                                <div
                                    class="w-full max-w-10 rounded-t-lg bg-indigo-500 transition-all"
                                    style="height: {{ max(($day['count'] / $maxBookings) * 85, 6) }}%"
                                ></div>

                                <span class="text-xs text-gray-400">
                                {{ $day['label'] }}
                            </span>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>


            {{-- Popular services --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                <div>
                    <h3 class="font-semibold text-gray-900">
                        Популярні послуги
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        За поточний місяць
                    </p>
                </div>


                <div class="mt-5 space-y-4">

                    @forelse($popularServices as $item)

                        <div>

                            <div class="flex items-center justify-between gap-3">

                            <span class="truncate text-sm font-medium text-gray-800">
                                {{ $item->service?->name ?? 'Послуга' }}
                            </span>

                                <span class="shrink-0 text-sm font-semibold text-gray-900">
                                {{ $item->bookings_count }}
                            </span>

                            </div>

                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-gray-100">

                                @php
                                    $maxServiceBookings = max(
                                        $popularServices->max('bookings_count'),
                                        1
                                    );
                                @endphp

                                <div
                                    class="h-full rounded-full bg-indigo-500"
                                    style="width: {{ ($item->bookings_count / $maxServiceBookings) * 100 }}%"
                                ></div>

                            </div>

                        </div>

                    @empty

                        <div class="py-8 text-center">

                            <p class="text-sm text-gray-400">
                                Даних поки немає.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>


        {{-- =========================================================
             MASTERS
        ========================================================== --}}

        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

            <div>
                <h3 class="font-semibold text-gray-900">
                    Статистика майстрів
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Кількість записів за поточний місяць
                </p>
            </div>


            @if($mastersStats->count())

                <div class="mt-5 space-y-4">

                    @php
                        $maxMasterBookings = max(
                            $mastersStats->max('bookings_count'),
                            1
                        );
                    @endphp

                    @foreach($mastersStats as $item)

                        <div>

                            <div class="flex items-center justify-between gap-4">

                                <div class="flex min-w-0 items-center gap-3">

                                    @if($item->master?->photo)

                                        <img
                                            src="{{ asset('storage/' . $item->master->photo) }}"
                                            alt="{{ $item->master->name }}"
                                            class="h-9 w-9 shrink-0 rounded-full object-cover"
                                        >

                                    @else

                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-sm font-semibold text-indigo-600">
                                            {{ mb_strtoupper(mb_substr($item->master?->name ?? 'М', 0, 1)) }}
                                        </div>

                                    @endif

                                    <span class="truncate text-sm font-medium text-gray-800">
                                    {{ $item->master?->name ?? 'Майстер' }}
                                </span>

                                </div>

                                <span class="shrink-0 text-sm font-semibold text-gray-900">
                                {{ $item->bookings_count }}
                            </span>

                            </div>

                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-gray-100">

                                <div
                                    class="h-full rounded-full bg-indigo-500"
                                    style="width: {{ ($item->bookings_count / $maxMasterBookings) * 100 }}%"
                                ></div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="py-10 text-center">

                    <p class="text-sm text-gray-400">
                        Даних про записи майстрів поки немає.
                    </p>

                </div>

            @endif

        </div>


        {{-- =========================================================
             TODAY
        ========================================================== --}}

        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-5 py-4">

                <div class="flex items-center justify-between">

                    <div>

                        <h3 class="font-semibold text-gray-900">
                            Записи на сьогодні
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ now()->locale('uk')->isoFormat('D MMMM YYYY') }}
                        </p>

                    </div>

                    <a
                        href="{{ route('admin.bookings.index', ['date' => now()->format('Y-m-d')]) }}"
                        class="text-sm font-medium text-indigo-600 hover:text-indigo-700"
                    >
                        Усі записи
                    </a>

                </div>

            </div>


            @if($todayBookings->count())

                <div class="divide-y divide-gray-100">

                    @foreach($todayBookings as $booking)

                        <a
                            href="{{ route('admin.bookings.show', $booking) }}"
                            class="block px-5 py-4 transition hover:bg-gray-50"
                        >

                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                                <div class="flex items-center gap-4">

                                    <div class="min-w-20 text-center">

                                        <p class="text-lg font-bold text-gray-900">
                                            {{ substr($booking->appointment_start, 0, 5) }}
                                        </p>

                                        <p class="text-xs text-gray-400">
                                            {{ substr($booking->appointment_end, 0, 5) }}
                                        </p>

                                    </div>


                                    <div class="h-10 w-px bg-gray-200"></div>


                                    <div>

                                        <p class="font-semibold text-gray-900">
                                            {{ $booking->client_name }}
                                        </p>

                                        <p class="mt-1 text-sm text-gray-500">
                                            {{ $booking->service?->name ?? '—' }}
                                            ·
                                            {{ $booking->master?->name ?? '—' }}
                                        </p>

                                    </div>

                                </div>


                                @if($booking->status === 'confirmed')

                                    <span class="inline-flex w-fit rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                    Підтверджено
                                </span>

                                @elseif($booking->status === 'completed')

                                    <span class="inline-flex w-fit rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Завершено
                                </span>

                                @endif

                            </div>

                        </a>

                    @endforeach

                </div>

            @else

                <div class="px-5 py-12 text-center">

                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-400">

                        <svg
                            class="h-7 w-7"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                            />
                        </svg>

                    </div>

                    <h3 class="mt-4 font-semibold text-gray-900">
                        На сьогодні записів немає
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Нові записи з'являться тут автоматично.
                    </p>

                </div>

            @endif

        </div>


        {{-- =========================================================
             UPCOMING
        ========================================================== --}}

        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-5 py-4">

                <div class="flex items-center justify-between">

                    <div>

                        <h3 class="font-semibold text-gray-900">
                            Найближчі записи
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Наступні записи клієнтів
                        </p>

                    </div>

                    <a
                        href="{{ route('admin.bookings.index') }}"
                        class="text-sm font-medium text-indigo-600 hover:text-indigo-700"
                    >
                        Переглянути всі
                    </a>

                </div>

            </div>


            @if($upcomingBookings->count())

                <div class="divide-y divide-gray-100">

                    @foreach($upcomingBookings as $booking)

                        <a
                            href="{{ route('admin.bookings.show', $booking) }}"
                            class="block px-5 py-4 transition hover:bg-gray-50"
                        >

                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                                <div>

                                    <p class="font-semibold text-gray-900">
                                        {{ $booking->client_name }}
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $booking->service?->name ?? '—' }}
                                        ·
                                        {{ $booking->master?->name ?? '—' }}
                                    </p>

                                </div>


                                <div class="text-left sm:text-right">

                                    <p class="text-sm font-semibold text-gray-900">
                                        {{ $booking->appointment_date->format('d.m.Y') }}
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ substr($booking->appointment_start, 0, 5) }}
                                        –
                                        {{ substr($booking->appointment_end, 0, 5) }}
                                    </p>

                                </div>

                            </div>

                        </a>

                    @endforeach

                </div>

            @else

                <div class="px-5 py-12 text-center">

                    <p class="text-sm text-gray-400">
                        Найближчих записів немає.
                    </p>

                </div>

            @endif

        </div>

    </div>


@endsection
