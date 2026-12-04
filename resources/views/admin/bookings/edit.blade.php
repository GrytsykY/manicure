@extends('admin.layouts.app')

@section('title', 'Редагування запису #' . $booking->id)
@section('page_title', 'Редагування запису')

@section('content')

    <div class="mb-6">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <div class="flex items-center gap-2 text-sm">
                    <a
                        href="{{ route('admin.bookings.index') }}"
                        class="text-gray-500 hover:text-indigo-600"
                    >
                        Записи
                    </a>

                    <span class="text-gray-400">/</span>

                    <a
                        href="{{ route('admin.bookings.show', $booking) }}"
                        class="text-gray-500 hover:text-indigo-600"
                    >
                        #{{ $booking->id }}
                    </a>

                    <span class="text-gray-400">/</span>

                    <span class="text-gray-700">
                    Редагування
                </span>
                </div>

                <h2 class="mt-2 text-2xl font-bold text-gray-900">
                    Редагування запису #{{ $booking->id }}
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Змініть дані запису та натисніть «Зберегти».
                </p>
            </div>

            <a
                href="{{ route('admin.bookings.show', $booking) }}"
                class="inline-flex items-center justify-center rounded-xl
                   border border-gray-300 bg-white px-4 py-2.5
                   text-sm font-medium text-gray-700
                   hover:bg-gray-50"
            >
                ← Назад
            </a>

        </div>

    </div>


    <form
        method="POST"
        action="{{ route('admin.bookings.update', $booking) }}"
    >
        @csrf
        @method('PUT')


        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">


            {{-- Основна частина --}}
            <div class="space-y-6 lg:col-span-2">


                {{-- Дані клієнта --}}
                <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                    <div class="border-b border-gray-200 px-5 py-4">
                        <h3 class="font-semibold text-gray-900">
                            Дані клієнта
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2">


                        {{-- Ім'я --}}
                        <div class="sm:col-span-2">

                            <label
                                for="client_name"
                                class="mb-1.5 block text-sm font-medium text-gray-700"
                            >
                                Ім'я клієнта
                            </label>

                            <input
                                id="client_name"
                                type="text"
                                name="client_name"
                                value="{{ old('client_name', $booking->client_name) }}"
                                required
                                class="w-full rounded-xl border border-gray-300 px-4 py-2.5
                                   text-sm outline-none transition
                                   focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                            >

                            @error('client_name')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror

                        </div>


                        {{-- Телефон --}}
                        <div>

                            <label
                                for="client_phone"
                                class="mb-1.5 block text-sm font-medium text-gray-700"
                            >
                                Телефон
                            </label>

                            <input
                                id="client_phone"
                                type="text"
                                name="client_phone"
                                value="{{ old('client_phone', $booking->client_phone) }}"
                                required
                                class="w-full rounded-xl border border-gray-300 px-4 py-2.5
                                   text-sm outline-none transition
                                   focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                            >

                            @error('client_phone')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror

                        </div>


                        {{-- Email --}}
                        <div>

                            <label
                                for="client_email"
                                class="mb-1.5 block text-sm font-medium text-gray-700"
                            >
                                Email
                            </label>

                            <input
                                id="client_email"
                                type="email"
                                name="client_email"
                                value="{{ old('client_email', $booking->client_email) }}"
                                class="w-full rounded-xl border border-gray-300 px-4 py-2.5
                                   text-sm outline-none transition
                                   focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                            >

                            @error('client_email')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror

                        </div>

                    </div>

                </div>


                {{-- Послуга та майстер --}}
                <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                    <div class="border-b border-gray-200 px-5 py-4">
                        <h3 class="font-semibold text-gray-900">
                            Послуга та майстер
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2">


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
                                required
                                class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5
                                   text-sm outline-none transition
                                   focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                            >

                                @foreach($masters as $master)

                                    <option
                                        value="{{ $master->id }}"
                                        @selected(old('master_id', $booking->master_id) == $master->id)
                                    >
                                        {{ $master->name }}
                                    </option>

                                @endforeach

                            </select>

                            @error('master_id')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror

                        </div>


                        {{-- Послуга --}}
                        <div>

                            <label
                                for="service_id"
                                class="mb-1.5 block text-sm font-medium text-gray-700"
                            >
                                Послуга
                            </label>

                            <select
                                id="service_id"
                                name="service_id"
                                required
                                class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5
                                   text-sm outline-none transition
                                   focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                            >

                                @foreach($services as $service)

                                    <option
                                        value="{{ $service->id }}"
                                        @selected(old('service_id', $booking->service_id) == $service->id)
                                    >
                                        {{ $service->name }}
                                        @if($service->duration)
                                            — {{ $service->duration }} хв
                                        @endif
                                    </option>

                                @endforeach

                            </select>

                            @error('service_id')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror

                        </div>

                    </div>

                </div>


                {{-- Дата та час --}}
                <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                    <div class="border-b border-gray-200 px-5 py-4">
                        <h3 class="font-semibold text-gray-900">
                            Дата та час
                        </h3>

                        <p class="mt-1 text-xs text-gray-500">
                            Доступність часу залежить від графіка майстра.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2">


                        {{-- Дата --}}
                        <div>

                            <label
                                for="appointment_date"
                                class="mb-1.5 block text-sm font-medium text-gray-700"
                            >
                                Дата
                            </label>

                            <input
                                id="appointment_date"
                                type="date"
                                name="appointment_date"
                                value="{{ old('appointment_date', $booking->appointment_date->format('Y-m-d')) }}"
                                required
                                class="w-full rounded-xl border border-gray-300 px-4 py-2.5
                                   text-sm outline-none transition
                                   focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                            >

                            @error('appointment_date')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror

                        </div>


                        {{-- Час початку --}}
                        <div>

                            <label
                                for="appointment_start"
                                class="mb-1.5 block text-sm font-medium text-gray-700"
                            >
                                Час початку
                            </label>

                            <select
                                id="appointment_start"
                                name="appointment_start"
                                required
                                class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5
                                   text-sm outline-none transition
                                   focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                            >

                                @foreach($freeTimes as $time)

                                    <option
                                        value="{{ $time['start'] }}"
                                        data-end="{{ $time['end'] }}"
                                        @selected(
                                            old('appointment_start', substr($booking->appointment_start, 0, 5))
                                            === $time['start']
                                        )
                                    >
                                        {{ $time['start'] }} – {{ $time['end'] }}
                                    </option>

                                @endforeach

                            </select>

                            @error('appointment_start')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror

                        </div>


                        {{-- Час завершення --}}
                        <div>

                            <label
                                for="appointment_end"
                                class="mb-1.5 block text-sm font-medium text-gray-700"
                            >
                                Час завершення
                            </label>

                            <input
                                id="appointment_end"
                                type="time"
                                name="appointment_end"
                                value="{{ old('appointment_end', substr($booking->appointment_end, 0, 5)) }}"
                                readonly
                                class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-2.5
                                   text-sm text-gray-600"
                            >

                        </div>

                    </div>

                </div>


                {{-- Коментар --}}
                <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                    <div class="border-b border-gray-200 px-5 py-4">
                        <h3 class="font-semibold text-gray-900">
                            Коментар
                        </h3>
                    </div>

                    <div class="p-5">

                    <textarea
                        name="comment"
                        rows="4"
                        placeholder="Коментар до запису..."
                        class="w-full rounded-xl border border-gray-300 px-4 py-3
                               text-sm outline-none transition
                               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                    >{{ old('comment', $booking->comment) }}</textarea>

                        @error('comment')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                        @enderror

                    </div>

                </div>

            </div>


            {{-- Права колонка --}}
            <div class="space-y-6">


                {{-- Статус --}}
                <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                    <div class="border-b border-gray-200 px-5 py-4">
                        <h3 class="font-semibold text-gray-900">
                            Статус
                        </h3>
                    </div>

                    <div class="p-5">

                        <select
                            name="status"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5
                               text-sm outline-none transition
                               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        >

                            <option
                                value="confirmed"
                                @selected(old('status', $booking->status) === 'confirmed')
                            >
                                Підтверджено
                            </option>

                            <option
                                value="completed"
                                @selected(old('status', $booking->status) === 'completed')
                            >
                                Завершено
                            </option>

                            <option
                                value="cancelled"
                                @selected(old('status', $booking->status) === 'cancelled')
                            >
                                Скасовано
                            </option>

                            <option
                                value="no_show"
                                @selected(old('status', $booking->status) === 'no_show')
                            >
                                Не прийшов
                            </option>

                        </select>

                        @error('status')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                        @enderror

                    </div>

                </div>


                {{-- Збереження --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                    <button
                        type="submit"
                        class="flex w-full items-center justify-center rounded-xl
                           bg-indigo-600 px-5 py-3 text-sm font-semibold text-white
                           shadow-sm transition hover:bg-indigo-700"
                    >
                        Зберегти зміни
                    </button>

                    <a
                        href="{{ route('admin.bookings.show', $booking) }}"
                        class="mt-2 flex w-full items-center justify-center rounded-xl
                           border border-gray-300 bg-white px-5 py-3 text-sm
                           font-medium text-gray-700 transition hover:bg-gray-50"
                    >
                        Скасувати
                    </a>

                </div>

            </div>

        </div>

    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const masterSelect = document.getElementById('master_id');
            const serviceSelect = document.getElementById('service_id');
            const dateInput = document.getElementById('appointment_date');
            const startSelect = document.getElementById('appointment_start');
            const endInput = document.getElementById('appointment_end');

            const bookingId = @json($booking->id);

            async function loadFreeTimes() {

                const masterId = masterSelect.value;
                const serviceId = serviceSelect.value;
                const date = dateInput.value;

                if (!masterId || !serviceId || !date) {
                    startSelect.innerHTML = `
                <option value="">Спочатку виберіть майстра, послугу та дату</option>
            `;

                    endInput.value = '';

                    return;
                }

                startSelect.disabled = true;

                startSelect.innerHTML = `
            <option value="">Завантаження...</option>
        `;

                endInput.value = '';

                try {

                    const params = new URLSearchParams({
                        master_id: masterId,
                        service_id: serviceId,
                        date: date,
                        booking_id: bookingId
                    });

                    const response = await fetch(
                        `{{ route('admin.bookings.free-times') }}?${params.toString()}`,
                        {
                            headers: {
                                'Accept': 'application/json'
                            }
                        }
                    );

                    if (!response.ok) {
                        throw new Error('Помилка завантаження часу');
                    }

                    const data = await response.json();

                    startSelect.innerHTML = '';

                    if (!data.times || data.times.length === 0) {

                        startSelect.innerHTML = `
                    <option value="">
                        Немає вільного часу
                    </option>
                `;

                        endInput.value = '';

                        return;
                    }

                    data.times.forEach(time => {

                        const option = document.createElement('option');

                        option.value = time.start;

                        option.dataset.end = time.end;

                        option.textContent =
                            `${time.start} – ${time.end}`;

                        startSelect.appendChild(option);

                    });

                    updateEndTime();

                } catch (error) {

                    console.error(error);

                    startSelect.innerHTML = `
                <option value="">
                    Не вдалося завантажити час
                </option>
            `;

                    endInput.value = '';

                } finally {

                    startSelect.disabled = false;

                }
            }


            function updateEndTime() {

                const selectedOption =
                    startSelect.options[startSelect.selectedIndex];

                if (!selectedOption || !selectedOption.dataset.end) {
                    endInput.value = '';
                    return;
                }

                endInput.value =
                    selectedOption.dataset.end;
            }


            masterSelect.addEventListener(
                'change',
                loadFreeTimes
            );

            serviceSelect.addEventListener(
                'change',
                loadFreeTimes
            );

            dateInput.addEventListener(
                'change',
                loadFreeTimes
            );

            startSelect.addEventListener(
                'change',
                updateEndTime
            );

        });
    </script>

@endsection

