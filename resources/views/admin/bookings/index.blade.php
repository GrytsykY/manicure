@extends('admin.layouts.app')

@section('title', 'Записи')
@section('page_title', 'Записи')

@section('content')

    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    Записи
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Перегляд та керування записами клієнтів.
                </p>
            </div>

            <a
                href="{{ route('admin.bookings.create') }}"
                class="inline-flex items-center justify-center gap-2
               rounded-xl bg-indigo-600 px-5 py-2.5
               text-sm font-semibold !text-white
               shadow-sm transition hover:bg-indigo-700"
            >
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
                        d="M12 4v16m8-8H4"
                    />
                </svg>

                Новий запис
            </a>

        </div>

        {{-- Фільтри --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-5 py-4">
                <h3 class="font-semibold text-gray-900">
                    Пошук та фільтри
                </h3>
            </div>


            <form
                method="GET"
                action="{{ route('admin.bookings.index') }}"
                class="p-5"
            >

                <input
                    type="hidden"
                    name="period"
                    value="{{ request('period', 'today') }}"
                >

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">


                    {{-- Пошук --}}
                    <div>

                        <label
                            for="search"
                            class="mb-1.5 block text-sm font-medium text-gray-700"
                        >
                            Пошук
                        </label>

                        <input
                            id="search"
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Ім'я або телефон"
                            class="w-full rounded-xl border border-gray-300
                               px-4 py-2.5 text-sm outline-none
                               transition focus:border-indigo-500
                               focus:ring-2 focus:ring-indigo-100"
                        >

                    </div>


                    {{-- Дата --}}
                    <div>

                        <label
                            for="date"
                            class="mb-1.5 block text-sm font-medium text-gray-700"
                        >
                            Дата
                        </label>

                        <input
                            id="date"
                            type="date"
                            name="date"
                            value="{{ request('date') }}"
                            class="w-full rounded-xl border border-gray-300
                               px-4 py-2.5 text-sm outline-none
                               transition focus:border-indigo-500
                               focus:ring-2 focus:ring-indigo-100"
                        >

                    </div>


                    {{-- Майстер --}}
                    <div>

                        <label
                            for="master_id"
                            class="mb-1.5 block text-sm font-medium text-gray-700"
                        >
                            Майстер
                        </label>

                        <select
                            id="master_id"
                            name="master_id"
                            class="w-full rounded-xl border border-gray-300
                               bg-white px-4 py-2.5 text-sm outline-none
                               transition focus:border-indigo-500
                               focus:ring-2 focus:ring-indigo-100"
                        >

                            <option value="">
                                Усі майстри
                            </option>

                            @foreach($masters as $master)

                                <option
                                    value="{{ $master->id }}"
                                    @selected(request('master_id') == $master->id)
                                >
                                    {{ $master->name }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- Статус --}}
                    <div>

                        <label
                            for="status"
                            class="mb-1.5 block text-sm font-medium text-gray-700"
                        >
                            Статус
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="w-full rounded-xl border border-gray-300
                               bg-white px-4 py-2.5 text-sm outline-none
                               transition focus:border-indigo-500
                               focus:ring-2 focus:ring-indigo-100"
                        >

                            <option value="">
                                Усі статуси
                            </option>

                            <option
                                value="confirmed"
                                @selected(request('status') === 'confirmed')
                            >
                                Підтверджено
                            </option>

                            <option
                                value="completed"
                                @selected(request('status') === 'completed')
                            >
                                Завершено
                            </option>

                            <option
                                value="cancelled"
                                @selected(request('status') === 'cancelled')
                            >
                                Скасовано
                            </option>

                            <option
                                value="no_show"
                                @selected(request('status') === 'no_show')
                            >
                                Не прийшов
                            </option>

                        </select>

                    </div>

                </div>


                {{-- Кнопки --}}
                <div class="mt-5 flex flex-col gap-2 sm:flex-row">

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center
                           rounded-xl bg-indigo-600 px-5 py-2.5
                           text-sm font-semibold text-white
                           transition hover:bg-indigo-700"
                    >
                        Застосувати
                    </button>


                    <a
                        href="{{ route('admin.bookings.index') }}"
                        class="inline-flex items-center justify-center
                           rounded-xl border border-gray-300
                           bg-white px-5 py-2.5 text-sm font-medium
                           text-gray-700 transition hover:bg-gray-50"
                    >
                        Скинути
                    </a>

                </div>

            </form>

        </div>

        {{-- Кнопки перегляду за весь період і від сьогодні --}}
        <div class="mb-6">
            <div class="inline-flex rounded-xl border border-gray-200 bg-gray-100 p-1">

                <a
                    href="{{ route('admin.bookings.index', array_merge(request()->query(), ['period' => 'today', 'page' => 1])) }}"
                    class="rounded-lg px-5 py-2.5 text-sm font-semibold transition-all
                    {{ request('period', 'today') === 'today'
                    ? 'bg-emerald-700 text-white shadow-sm'
                    : 'text-gray-600 hover:bg-white hover:text-gray-900' }}"
                >
                <span class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/>
                    </svg>
                    Від сьогодні
                </span>
                </a>

                <a
                    href="{{ route('admin.bookings.index', array_merge(request()->query(), ['period' => 'all', 'page' => 1])) }}"
                    class="rounded-lg px-5 py-2.5 text-sm font-semibold transition-all
                    {{ request('period') === 'all'
                    ? 'bg-emerald-700 text-white shadow-sm'
                    : 'text-gray-600 hover:bg-white hover:text-gray-900' }}"
                >
                <span class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    Усі записи
                </span>
                </a>

            </div>
        </div>

        {{-- Таблиця --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-5 py-4">

                <div class="flex items-center justify-between">

                    <div>
                        <h3 class="font-semibold text-gray-900">
                            Список записів
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Всього: {{ $bookings->total() }}
                        </p>
                    </div>

                </div>

            </div>


            @if($bookings->count())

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
                                Послуга
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold
                                       uppercase tracking-wider text-gray-500">
                                Майстер
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold
                                       uppercase tracking-wider text-gray-500">
                                Дата / час
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold
                                       uppercase tracking-wider text-gray-500">
                                Статус
                            </th>

                            <th class="px-5 py-3 text-right text-xs font-semibold
                                       uppercase tracking-wider text-gray-500">
                                Дії
                            </th>

                        </tr>

                        </thead>


                        <tbody class="divide-y divide-gray-200 bg-white">

                        @foreach($bookings as $booking)

                            <tr class="transition hover:bg-gray-50">

                                {{-- Клієнт --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    <div class="font-medium text-gray-900">
                                        {{ $booking->client_name }}
                                    </div>

                                    <div class="mt-1 text-sm text-gray-500">
                                        {{ $booking->client_phone }}
                                    </div>

                                </td>


                                {{-- Послуга --}}
                                <td class="px-5 py-4">

                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $booking->service?->name ?? '—' }}
                                    </div>

                                </td>


                                {{-- Майстер --}}
                                <td class="px-5 py-4">

                                    <div class="text-sm text-gray-700">
                                        {{ $booking->master?->name ?? '—' }}
                                    </div>

                                </td>


                                {{-- Дата / час --}}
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


                                {{-- Дії --}}
                                <td class="whitespace-nowrap px-5 py-4 text-right">

                                    <div class="flex justify-end gap-2">

                                        {{-- Перегляд --}}
                                        <a
                                            href="{{ route('admin.bookings.show', $booking) }}"
                                            class="rounded-lg border border-gray-300
                                                   bg-white px-3 py-1.5 text-xs
                                                   font-medium text-gray-700
                                                   transition hover:bg-gray-50"
                                        >
                                            Перегляд
                                        </a>

                                        {{-- Редагування --}}
                                        @if($booking->status !== 'cancelled' && $booking->status !== 'completed')
                                            <a
                                                href="{{ route('admin.bookings.edit', $booking) }}"
                                                class="rounded-lg bg-indigo-600
                                                       px-3 py-1.5 text-xs
                                                       font-medium !text-white
                                                       transition hover:bg-indigo-700"
                                            >
                                                Редагувати
                                            </a>
                                        @endif


                                        {{-- Підтверджений запис --}}
                                        @if($booking->status === 'confirmed')

                                            {{-- Завершити --}}
                                            <form
                                                method="POST"
                                                action="{{ route('admin.bookings.complete', $booking) }}"
                                                onsubmit="return confirm('Позначити запис як завершений?')"
                                            >
                                                @csrf
                                                @method('PUT')

                                                <button
                                                    type="submit"
                                                    class="rounded-lg bg-green-600
                                                           px-3 py-1.5 text-xs
                                                           font-medium text-white
                                                           transition hover:bg-green-700"
                                                >
                                                    Завершити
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
                                                    class="rounded-lg border border-gray-300
                                                       bg-white px-3 py-1.5 text-xs
                                                       font-medium text-gray-600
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
                                                    class="rounded-lg px-3 py-1.5 text-xs
                                                           font-medium text-orange-600
                                                           transition hover:bg-orange-50"
                                                >
                                                    Скасувати
                                                </button>
                                            </form>

                                        @endif

                                    </div>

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
                                        {{ $booking->client_name }}
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $booking->client_phone }}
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


                                <div class="flex justify-between gap-4">
                                <span class="text-gray-500">
                                    Дата
                                </span>

                                    <span class="font-medium text-gray-900">
                                    {{ $booking->appointment_date->format('d.m.Y') }}
                                </span>
                                </div>


                                <div class="flex justify-between gap-4">
                                <span class="text-gray-500">
                                    Час
                                </span>

                                    <span class="font-medium text-gray-900">
                                    {{ substr($booking->appointment_start, 0, 5) }}
                                    –
                                    {{ substr($booking->appointment_end, 0, 5) }}
                                </span>
                                </div>

                            </div>


                            <div class="mt-5 flex gap-2">

                                <a
                                    href="{{ route('admin.bookings.show', $booking) }}"
                                    class="flex-1 rounded-xl border border-gray-300
                                       bg-white px-3 py-2 text-center text-sm
                                       font-medium text-gray-700 hover:bg-gray-50"
                                >
                                    Перегляд
                                </a>

                                <a
                                    href="{{ route('admin.bookings.edit', $booking) }}"
                                    class="flex-1 rounded-xl bg-indigo-600
                                       px-3 py-2 text-center text-sm
                                       font-medium !text-white hover:bg-indigo-700"
                                >
                                    Редагувати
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

                {{-- Немає записів --}}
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
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                            />
                        </svg>

                    </div>

                    <h3 class="mt-4 text-base font-semibold text-gray-900">
                        Записів не знайдено
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Спробуйте змінити параметри пошуку або фільтрів.
                    </p>

                </div>

            @endif

        </div>

    </div>

@endsection

