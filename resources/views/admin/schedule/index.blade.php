@extends('admin.layouts.app')

@section('title', 'Розклад')
@section('page_title', 'Розклад')

@section('content')

    <div class="space-y-6">

        {{-- Заголовок --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    Розклад
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Записи майстрів на вибрану дату.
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


        {{-- Навігація по даті --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

            <form
                method="GET"
                action="{{ route('admin.schedule.index') }}"
                class="flex flex-col gap-3 sm:flex-row sm:items-end"
            >

                <div class="flex-1">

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
                        value="{{ $date->format('Y-m-d') }}"
                        class="w-full rounded-xl border border-gray-300
                           px-4 py-2.5 text-sm outline-none
                           transition focus:border-indigo-500
                           focus:ring-2 focus:ring-indigo-100"
                    >

                </div>

                <button
                    type="submit"
                    class="rounded-xl bg-indigo-600 px-5 py-2.5
                       text-sm font-semibold text-white
                       transition hover:bg-indigo-700"
                >
                    Показати
                </button>

                <a
                    href="{{ route('admin.schedule.index', ['date' => now()->format('Y-m-d')]) }}"
                    class="rounded-xl border border-gray-300 bg-white
                       px-5 py-2.5 text-center text-sm font-medium
                       text-gray-700 transition hover:bg-gray-50"
                >
                    Сьогодні
                </a>

            </form>

        </div>


        {{-- Поточна дата --}}
        <div class="flex items-center justify-between">

            <div>

                <h3 class="text-lg font-semibold text-gray-900">
                    {{ $date->translatedFormat('l, d F Y') }}
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    {{ $bookings->flatten()->count() }} записів
                </p>

            </div>

        </div>


        {{-- Розклад --}}
        @if($masters->count())

            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="overflow-x-auto">

                    <div
                        class="grid min-w-[900px]"
                        style="grid-template-columns: repeat({{ $masters->count() }}, minmax(260px, 1fr));"
                    >

                        @foreach($masters as $master)

                            {{-- Колонка майстра --}}
                            <div class="border-r border-gray-200 last:border-r-0">

                                {{-- Заголовок --}}
                                <div class="sticky top-0 z-10 border-b border-gray-200
                                        bg-gray-50 px-4 py-4">

                                    <div class="font-semibold text-gray-900">
                                        {{ $master->name }}
                                    </div>

                                    <div class="mt-1 text-xs text-gray-500">
                                        {{ $bookings->get($master->id, collect())->count() }}
                                        записів
                                    </div>

                                </div>


                                {{-- Записи --}}
                                <div class="min-h-[500px] space-y-3 p-4">

                                    @forelse($bookings->get($master->id, collect()) as $booking)

                                        <a
                                            href="{{ route('admin.bookings.show', $booking) }}"
                                            class="block rounded-xl border p-4
                                               transition hover:-translate-y-0.5
                                               hover:shadow-md
                                               @if($booking->status === 'completed')
                                                   border-green-200 bg-green-50
                                               @elseif($booking->status === 'confirmed')
                                                   border-blue-200 bg-blue-50
                                               @else
                                                   border-gray-200 bg-gray-50
                                               @endif"
                                        >

                                            {{-- Час --}}
                                            <div class="flex items-center justify-between gap-3">

                                                <div class="text-lg font-bold text-gray-900">
                                                    {{ substr($booking->appointment_start, 0, 5) }}
                                                    –
                                                    {{ substr($booking->appointment_end, 0, 5) }}
                                                </div>

                                                @if($booking->status === 'confirmed')

                                                    <span class="rounded-full bg-blue-100
                                                             px-2.5 py-1 text-xs font-semibold
                                                             text-blue-700">
                                                    Підтверджено
                                                </span>

                                                @elseif($booking->status === 'completed')

                                                    <span class="rounded-full bg-green-100
                                                             px-2.5 py-1 text-xs font-semibold
                                                             text-green-700">
                                                    Завершено
                                                </span>

                                                @elseif($booking->status === 'cancelled')

                                                    <span class="rounded-full bg-red-100
                                                             px-2.5 py-1 text-xs font-semibold
                                                             text-red-700">
                                                    Скасовано
                                                </span>

                                                @elseif($booking->status === 'no_show')

                                                    <span class="rounded-full bg-gray-100
                                                             px-2.5 py-1 text-xs font-semibold
                                                             text-gray-700">
                                                    Не прийшов
                                                </span>

                                                @endif

                                            </div>


                                            {{-- Клієнт --}}
                                            <div class="mt-3">

                                                <p class="font-semibold text-gray-900">
                                                    {{ $booking->client_name }}
                                                </p>

                                                <p class="mt-1 text-sm text-gray-500">
                                                    {{ $booking->client_phone }}
                                                </p>

                                            </div>


                                            {{-- Послуга --}}
                                            <div class="mt-3 border-t border-black/5 pt-3">

                                                <p class="text-sm font-medium text-gray-700">
                                                    {{ $booking->service?->name ?? '—' }}
                                                </p>

                                            </div>

                                        </a>

                                    @empty

                                        <div class="flex min-h-[300px] items-center justify-center">

                                            <div class="text-center">

                                                <div class="mx-auto flex h-12 w-12
                                                        items-center justify-center
                                                        rounded-full bg-gray-100
                                                        text-gray-400">

                                                    <svg
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        class="h-6 w-6"
                                                        fill="none"
                                                        viewBox="0 0 24 24"
                                                        stroke="currentColor"
                                                        stroke-width="1.5"
                                                    >
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            d="M12 6v6l4 2"
                                                        />
                                                    </svg>

                                                </div>

                                                <p class="mt-3 text-sm text-gray-400">
                                                    Немає записів
                                                </p>

                                            </div>

                                        </div>

                                    @endforelse

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>

        @else

            <div class="rounded-2xl border border-gray-200 bg-white
                    px-5 py-16 text-center shadow-sm">

                <h3 class="text-base font-semibold text-gray-900">
                    Немає активних майстрів
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Додайте майстра, щоб він з'явився в розкладі.
                </p>

            </div>

        @endif

    </div>

@endsection
