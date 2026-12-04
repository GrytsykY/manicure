@extends('admin.layouts.app')

@section('title', 'Розклад — ' . $master->name)
@section('page_title', 'Розклад майстра')

@section('content')

    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">
                    Розклад
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Робочий графік майстра
                    <span class="font-semibold text-gray-700">
                    {{ $master->name }}
                </span>
                </p>
            </div>

            <a
                href="{{ route('admin.masters.schedule.exceptions', $master) }}"
                class="inline-flex items-center justify-center rounded-xl
                       border border-gray-300 bg-white px-5 py-2.5
                       text-sm font-semibold text-gray-700 shadow-sm
                       transition hover:bg-gray-50"
            >
                Винятки
            </a>
            <a
                href="{{ route('admin.masters.index') }}"
                class="inline-flex items-center justify-center rounded-xl
                   border border-gray-300 bg-white px-5 py-2.5
                   text-sm font-semibold text-gray-700
                   shadow-sm transition hover:bg-gray-50"
            >
                ← До майстрів
            </a>

        </div>

        {{-- Schedule --}}
        <form
            method="POST"
            action="{{ route('admin.masters.schedule.update', $master) }}"
        >

            @csrf
            @method('PUT')

            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-200 bg-gray-50 px-5 py-4">

                    <h3 class="text-base font-semibold text-gray-900">
                        Робочий тиждень
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Вкажіть робочі дні та години роботи майстра.
                    </p>

                </div>


                <div class="divide-y divide-gray-100">

                    @foreach($days as $dayNumber => $dayName)

                        @php
                            $schedule = $schedules->get($dayNumber);

                            $isWorking = $schedule
                                ? $schedule->is_working
                                : true;

                            $startTime = $schedule
                                ? \Carbon\Carbon::parse($schedule->start_time)->format('H:i')
                                : '09:00';

                            $endTime = $schedule
                                ? \Carbon\Carbon::parse($schedule->end_time)->format('H:i')
                                : '21:00';
                        @endphp

                        <div
                            class="schedule-row flex flex-col gap-4 px-5 py-5
                               sm:flex-row sm:items-center sm:justify-between"
                        >

                            {{-- Day --}}
                            <div class="flex items-center gap-4 sm:w-56">

                                <label class="relative inline-flex cursor-pointer items-center">

                                    <input
                                        type="checkbox"
                                        name="schedule[{{ $dayNumber }}][is_working]"
                                        value="1"
                                        class="peer sr-only working-toggle"
                                        data-day="{{ $dayNumber }}"
                                        {{ $isWorking ? 'checked' : '' }}
                                    >

                                    <div
                                        class="h-6 w-11 rounded-full bg-gray-200
                                           after:absolute after:left-[2px] after:top-[2px]
                                           after:h-5 after:w-5 after:rounded-full
                                           after:border after:border-gray-300
                                           after:bg-white after:transition-all
                                           peer-checked:bg-indigo-600
                                           peer-checked:after:translate-x-full
                                           peer-checked:after:border-white"
                                    ></div>

                                </label>

                                <div>

                                    <p class="font-semibold text-gray-900">
                                        {{ $dayName }}
                                    </p>

                                    <p
                                        class="text-xs text-gray-500 status-text"
                                        data-day="{{ $dayNumber }}"
                                    >
                                        {{ $isWorking ? 'Робочий день' : 'Вихідний' }}
                                    </p>

                                </div>

                            </div>


                            {{-- Time --}}
                            <div class="time-fields flex items-center gap-3">

                                <div>
                                    <label class="mb-1 block text-xs font-medium text-gray-500">
                                        Початок
                                    </label>

                                    <input
                                        type="time"
                                        name="schedule[{{ $dayNumber }}][start_time]"
                                        value="{{ $startTime }}"
                                        class="start-time w-full rounded-xl border border-gray-300
                                           bg-white px-3 py-2.5 text-sm text-gray-900
                                           outline-none transition
                                           focus:border-indigo-500 focus:ring-2
                                           focus:ring-indigo-500/20"
                                    >
                                </div>


                                <div class="pt-5 text-gray-400">
                                    —
                                </div>


                                <div>
                                    <label class="mb-1 block text-xs font-medium text-gray-500">
                                        Кінець
                                    </label>

                                    <input
                                        type="time"
                                        name="schedule[{{ $dayNumber }}][end_time]"
                                        value="{{ $endTime }}"
                                        class="end-time w-full rounded-xl border border-gray-300
                                           bg-white px-3 py-2.5 text-sm text-gray-900
                                           outline-none transition
                                           focus:border-indigo-500 focus:ring-2
                                           focus:ring-indigo-500/20"
                                    >
                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>


                {{-- Footer --}}
                <div class="flex flex-col gap-3 border-t border-gray-200 bg-gray-50
                        px-5 py-4 sm:flex-row sm:items-center sm:justify-between">

                    <p class="text-xs text-gray-500">
                        Наприклад: 09:00 — 21:00
                    </p>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-xl
                           bg-indigo-600 px-6 py-2.5 text-sm font-semibold
                           text-white shadow-sm transition hover:bg-indigo-700"
                    >
                        Зберегти розклад
                    </button>

                </div>

            </div>

        </form>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            document.querySelectorAll('.working-toggle').forEach(function (toggle) {

                const row = toggle.closest('.schedule-row');
                const day = toggle.dataset.day;

                const status = row.querySelector(
                    `.status-text[data-day="${day}"]`
                );

                const timeFields = row.querySelector('.time-fields');

                const timeInputs = row.querySelectorAll(
                    'input[type="time"]'
                );


                function updateState() {

                    if (toggle.checked) {

                        status.textContent = 'Робочий день';

                        timeFields.classList.remove('opacity-40');

                        timeInputs.forEach(function (input) {
                            input.disabled = false;
                        });

                    } else {

                        status.textContent = 'Вихідний';

                        timeFields.classList.add('opacity-40');

                        timeInputs.forEach(function (input) {
                            input.disabled = true;
                        });

                    }
                }


                toggle.addEventListener('change', updateState);

                // Початковий стан
                updateState();

            });

        });
    </script>



@endsection
