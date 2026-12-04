@extends('admin.layouts.app')

@section('title', 'Новий запис')
@section('page_title', 'Новий запис')

@section('content')

    <div class="space-y-6">

        {{-- Заголовок --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    Новий запис
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Створення нового запису клієнта.
                </p>
            </div>

            <a
                href="{{ route('admin.bookings.index') }}"
                class="inline-flex items-center justify-center rounded-xl
                   border border-gray-300 bg-white px-4 py-2.5
                   text-sm font-medium text-gray-700
                   transition hover:bg-gray-50"
            >
                ← До списку записів
            </a>

        </div>


        <form
            method="POST"
            action="{{ route('admin.bookings.store') }}"
        >
            @csrf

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


                        <div class="grid grid-cols-1 gap-5 p-5">


                            {{-- Ім'я --}}
                            <div>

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
                                    value="{{ old('client_name') }}"
                                    required
                                    autofocus
                                    class="w-full rounded-xl border border-gray-300
                                       px-4 py-2.5 text-sm outline-none
                                       transition focus:border-indigo-500
                                       focus:ring-2 focus:ring-indigo-100"
                                    placeholder="Введіть ім'я клієнта"
                                >

                                @error('client_name')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                                @enderror

                            </div>


                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">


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
                                        value="{{ old('client_phone') }}"
                                        required
                                        class="w-full rounded-xl border border-gray-300
                                           px-4 py-2.5 text-sm outline-none
                                           transition focus:border-indigo-500
                                           focus:ring-2 focus:ring-indigo-100"
                                        placeholder="+380..."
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
                                        value="{{ old('client_email') }}"
                                        class="w-full rounded-xl border border-gray-300
                                           px-4 py-2.5 text-sm outline-none
                                           transition focus:border-indigo-500
                                           focus:ring-2 focus:ring-indigo-100"
                                        placeholder="email@example.com"
                                    >

                                    @error('client_email')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Послуга та майстер --}}
                    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-200">

                        <div class="border-b border-gray-200 px-6 py-5">
                            <h2 class="text-xl font-semibold text-gray-900">
                                Послуга та майстер
                            </h2>
                        </div>

                        <div class="grid grid-cols-1 gap-6 px-6 py-6 md:grid-cols-2">

                            {{-- Послуга --}}
                            <div>
                                <label
                                    for="service_id"
                                    class="mb-2 block text-sm font-semibold text-gray-800"
                                >
                                    Послуга
                                </label>

                                <select
                                    id="service_id"
                                    name="service_id"
                                    class="block h-14 w-full rounded-xl border border-gray-300 bg-white
                       px-4 text-base text-gray-900 shadow-sm
                       outline-none transition
                       focus:border-emerald-500
                       focus:ring-2 focus:ring-emerald-500/20"
                                >
                                    <option value="">
                                        Оберіть послугу
                                    </option>

                                    @foreach($services as $service)
                                        <option
                                            value="{{ $service->id }}"
                                            @selected(old('service_id') == $service->id)
                                        >
                                            {{ $service->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('service_id')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                                @enderror
                            </div>


                            {{-- Майстер --}}
                            <div>
                                <label
                                    for="master_id"
                                    class="mb-2 block text-sm font-semibold text-gray-800"
                                >
                                    Майстер
                                </label>

                                <select
                                    id="master_id"
                                    name="master_id"
                                    disabled
                                    class="block h-14 w-full rounded-xl border border-gray-300 bg-white
                       px-4 text-base text-gray-900 shadow-sm
                       outline-none transition
                       focus:border-emerald-500
                       focus:ring-2 focus:ring-emerald-500/20
                       disabled:cursor-not-allowed
                       disabled:bg-gray-50
                       disabled:text-gray-500"
                                >
                                    <option value="">
                                        Спочатку оберіть послугу
                                    </option>
                                </select>

                                @error('master_id')
                                <p class="mt-2 text-sm text-red-600">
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
                                Спочатку виберіть послугу, майстра та дату.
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
                                    value="{{ old('appointment_date') }}"
                                    required
                                    class="w-full rounded-xl border border-gray-300
                                       px-4 py-2.5 text-sm outline-none
                                       transition focus:border-indigo-500
                                       focus:ring-2 focus:ring-indigo-100"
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
                                    disabled
                                    class="w-full rounded-xl border border-gray-300
                                       bg-gray-50 px-4 py-2.5 text-sm
                                       outline-none transition
                                       focus:border-indigo-500
                                       focus:ring-2 focus:ring-indigo-100"
                                >

                                    <option value="">
                                        Оберіть майстра, послугу та дату
                                    </option>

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
                                    value="{{ old('appointment_end') }}"
                                    readonly
                                    class="w-full rounded-xl border border-gray-300
                                       bg-gray-50 px-4 py-2.5 text-sm text-gray-600"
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
                            class="w-full rounded-xl border border-gray-300
                                   px-4 py-3 text-sm outline-none transition
                                   focus:border-indigo-500
                                   focus:ring-2 focus:ring-indigo-100"
                        >{{ old('comment') }}</textarea>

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

                            <div class="rounded-xl bg-green-50 p-4">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center
                                            rounded-full bg-green-100 text-green-600">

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
                                                d="M5 13l4 4L19 7"
                                            />
                                        </svg>

                                    </div>

                                    <div>

                                        <p class="text-sm font-semibold text-green-800">
                                            Підтверджено
                                        </p>

                                        <p class="mt-0.5 text-xs text-green-700">
                                            Новий запис одразу підтверджується.
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Збереження --}}
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                        <button
                            type="submit"
                            class="flex w-full items-center justify-center rounded-xl
                               bg-indigo-600 px-5 py-3 text-sm font-semibold
                               text-white shadow-sm transition
                               hover:bg-indigo-700"
                        >
                            Створити запис
                        </button>


                        <a
                            href="{{ route('admin.bookings.index') }}"
                            class="mt-2 flex w-full items-center justify-center
                               rounded-xl border border-gray-300 bg-white
                               px-5 py-3 text-sm font-medium text-gray-700
                               transition hover:bg-gray-50"
                        >
                            Скасувати
                        </a>

                    </div>

                </div>

            </div>

        </form>

    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const masterSelect = document.getElementById('master_id');
            const serviceSelect = document.getElementById('service_id');
            const dateInput = document.getElementById('appointment_date');
            const startSelect = document.getElementById('appointment_start');
            const endInput = document.getElementById('appointment_end');

            let oldMasterId = @json(old('master_id'));

            async function loadMasters() {
                const serviceId = serviceSelect.value;

                console.log('SERVICE ID:', serviceId);

                if (!serviceId) {
                    masterSelect.disabled = true;
                    masterSelect.innerHTML = `
            <option value="">Спочатку оберіть послугу</option>
        `;
                    return;
                }

                masterSelect.disabled = true;
                masterSelect.innerHTML = `
        <option value="">Завантаження...</option>
    `;

                try {
                    const url = `{{ route('booking.masters', ['service' => '__SERVICE__']) }}`
                        .replace('__SERVICE__', serviceId);

                    console.log('REQUEST URL:', url);

                    const response = await fetch(url, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    console.log('STATUS:', response.status);

                    const text = await response.text();

                    console.log('RESPONSE:', text);

                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${text}`);
                    }

                    const data = JSON.parse(text);

                    masterSelect.innerHTML = `
            <option value="">Оберіть майстра</option>
        `;

                    if (!data.masters || data.masters.length === 0) {
                        masterSelect.innerHTML = `
                <option value="">
                    Для цієї послуги немає майстрів
                </option>
            `;
                        return;
                    }

                    data.masters.forEach(master => {
                        const option = document.createElement('option');

                        option.value = master.id;
                        option.textContent = master.name;

                        masterSelect.appendChild(option);
                    });

                    masterSelect.disabled = false;

                    console.log('MASTERS:', data.masters);

                } catch (error) {
                    console.error('LOAD MASTERS ERROR:', error);

                    masterSelect.innerHTML = `
            <option value="">
                Помилка завантаження майстрів
            </option>
        `;
                }
            }

            async function loadFreeTimes() {

                const masterId = masterSelect.value;
                const serviceId = serviceSelect.value;
                const date = dateInput.value;


                if (!masterId || !serviceId || !date) {

                    startSelect.disabled = true;

                    startSelect.innerHTML = `
                <option value="">
                    Оберіть майстра, послугу та дату
                </option>
            `;

                    endInput.value = '';

                    return;
                }


                startSelect.disabled = true;

                startSelect.innerHTML = `
            <option value="">
                Завантаження...
            </option>
        `;

                endInput.value = '';


                try {

                    const params = new URLSearchParams({
                        master_id: masterId,
                        service_id: serviceId,
                        date: date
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


                    startSelect.disabled = false;

                    updateEndTime();

                } catch (error) {

                    console.error(error);

                    startSelect.innerHTML = `
                <option value="">
                    Не вдалося завантажити час
                </option>
            `;

                    endInput.value = '';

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
                loadMasters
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
