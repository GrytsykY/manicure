@extends('admin.layouts.app')

@section('title', 'Винятки розкладу — ' . $master->name)
@section('page_title', 'Винятки розкладу')

@section('content')

    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">
                    Винятки розкладу
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Особливі робочі дні для майстра
                    <span class="font-semibold text-gray-700">
                    {{ $master->name }}
                </span>
                </p>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row">

                <a
                    href="{{ route('admin.masters.schedule.edit', $master) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl
                       border border-gray-300 bg-white px-5 py-2.5
                       text-sm font-semibold text-gray-700 shadow-sm
                       transition hover:bg-gray-50"
                >
                    ← Звичайний розклад
                </a>

                <a
                    href="{{ route('admin.masters.index') }}"
                    class="inline-flex items-center justify-center rounded-xl
                       border border-gray-300 bg-white px-5 py-2.5
                       text-sm font-semibold text-gray-700 shadow-sm
                       transition hover:bg-gray-50"
                >
                    До майстрів
                </a>

            </div>

        </div>


        {{-- Add exception --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 bg-gray-50 px-5 py-4">

                <h3 class="text-base font-semibold text-gray-900">
                    Додати виняток
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Вкажіть особливий графік роботи майстра на конкретну дату.
                </p>

            </div>


            <form
                method="POST"
                action="{{ route('admin.masters.schedule.exceptions.store', $master) }}"
                id="exceptionForm"
            >

                @csrf

                <div class="space-y-6 px-5 py-6">

                    {{-- Type --}}
                    <div>

                        <label class="mb-3 block text-sm font-semibold text-gray-900">
                            Тип винятку
                        </label>

                        <div class="grid gap-3 sm:grid-cols-2">

                            {{-- Day off --}}
                            <label
                                class="exception-type cursor-pointer"
                                data-type="day_off"
                            >

                                <input
                                    type="radio"
                                    name="type"
                                    value="day_off"
                                    class="peer sr-only"
                                    {{ old('type', 'day_off') === 'day_off' ? 'checked' : '' }}
                                >

                                <div
                                    class="rounded-xl border border-gray-200 bg-white p-4
                                       transition
                                       peer-checked:border-red-300
                                       peer-checked:bg-red-50
                                       hover:border-gray-300"
                                >

                                    <div class="flex items-start gap-3">

                                        <div
                                            class="flex h-10 w-10 shrink-0 items-center justify-center
                                               rounded-lg bg-red-100 text-red-600"
                                        >
                                            <svg
                                                class="h-5 w-5"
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

                                        <div>

                                            <p class="text-sm font-semibold text-gray-900">
                                                Вихідний
                                            </p>

                                            <p class="mt-1 text-xs text-gray-500">
                                                Майстер не приймає клієнтів цього дня.
                                            </p>

                                        </div>

                                    </div>

                                </div>

                            </label>


                            {{-- Override --}}
                            <label
                                class="exception-type cursor-pointer"
                                data-type="override"
                            >

                                <input
                                    type="radio"
                                    name="type"
                                    value="override"
                                    class="peer sr-only"
                                    {{ old('type') === 'override' ? 'checked' : '' }}
                                >

                                <div
                                    class="rounded-xl border border-gray-200 bg-white p-4
                                       transition
                                       peer-checked:border-indigo-300
                                       peer-checked:bg-indigo-50
                                       hover:border-gray-300"
                                >

                                    <div class="flex items-start gap-3">

                                        <div
                                            class="flex h-10 w-10 shrink-0 items-center justify-center
                                               rounded-lg bg-indigo-100 text-indigo-600"
                                        >
                                            <svg
                                                class="h-5 w-5"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"
                                                />
                                            </svg>
                                        </div>

                                        <div>

                                            <p class="text-sm font-semibold text-gray-900">
                                                Змінений графік
                                            </p>

                                            <p class="mt-1 text-xs text-gray-500">
                                                Майстер працює за іншим часом цього дня.
                                            </p>

                                        </div>

                                    </div>

                                </div>

                            </label>

                        </div>

                    </div>


                    {{-- Date --}}
                    <div class="max-w-md">

                        <label
                            for="date"
                            class="mb-2 block text-sm font-semibold text-gray-900"
                        >
                            Дата
                        </label>

                        <input
                            type="date"
                            id="date"
                            name="date"
                            value="{{ old('date') }}"
                            min="{{ now()->format('Y-m-d') }}"
                            required
                            class="block w-full rounded-xl border border-gray-300
                               bg-white px-4 py-2.5 text-sm text-gray-900
                               outline-none transition
                               focus:border-indigo-500
                               focus:ring-2 focus:ring-indigo-500/20"
                        >

                    </div>


                    {{-- Time --}}
                    <div
                        id="timeFields"
                        class="grid max-w-md grid-cols-1 gap-4 sm:grid-cols-2"
                    >
                        <div>
                            <label
                                for="start_time"
                                class="mb-2 block text-sm font-semibold text-gray-900"
                            >
                                Початок
                            </label>

                            <input
                                type="time"
                                id="start_time"
                                name="start_time"
                                value="{{ old('start_time', '09:00') }}"
                                class="block w-full rounded-xl border border-gray-300
                   bg-white px-4 py-2.5 text-sm text-gray-900
                   outline-none transition
                   focus:border-indigo-500
                   focus:ring-2 focus:ring-indigo-500/20"
                            >
                        </div>

                        <div>
                            <label
                                for="end_time"
                                class="mb-2 block text-sm font-semibold text-gray-900"
                            >
                                Кінець
                            </label>

                            <input
                                type="time"
                                id="end_time"
                                name="end_time"
                                value="{{ old('end_time', '21:00') }}"
                                class="block w-full rounded-xl border border-gray-300
                   bg-white px-4 py-2.5 text-sm text-gray-900
                   outline-none transition
                   focus:border-indigo-500
                   focus:ring-2 focus:ring-indigo-500/20"
                            >
                        </div>
                    </div>


                    {{-- Reason --}}
                    <div>

                        <label
                            for="reason"
                            class="mb-2 block text-sm font-semibold text-gray-900"
                        >
                            Причина
                            <span class="font-normal text-gray-400">
                            (необов'язково)
                        </span>
                        </label>

                        <input
                            type="text"
                            id="reason"
                            name="reason"
                            value="{{ old('reason') }}"
                            maxlength="255"
                            placeholder="Наприклад: особисті обставини"
                            class="block w-full rounded-xl border border-gray-300
                               bg-white px-4 py-2.5 text-sm text-gray-900
                               outline-none transition
                               placeholder:text-gray-400
                               focus:border-indigo-500
                               focus:ring-2 focus:ring-indigo-500/20"
                        >

                    </div>

                </div>


                {{-- Form footer --}}
                <div
                    class="flex flex-col gap-3 border-t border-gray-200 bg-gray-50
                       px-5 py-4 sm:flex-row sm:items-center sm:justify-between"
                >

                    <p class="text-xs text-gray-500">
                        Виняток діятиме тільки для вказаної дати.
                    </p>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-xl
                           bg-indigo-600 px-6 py-2.5 text-sm font-semibold
                           text-white shadow-sm transition hover:bg-indigo-700"
                    >
                        Зберегти виняток
                    </button>

                </div>

            </form>

        </div>


        {{-- Existing exceptions --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 bg-gray-50 px-5 py-4">

                <h3 class="text-base font-semibold text-gray-900">
                    Заплановані винятки
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Особливі дні, які відрізняються від звичайного розкладу.
                </p>

            </div>


            @if($daysOff->isNotEmpty() || $overrides->isNotEmpty())

                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">

                        <tr>

                            <th
                                class="px-5 py-3 text-left text-xs font-semibold
                                   uppercase tracking-wider text-gray-500"
                            >
                                Дата
                            </th>

                            <th
                                class="px-5 py-3 text-left text-xs font-semibold
                                   uppercase tracking-wider text-gray-500"
                            >
                                Тип
                            </th>

                            <th
                                class="px-5 py-3 text-left text-xs font-semibold
                                   uppercase tracking-wider text-gray-500"
                            >
                                Час
                            </th>

                            <th
                                class="px-5 py-3 text-left text-xs font-semibold
                                   uppercase tracking-wider text-gray-500"
                            >
                                Причина
                            </th>

                            <th
                                class="px-5 py-3 text-right text-xs font-semibold
                                   uppercase tracking-wider text-gray-500"
                            >
                                Дії
                            </th>

                        </tr>

                        </thead>


                        <tbody class="divide-y divide-gray-100">

                        {{-- Days off --}}
                        @foreach($daysOff as $dayOff)

                            <tr class="transition hover:bg-gray-50">

                                <td class="whitespace-nowrap px-5 py-4">

                                    <span class="text-sm font-semibold text-gray-900">
                                        {{ $dayOff->date->format('d.m.Y') }}
                                    </span>

                                </td>


                                <td class="whitespace-nowrap px-5 py-4">

                                    <span
                                        class="inline-flex rounded-full bg-red-100 px-3 py-1
                                               text-xs font-semibold text-red-700"
                                    >
                                        Вихідний
                                    </span>

                                </td>


                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-400">
                                    —
                                </td>


                                <td class="px-5 py-4 text-sm text-gray-600">

                                    {{ $dayOff->reason ?: '—' }}

                                </td>


                                <td class="whitespace-nowrap px-5 py-4 text-right">

                                    <button
                                        type="button"
                                        onclick="openDeleteModal(
                                            'day_off',
                                            {{ $dayOff->id }},
                                            '{{ $dayOff->date->format('d.m.Y') }}'
                                        )"
                                        class="rounded-lg px-3 py-2 text-sm font-medium
                                               text-red-600 transition hover:bg-red-50"
                                    >
                                        Видалити
                                    </button>

                                </td>

                            </tr>

                        @endforeach


                        {{-- Overrides --}}
                        @foreach($overrides as $override)

                            <tr class="transition hover:bg-gray-50">

                                <td class="whitespace-nowrap px-5 py-4">

                                    <span class="text-sm font-semibold text-gray-900">
                                        {{ $override->date->format('d.m.Y') }}
                                    </span>

                                </td>


                                <td class="whitespace-nowrap px-5 py-4">

                                    <span
                                        class="inline-flex rounded-full bg-indigo-100 px-3 py-1
                                               text-xs font-semibold text-indigo-700"
                                    >
                                        Змінений графік
                                    </span>

                                </td>


                                <td class="whitespace-nowrap px-5 py-4">

                                    <span class="text-sm text-gray-700">
                                        {{ \Carbon\Carbon::parse($override->start_time)->format('H:i') }}
                                        —
                                        {{ \Carbon\Carbon::parse($override->end_time)->format('H:i') }}
                                    </span>

                                </td>


                                <td class="px-5 py-4 text-sm text-gray-600">

                                    {{ $override->reason ?: '—' }}

                                </td>


                                <td class="whitespace-nowrap px-5 py-4 text-right">

                                    <button
                                        type="button"
                                        onclick="openDeleteModal(
                                            'override',
                                            {{ $override->id }},
                                            '{{ $override->date->format('d.m.Y') }}'
                                        )"
                                        class="rounded-lg px-3 py-2 text-sm font-medium
                                               text-red-600 transition hover:bg-red-50"
                                    >
                                        Видалити
                                    </button>

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="flex flex-col items-center justify-center px-5 py-16 text-center">

                    <div
                        class="flex h-16 w-16 items-center justify-center
                           rounded-full bg-gray-100"
                    >

                        <svg
                            class="h-8 w-8 text-gray-400"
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

                    <h3 class="mt-4 text-base font-semibold text-gray-900">
                        Винятків поки немає
                    </h3>

                    <p class="mt-1 max-w-sm text-sm text-gray-500">
                        Додайте вихідний або змінений графік на конкретну дату.
                    </p>

                </div>

            @endif

        </div>

    </div>


    {{-- Delete Modal --}}
    <div
        id="deleteExceptionModal"
        class="fixed inset-0 z-50 hidden"
        aria-labelledby="deleteExceptionTitle"
        role="dialog"
        aria-modal="true"
    >

        {{-- Background --}}
        <div
            class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm"
            onclick="closeDeleteModal()"
        ></div>


        {{-- Modal --}}
        <div class="relative flex min-h-full items-center justify-center p-4">

            <div
                class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl"
                onclick="event.stopPropagation()"
            >

                {{-- Icon --}}
                <div class="flex justify-center pt-7">

                    <div
                        class="flex h-14 w-14 items-center justify-center
                           rounded-full bg-red-50"
                    >

                        <svg
                            class="h-7 w-7 text-red-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h10"
                            />
                        </svg>

                    </div>

                </div>


                {{-- Content --}}
                <div class="px-6 pb-6 pt-5 text-center">

                    <h3
                        id="deleteExceptionTitle"
                        class="text-lg font-semibold text-gray-900"
                    >
                        Видалити виняток?
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-gray-500">

                        Ви дійсно хочете видалити виняток
                        <span
                            id="deleteExceptionDate"
                            class="font-semibold text-gray-800"
                        ></span>?

                    </p>

                    <p class="mt-1 text-xs text-red-500">
                        Після видалення буде діяти звичайний розклад майстра.
                    </p>

                </div>


                {{-- Actions --}}
                <div
                    class="flex gap-3 border-t border-gray-100 bg-gray-50
                       px-6 py-4"
                >

                    <button
                        type="button"
                        onclick="closeDeleteModal()"
                        class="flex-1 rounded-xl border border-gray-300 bg-white
                           px-4 py-2.5 text-sm font-semibold text-gray-700
                           transition hover:bg-gray-50"
                    >
                        Скасувати
                    </button>


                    <form
                        id="deleteExceptionForm"
                        method="POST"
                        class="flex-1"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="w-full rounded-xl bg-red-600 px-4 py-2.5
                               text-sm font-semibold text-white shadow-sm
                               transition hover:bg-red-700"
                        >
                            Видалити
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>


    <script>
        function openDeleteModal(type, id, date) {

            const modal = document.getElementById('deleteExceptionModal');
            const form = document.getElementById('deleteExceptionForm');
            const dateElement = document.getElementById('deleteExceptionDate');

            if (type === 'day_off') {

                form.action = "{{ route('admin.masters.schedule.exceptions.day-off.destroy', [
            'master' => $master->id,
            'dayOff' => '__ID__'
        ]) }}".replace('__ID__', id);

            } else {

                form.action = "{{ route('admin.masters.schedule.exceptions.override.destroy', [
            'master' => $master->id,
            'override' => '__ID__'
        ]) }}".replace('__ID__', id);

            }

            dateElement.textContent = date;

            modal.classList.remove('hidden');

            document.body.classList.add('overflow-hidden');
        }


        function closeDeleteModal() {

            const modal = document.getElementById('deleteExceptionModal');

            modal.classList.add('hidden');

            document.body.classList.remove('overflow-hidden');
        }


        document.addEventListener('keydown', function (event) {

            if (event.key === 'Escape') {
                closeDeleteModal();
            }

        });
    </script>

@endsection
