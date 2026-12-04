@extends('admin.layouts.app')

@section('title', 'Графік роботи салону')

@section('content')

    @php

        $dayNames = [
            1 => 'Понеділок',
            2 => 'Вівторок',
            3 => 'Середа',
            4 => 'Четвер',
            5 => 'Пʼятниця',
            6 => 'Субота',
            7 => 'Неділя',
        ];

    @endphp


    <div class="max-w-5xl mx-auto">

        <div class="mb-6">

            <h1 class="text-2xl font-bold text-gray-900">
                Графік роботи салону
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Налаштуйте робочі дні та години роботи салону.
            </p>

        </div>


        @if(session('success'))

            <div
                class="mb-6 rounded-xl border border-green-200
                       bg-green-50 px-4 py-3 text-green-800"
            >
                {{ session('success') }}
            </div>

        @endif


        @if($errors->any())

            <div
                class="mb-6 rounded-xl border border-red-200
                       bg-red-50 px-4 py-3 text-red-700"
            >

                <ul class="list-disc pl-5">

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        <form
            action="{{ route('admin.business-hours.update') }}"
            method="POST"
        >

            @csrf
            @method('PUT')


            <div
                class="overflow-hidden rounded-2xl
                       border border-gray-200 bg-white shadow-sm"
            >

                @foreach($dayNames as $dayNumber => $dayName)

                    @php

                        $hour = $hours->get($dayNumber);

                        $isWorking = old(
                            "hours.$dayNumber.is_working",
                            $hour?->is_working ? '1' : '0'
                        ) === '1';

                    @endphp


                    <div
                        class="business-hour-row
                               grid gap-4 border-b border-gray-100
                               p-5 last:border-b-0
                               md:grid-cols-[180px_140px_1fr]"
                        data-business-hour
                    >

                        {{-- День --}}

                        <div class="flex items-center">

                            <span class="font-semibold text-gray-800">
                                {{ $dayName }}
                            </span>

                        </div>


                        {{-- Робочий / вихідний --}}

                        <div class="flex items-center gap-2">

                            <input
                                type="hidden"
                                name="hours[{{ $dayNumber }}][is_working]"
                                value="0"
                            >

                            <input
                                type="checkbox"
                                id="working-{{ $dayNumber }}"
                                name="hours[{{ $dayNumber }}][is_working]"
                                value="1"
                                class="h-4 w-4"
                                data-working-checkbox
                                @checked($isWorking)
                            >

                            <label
                                for="working-{{ $dayNumber }}"
                                class="text-sm font-medium text-gray-700"
                            >
                                Робочий
                            </label>

                        </div>


                        {{-- Час --}}

                        <div
                            class="flex flex-wrap items-center gap-3"
                            data-time-fields
                        >

                            <div>

                                <label
                                    class="mb-1 block text-xs text-gray-500"
                                >
                                    Початок
                                </label>

                                <input
                                    type="time"
                                    name="hours[{{ $dayNumber }}][start_time]"
                                    value="{{ old(
                                        "hours.$dayNumber.start_time",
                                        $hour?->start_time
                                            ? substr($hour->start_time, 0, 5)
                                            : '09:00'
                                    ) }}"
                                    class="rounded-lg border border-gray-300
                                           px-3 py-2"
                                >

                            </div>


                            <span class="mt-5 text-gray-400">
                                —
                            </span>


                            <div>

                                <label
                                    class="mb-1 block text-xs text-gray-500"
                                >
                                    Кінець
                                </label>

                                <input
                                    type="time"
                                    name="hours[{{ $dayNumber }}][end_time]"
                                    value="{{ old(
                                        "hours.$dayNumber.end_time",
                                        $hour?->end_time
                                            ? substr($hour->end_time, 0, 5)
                                            : '18:00'
                                    ) }}"
                                    class="rounded-lg border border-gray-300
                                           px-3 py-2"
                                >

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>


            <div class="mt-6 flex justify-end">

                <button
                    type="submit"
                    class="rounded-xl bg-[#355e3b]
                           px-6 py-3 font-semibold text-white
                           transition hover:opacity-90"
                >
                    Зберегти графік
                </button>

            </div>

        </form>

    </div>


    <script>

        document.addEventListener(
            'DOMContentLoaded',
            function () {

                document
                    .querySelectorAll('[data-business-hour]')
                    .forEach(function (row) {

                        const checkbox =
                            row.querySelector(
                                '[data-working-checkbox]'
                            );

                        const inputs =
                            row.querySelectorAll(
                                'input[type="time"]'
                            );


                        function updateState() {

                            inputs.forEach(function (input) {

                                input.disabled =
                                    !checkbox.checked;

                            });

                            row.classList.toggle(
                                'opacity-60',
                                !checkbox.checked
                            );
                        }


                        checkbox.addEventListener(
                            'change',
                            updateState
                        );


                        updateState();

                    });

            });

    </script>

@endsection
