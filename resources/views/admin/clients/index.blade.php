@extends('admin.layouts.app')

@section('title', 'Клієнти')
@section('page_title', 'Клієнти')

@section('content')

    <div class="space-y-6">

        {{-- Заголовок --}}
        <div>
            <h2 class="text-2xl font-bold text-gray-900">
                Клієнти
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Перегляд клієнтів та історії їхніх записів.
            </p>
        </div>


        {{-- Пошук --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-5 py-4">
                <h3 class="font-semibold text-gray-900">
                    Пошук клієнта
                </h3>
            </div>

            <form
                method="GET"
                action="{{ route('admin.clients.index') }}"
                class="p-5"
            >

                <div class="flex flex-col gap-3 sm:flex-row">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Ім'я, телефон або email"
                        class="w-full rounded-xl border border-gray-300
                           px-4 py-2.5 text-sm outline-none
                           transition focus:border-indigo-500
                           focus:ring-2 focus:ring-indigo-100"
                    >

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center
                           rounded-xl bg-indigo-600 px-5 py-2.5
                           text-sm font-semibold text-white
                           transition hover:bg-indigo-700"
                    >
                        Знайти
                    </button>

                    @if(request('search'))

                        <a
                            href="{{ route('admin.clients.index') }}"
                            class="inline-flex items-center justify-center
                               rounded-xl border border-gray-300
                               bg-white px-5 py-2.5
                               text-sm font-medium text-gray-700
                               transition hover:bg-gray-50"
                        >
                            Скинути
                        </a>

                    @endif

                </div>

            </form>

        </div>


        {{-- Таблиця --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-5 py-4">

                <h3 class="font-semibold text-gray-900">
                    Список клієнтів
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Всього: {{ $clients->total() }}
                </p>

            </div>


            @if($clients->count())

                {{-- Desktop --}}
                <div class="hidden overflow-x-auto lg:block">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">

                        <tr>

                            <th class="px-5 py-3 text-left text-xs font-semibold
                                   uppercase tracking-wider text-gray-500">
                                Клієнт
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold
                                   uppercase tracking-wider text-gray-500">
                                Телефон
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold
                                   uppercase tracking-wider text-gray-500">
                                Email
                            </th>

                            <th class="px-5 py-3 text-center text-xs font-semibold
                                   uppercase tracking-wider text-gray-500">
                                Записів
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold
                                   uppercase tracking-wider text-gray-500">
                                Останній запис
                            </th>

                            <th class="px-5 py-3 text-right text-xs font-semibold
                                   uppercase tracking-wider text-gray-500">
                                Дії
                            </th>

                        </tr>

                        </thead>


                        <tbody class="divide-y divide-gray-200 bg-white">

                        @foreach($clients as $client)

                            <tr class="transition hover:bg-gray-50">

                                {{-- Клієнт --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    <div class="font-medium text-gray-900">
                                        {{ $client->client_name }}
                                    </div>

                                </td>


                                {{-- Телефон --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    <div class="text-sm text-gray-700">
                                        {{ $client->client_phone }}
                                    </div>

                                </td>


                                {{-- Email --}}
                                <td class="px-5 py-4">

                                    <div class="text-sm text-gray-700">
                                        {{ $client->client_email ?: '—' }}
                                    </div>

                                </td>


                                {{-- Кількість записів --}}
                                <td class="whitespace-nowrap px-5 py-4 text-center">

                                <span class="inline-flex min-w-8 justify-center
                                             rounded-full bg-indigo-50
                                             px-2.5 py-1 text-xs
                                             font-semibold text-indigo-700">
                                    {{ $client->bookings_count }}
                                </span>

                                </td>


                                {{-- Останній запис --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    @if($client->last_booking_date)

                                        <span class="text-sm font-medium text-gray-900">
                                        {{ \Carbon\Carbon::parse($client->last_booking_date)->format('d.m.Y') }}
                                    </span>

                                    @else

                                        <span class="text-sm text-gray-400">
                                        —
                                    </span>

                                    @endif

                                </td>


                                {{-- Дії --}}
                                <td class="whitespace-nowrap px-5 py-4 text-right">

                                    <a
                                        href="{{ route('admin.clients.show', [
                                        'name' => $client->client_name,
                                        'phone' => $client->client_phone,
                                    ]) }}"
                                        class="inline-flex items-center rounded-lg
                                           bg-indigo-600 px-3 py-1.5
                                           text-xs font-medium !text-white
                                           transition hover:bg-indigo-700"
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

                    @foreach($clients as $client)

                        <div class="p-5">

                            <div class="flex items-start justify-between gap-4">

                                <div>

                                    <p class="font-semibold text-gray-900">
                                        {{ $client->client_name }}
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $client->client_phone }}
                                    </p>

                                </div>

                                <span class="shrink-0 rounded-full
                                         bg-indigo-50 px-2.5 py-1
                                         text-xs font-semibold
                                         text-indigo-700">
                                {{ $client->bookings_count }} записів
                            </span>

                            </div>


                            <div class="mt-4 space-y-2 text-sm">

                                <div class="flex justify-between gap-4">

                                <span class="text-gray-500">
                                    Email
                                </span>

                                    <span class="text-right text-gray-700">
                                    {{ $client->client_email ?: '—' }}
                                </span>

                                </div>


                                <div class="flex justify-between gap-4">

                                <span class="text-gray-500">
                                    Останній запис
                                </span>

                                    <span class="font-medium text-gray-900">

                                    @if($client->last_booking_date)
                                            {{ \Carbon\Carbon::parse($client->last_booking_date)->format('d.m.Y') }}
                                        @else
                                            —
                                        @endif

                                </span>

                                </div>

                            </div>


                            <div class="mt-5">

                                <a
                                    href="{{ route('admin.clients.show', [
                                    'name' => $client->client_name,
                                    'phone' => $client->client_phone,
                                ]) }}"
                                    class="flex w-full items-center justify-center
                                       rounded-xl bg-indigo-600 px-4 py-2.5
                                       text-sm font-semibold !text-white
                                       transition hover:bg-indigo-700"
                                >
                                    Переглянути клієнта
                                </a>

                            </div>

                        </div>

                    @endforeach

                </div>


                {{-- Pagination --}}
                <div class="border-t border-gray-200 px-5 py-4">
                    {{ $clients->links() }}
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
                                d="M16 11c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM8 11c1.657 0 3-1.343 3-3S6.657 5 5 5 2 6.343 2 8s1.343 3 3 3zM2 20a6 6 0 0112 0M12 20a6 6 0 0110 0"
                            />
                        </svg>

                    </div>

                    <h3 class="mt-4 text-base font-semibold text-gray-900">
                        Клієнтів не знайдено
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Спробуйте змінити параметри пошуку.
                    </p>

                </div>

            @endif

        </div>

    </div>

@endsection
