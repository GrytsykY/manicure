@extends('admin.layouts.app')

@section('title', 'Клієнт')
@section('page_title', 'Клієнт')

@section('content')

    <div class="space-y-6">

        {{-- Заголовок --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    {{ $client->client_name }}
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Інформація про клієнта та історія записів.
                </p>
            </div>

            <a
                href="{{ route('admin.clients.index') }}"
                class="inline-flex items-center justify-center rounded-xl
                   border border-gray-300 bg-white px-4 py-2.5
                   text-sm font-medium text-gray-700
                   transition hover:bg-gray-50"
            >
                ← До клієнтів
            </a>

        </div>


        {{-- Інформація про клієнта --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

            {{-- Контактна інформація --}}
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm lg:col-span-2">

                <div class="border-b border-gray-200 px-5 py-4">

                    <h3 class="font-semibold text-gray-900">
                        Контактна інформація
                    </h3>

                </div>

                <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2">

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Ім'я
                        </p>

                        <p class="mt-1 text-sm font-semibold text-gray-900">
                            {{ $client->client_name }}
                        </p>
                    </div>


                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Телефон
                        </p>

                        <p class="mt-1 text-sm font-semibold text-gray-900">
                            {{ $client->client_phone }}
                        </p>
                    </div>


                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Email
                        </p>

                        <p class="mt-1 text-sm text-gray-700">
                            {{ $client->client_email ?: 'Не вказано' }}
                        </p>
                    </div>


                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Всього записів
                        </p>

                        <p class="mt-1 text-sm font-semibold text-indigo-600">
                            {{ $bookings->total() }}
                        </p>
                    </div>

                </div>

            </div>


            {{-- Швидка дія --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                <h3 class="font-semibold text-gray-900">
                    Швидка дія
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Створити новий запис для цього клієнта.
                </p>

                <a
                    href="{{ route('admin.bookings.create') }}"
                    class="mt-5 flex w-full items-center justify-center
                       rounded-xl bg-indigo-600 px-4 py-2.5
                       text-sm font-semibold text-white
                       transition hover:bg-indigo-700"
                >
                    + Новий запис
                </a>

            </div>

        </div>


        {{-- Історія записів --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-5 py-4">

                <h3 class="font-semibold text-gray-900">
                    Історія записів
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Усі записи цього клієнта.
                </p>

            </div>


            @if($bookings->count())

                {{-- Desktop --}}
                <div class="hidden overflow-x-auto lg:block">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">

                        <tr>

                            <th class="px-5 py-3 text-left text-xs font-semibold
                                   uppercase tracking-wider text-gray-500">
                                Дата / час
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold
                                   uppercase tracking-wider text-gray-500">
                                Послуга
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold
                                   uppercase tracking-wider text-gray-500">
                                Майстер
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold
                                   uppercase tracking-wider text-gray-500">
                                Статус
                            </th>

                            <th class="px-5 py-3 text-right text-xs font-semibold
                                   uppercase tracking-wider text-gray-500">
                                Дія
                            </th>

                        </tr>

                        </thead>


                        <tbody class="divide-y divide-gray-200 bg-white">

                        @foreach($bookings as $booking)

                            <tr class="transition hover:bg-gray-50">

                                {{-- Дата --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $booking->appointment_date->format('d.m.Y') }}
                                    </div>

                                    <div class="mt-1 text-sm text-gray-500">
                                        {{ substr($booking->appointment_start, 0, 5) }}
                                        –
                                        {{ substr($booking->appointment_end, 0, 5) }}
                                    </div>

                                </td>


                                {{-- Послуга --}}
                                <td class="px-5 py-4">

                                <span class="text-sm font-medium text-gray-900">
                                    {{ $booking->service?->name ?? '—' }}
                                </span>

                                </td>


                                {{-- Майстер --}}
                                <td class="px-5 py-4">

                                <span class="text-sm text-gray-700">
                                    {{ $booking->master?->name ?? '—' }}
                                </span>

                                </td>


                                {{-- Статус --}}
                                <td class="px-5 py-4">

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

                                </td>


                                {{-- Дія --}}
                                <td class="whitespace-nowrap px-5 py-4 text-right">

                                    <a
                                        href="{{ route('admin.bookings.show', $booking) }}"
                                        class="inline-flex items-center rounded-lg
                                           border border-gray-300 bg-white
                                           px-3 py-1.5 text-xs font-medium
                                           text-gray-700 transition
                                           hover:bg-gray-50"
                                    >
                                        Перегляд
                                    </a>

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>


                {{-- Mobile --}}
                <div class="divide-y divide-gray-200 lg:hidden">

                    @foreach($bookings as $booking)

                        <div class="p-5">

                            <div class="flex items-start justify-between gap-4">

                                <div>

                                    <p class="font-semibold text-gray-900">
                                        {{ $booking->appointment_date->format('d.m.Y') }}
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ substr($booking->appointment_start, 0, 5) }}
                                        –
                                        {{ substr($booking->appointment_end, 0, 5) }}
                                    </p>

                                </div>


                                @if($booking->status === 'confirmed')

                                    <span class="shrink-0 rounded-full bg-blue-100
                                             px-2.5 py-1 text-xs font-semibold text-blue-700">
                                    Підтверджено
                                </span>

                                @elseif($booking->status === 'completed')

                                    <span class="shrink-0 rounded-full bg-green-100
                                             px-2.5 py-1 text-xs font-semibold text-green-700">
                                    Завершено
                                </span>

                                @elseif($booking->status === 'cancelled')

                                    <span class="shrink-0 rounded-full bg-red-100
                                             px-2.5 py-1 text-xs font-semibold text-red-700">
                                    Скасовано
                                </span>

                                @elseif($booking->status === 'no_show')

                                    <span class="shrink-0 rounded-full bg-gray-100
                                             px-2.5 py-1 text-xs font-semibold text-gray-700">
                                    Не прийшов
                                </span>

                                @endif

                            </div>


                            <div class="mt-4 space-y-2 text-sm">

                                <div class="flex justify-between gap-4">

                                <span class="text-gray-500">
                                    Послуга
                                </span>

                                    <span class="text-right font-medium text-gray-900">
                                    {{ $booking->service?->name ?? '—' }}
                                </span>

                                </div>


                                <div class="flex justify-between gap-4">

                                <span class="text-gray-500">
                                    Майстер
                                </span>

                                    <span class="text-right text-gray-700">
                                    {{ $booking->master?->name ?? '—' }}
                                </span>

                                </div>

                            </div>


                            <div class="mt-5">

                                <a
                                    href="{{ route('admin.bookings.show', $booking) }}"
                                    class="flex w-full items-center justify-center
                                       rounded-xl border border-gray-300
                                       bg-white px-4 py-2.5
                                       text-sm font-medium text-gray-700
                                       transition hover:bg-gray-50"
                                >
                                    Переглянути запис
                                </a>

                            </div>

                        </div>

                    @endforeach

                </div>


                {{-- Pagination --}}
                <div class="border-t border-gray-200 px-5 py-4">
                    {{ $bookings->links() }}
                </div>

            @else

                <div class="px-5 py-16 text-center">

                    <div class="mx-auto flex h-14 w-14 items-center justify-center
                            rounded-full bg-gray-100 text-gray-400">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-7 w-7"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2 2 0 002 2z"
                            />
                        </svg>

                    </div>

                    <h3 class="mt-4 text-base font-semibold text-gray-900">
                        Записів немає
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Для цього клієнта ще немає записів.
                    </p>

                </div>

            @endif

        </div>

    </div>

@endsection
