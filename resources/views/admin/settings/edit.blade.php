@extends('admin.layouts.app')

@section('title', 'Налаштування')
@section('page_title', 'Налаштування')

@section('content')

    <div class="space-y-6">

        {{-- Заголовок --}}
        <div>
            <h2 class="text-2xl font-bold text-gray-900">
                Налаштування
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Основні налаштування салону та SMS-нагадувань.
            </p>
        </div>


        {{-- Повідомлення --}}
        @if(session('success'))

            <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4">

                <div class="flex items-center gap-3">

                    <div class="flex h-8 w-8 shrink-0 items-center justify-center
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

                    <p class="text-sm font-medium text-green-800">
                        {{ session('success') }}
                    </p>

                </div>

            </div>

        @endif


        {{-- Помилки --}}
        @if($errors->any())

            <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4">

                <p class="font-semibold text-red-800">
                    Перевірте введені дані:
                </p>

                <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        <form
            method="POST"
            action="{{ route('admin.settings.update') }}"
            class="space-y-6"
        >

            @csrf
            @method('PUT')


            {{-- Інформація про салон --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-200 px-5 py-4">

                    <h3 class="font-semibold text-gray-900">
                        Інформація про салон
                    </h3>

                    <p class="mt-1 text-xs text-gray-500">
                        Ці дані можна використовувати на сайті.
                    </p>

                </div>


                <div class="grid grid-cols-1 gap-5 p-5">


                    {{-- Назва --}}
                    <div>

                        <label
                            for="salon_name"
                            class="mb-1.5 block text-sm font-medium text-gray-700"
                        >
                            Назва салону
                        </label>

                        <input
                            id="salon_name"
                            type="text"
                            name="salon_name"
                            value="{{ old('salon_name', $settings->salon_name) }}"
                            required
                            class="w-full rounded-xl border border-gray-300
                                   px-4 py-2.5 text-sm outline-none transition
                                   focus:border-indigo-500
                                   focus:ring-2 focus:ring-indigo-100"
                            placeholder="Manicure Studio"
                        >

                    </div>


                    {{-- Телефон + Email --}}
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div>

                            <label
                                for="phone"
                                class="mb-1.5 block text-sm font-medium text-gray-700"
                            >
                                Телефон
                            </label>

                            <input
                                id="phone"
                                type="text"
                                name="phone"
                                value="{{ old('phone', $settings->phone) }}"
                                class="w-full rounded-xl border border-gray-300
                                       px-4 py-2.5 text-sm outline-none transition
                                       focus:border-indigo-500
                                       focus:ring-2 focus:ring-indigo-100"
                                placeholder="+380..."
                            >

                        </div>


                        <div>

                            <label
                                for="email"
                                class="mb-1.5 block text-sm font-medium text-gray-700"
                            >
                                Email
                            </label>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email', $settings->email) }}"
                                class="w-full rounded-xl border border-gray-300
                                       px-4 py-2.5 text-sm outline-none transition
                                       focus:border-indigo-500
                                       focus:ring-2 focus:ring-indigo-100"
                                placeholder="email@example.com"
                            >

                        </div>

                    </div>


                    {{-- Адреса --}}
                    <div>

                        <label
                            for="address"
                            class="mb-1.5 block text-sm font-medium text-gray-700"
                        >
                            Адреса
                        </label>

                        <input
                            id="address"
                            type="text"
                            name="address"
                            value="{{ old('address', $settings->address) }}"
                            class="w-full rounded-xl border border-gray-300
                                   px-4 py-2.5 text-sm outline-none transition
                                   focus:border-indigo-500
                                   focus:ring-2 focus:ring-indigo-100"
                            placeholder="м. Львів, вул. ..."
                        >

                    </div>


                    {{-- Footer --}}
                    <div>

                        <label
                            for="footer_text"
                            class="mb-1.5 block text-sm font-medium text-gray-700"
                        >
                            Текст у футері
                        </label>

                        <textarea
                            id="footer_text"
                            name="footer_text"
                            rows="3"
                            class="w-full rounded-xl border border-gray-300
                                   px-4 py-3 text-sm outline-none transition
                                   focus:border-indigo-500
                                   focus:ring-2 focus:ring-indigo-100"
                            placeholder="Короткий текст про салон..."
                        >{{ old('footer_text', $settings->footer_text) }}</textarea>

                    </div>

                </div>

            </div>


            {{-- Обмеження онлайн-запису --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-200 px-5 py-4">
                    <h3 class="font-semibold text-gray-900">
                        Обмеження онлайн-запису
                    </h3>

                    <p class="mt-1 text-xs text-gray-500">
                        Визначає, на скільки днів наперед клієнти можуть записуватися через сайт.
                    </p>
                </div>

                <div class="max-w-sm p-5">
                    <label
                        for="booking_advance_days"
                        class="mb-1.5 block text-sm font-medium text-gray-700"
                    >
                        Запис наперед (днів)
                    </label>

                    <input
                        id="booking_advance_days"
                        type="number"
                        name="booking_advance_days"
                        value="{{ old('booking_advance_days', $settings->booking_advance_days ?? 7) }}"
                        min="1"
                        max="365"
                        step="1"
                        required
                        class="w-full rounded-xl border border-gray-300
                   px-4 py-2.5 text-sm outline-none transition
                   focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                    >

                    <p class="mt-1.5 text-xs text-gray-500">
                        Наприклад, 7 — клієнти зможуть обирати дати до семи днів наперед.
                    </p>

                    @error('booking_advance_days')
                    <p class="mt-1.5 text-xs text-red-600">
                        {{ $message }}
                    </p>
                    @enderror
                    {{-- Обмеження тривалості послуг --}}
                    <div class="flex items-center justify-between gap-4 border-t border-gray-200 pt-5">

                        <div>
                            <label
                                for="only_90_minute_services"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Дозволити тільки послуги на 90 хвилин
                            </label>

                            <p class="mt-1 text-xs text-gray-500">
                                Якщо увімкнено, у формах запису будуть доступні
                                лише послуги тривалістю 90 хвилин.
                            </p>
                        </div>

                        <label class="relative inline-flex shrink-0 cursor-pointer items-center">

                            <input
                                type="checkbox"
                                id="only_90_minute_services"
                                name="only_90_minute_services"
                                value="1"
                                class="peer sr-only"
                                {{ old(
                                    'only_90_minute_services',
                                    $settings->only_90_minute_services ?? false
                                ) ? 'checked' : '' }}
                            >

                            <div
                                class="h-6 w-11 rounded-full bg-gray-300
                   transition peer-checked:bg-indigo-600
                   peer-focus:outline-none
                   peer-focus:ring-2
                   peer-focus:ring-indigo-200
                   after:absolute after:left-[2px]
                   after:top-[2px] after:h-5 after:w-5
                   after:rounded-full after:border
                   after:border-gray-300 after:bg-white
                   after:transition-all
                   peer-checked:after:translate-x-full
                   peer-checked:after:border-white"
                            ></div>

                        </label>

                    </div>
                </div>

            </div>


            {{-- Записи поза робочим часом --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-200 px-5 py-4">

                    <h3 class="font-semibold text-gray-900">
                        Записи поза робочим часом
                    </h3>

                    <p class="mt-1 text-xs text-gray-500">
                        Дозволяє клієнтам записуватися до початку або після
                        завершення робочого графіка майстра за додаткову плату.
                    </p>

                </div>


                <div class="space-y-6 p-5">

                    {{-- Дозволити записи --}}
                    <div class="flex items-center justify-between gap-4">

                        <div>

                            <label
                                for="allow_overtime_booking"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Дозволяти записи поза робочим часом
                            </label>

                            <p class="mt-1 text-xs text-gray-500">
                                Якщо увімкнено, клієнт зможе вибрати час
                                до початку або після завершення роботи майстра.
                            </p>

                        </div>


                        <label class="relative inline-flex cursor-pointer items-center">

                            <input
                                type="checkbox"
                                id="allow_overtime_booking"
                                name="allow_overtime_booking"
                                value="1"
                                class="peer sr-only"
                                {{ old(
                                    'allow_overtime_booking',
                                    $settings->allow_overtime_booking
                                ) ? 'checked' : '' }}
                            >

                            <div
                                class="h-6 w-11 rounded-full bg-gray-300
                           transition peer-checked:bg-indigo-600
                           peer-focus:outline-none
                           peer-focus:ring-2
                           peer-focus:ring-indigo-200
                           after:absolute after:left-[2px]
                           after:top-[2px] after:h-5 after:w-5
                           after:rounded-full after:border
                           after:border-gray-300 after:bg-white
                           after:transition-all
                           peer-checked:after:translate-x-full
                           peer-checked:after:border-white"
                            ></div>

                        </label>

                    </div>


                    {{-- Часові межі --}}
                    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

                        {{-- До початку роботи --}}
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">

                            <div class="mb-4">

                                <h4 class="text-sm font-semibold text-gray-900">
                                    До початку роботи
                                </h4>

                                <p class="mt-1 text-xs text-gray-500">
                                    Записи перед початком робочого графіка майстра.
                                </p>

                            </div>


                            <label
                                for="overtime_start_time"
                                class="mb-1.5 block text-sm font-medium text-gray-700"
                            >
                                Дозволяти запис з
                            </label>

                            <input
                                id="overtime_start_time"
                                type="time"
                                name="overtime_start_time"
                                value="{{ old(
                        'overtime_start_time',
                        $settings->overtime_start_time ?? '07:00'
                    ) }}"
                                required
                                class="w-full rounded-xl border border-gray-300
                           bg-white px-4 py-2.5 text-sm
                           outline-none transition
                           focus:border-indigo-500
                           focus:ring-2 focus:ring-indigo-100"
                            >

                            <p class="mt-1.5 text-xs text-gray-500">
                                Найраніший час, з якого можна записатися
                                до початку роботи майстра.
                            </p>

                            @error('overtime_start_time')
                            <p class="mt-1.5 text-xs text-red-600">
                                {{ $message }}
                            </p>
                            @enderror

                        </div>


                        {{-- Після завершення роботи --}}
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">

                            <div class="mb-4">

                                <h4 class="text-sm font-semibold text-gray-900">
                                    Після завершення роботи
                                </h4>

                                <p class="mt-1 text-xs text-gray-500">
                                    Записи після завершення робочого графіка майстра.
                                </p>

                            </div>


                            <label
                                for="overtime_end_time"
                                class="mb-1.5 block text-sm font-medium text-gray-700"
                            >
                                Дозволяти запис до
                            </label>

                            <input
                                id="overtime_end_time"
                                type="time"
                                name="overtime_end_time"
                                value="{{ old(
                        'overtime_end_time',
                        $settings->overtime_end_time ?? '21:00'
                    ) }}"
                                required
                                class="w-full rounded-xl border border-gray-300
                           bg-white px-4 py-2.5 text-sm
                           outline-none transition
                           focus:border-indigo-500
                           focus:ring-2 focus:ring-indigo-100"
                            >

                            <p class="mt-1.5 text-xs text-gray-500">
                                Найпізніший час, до якого можна записатися
                                після завершення роботи майстра.
                            </p>

                            @error('overtime_end_time')
                            <p class="mt-1.5 text-xs text-red-600">
                                {{ $message }}
                            </p>
                            @enderror

                        </div>

                    </div>


                    {{-- Доплата --}}
                    <div class="max-w-sm">

                        <label
                            for="overtime_fee"
                            class="mb-1.5 block text-sm font-medium text-gray-700"
                        >
                            Доплата за запис поза робочим часом
                        </label>

                        <div class="relative">

                            <input
                                id="overtime_fee"
                                type="number"
                                name="overtime_fee"
                                value="{{ old(
                        'overtime_fee',
                        $settings->overtime_fee ?? 100
                    ) }}"
                                min="0"
                                max="999999.99"
                                step="0.01"
                                required
                                class="w-full rounded-xl border border-gray-300
                           px-4 py-2.5 pr-14 text-sm
                           outline-none transition
                           focus:border-indigo-500
                           focus:ring-2 focus:ring-indigo-100"
                                placeholder="100"
                            >

                            <span
                                class="pointer-events-none absolute inset-y-0 right-4
                           flex items-center text-sm text-gray-500"
                            >
                    грн
                </span>

                        </div>

                        <p class="mt-1.5 text-xs text-gray-500">
                            Доплата автоматично додається до вартості послуги
                            для запису до або після робочого графіка майстра.
                        </p>

                        @error('overtime_fee')
                        <p class="mt-1.5 text-xs text-red-600">
                            {{ $message }}
                        </p>
                        @enderror

                    </div>

                </div>

            </div>

            {{-- SMS --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-200 px-5 py-4">

                    <h3 class="font-semibold text-gray-900">
                        SMS та нагадування
                    </h3>

                    <p class="mt-1 text-xs text-gray-500">
                        Налаштування SMS-повідомлень для клієнтів.
                    </p>

                </div>


                <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2">


                    {{-- SMS Sender --}}
                    <div>

                        <label
                            for="sms_sender"
                            class="mb-1.5 block text-sm font-medium text-gray-700"
                        >
                            Ім'я відправника SMS
                        </label>

                        <input
                            id="sms_sender"
                            type="text"
                            name="sms_sender"
                            value="{{ old('sms_sender', $settings->sms_sender) }}"
                            class="w-full rounded-xl border border-gray-300
                                   px-4 py-2.5 text-sm outline-none transition
                                   focus:border-indigo-500
                                   focus:ring-2 focus:ring-indigo-100"
                            placeholder="Manicure"
                        >

                        <p class="mt-1.5 text-xs text-gray-500">
                            Наприклад: Manicure Studio
                        </p>

                    </div>


                    {{-- Час нагадування --}}
                    <div>

                        <label
                            for="reminder_time"
                            class="mb-1.5 block text-sm font-medium text-gray-700"
                        >
                            Час відправки нагадування
                        </label>

                        <input
                            id="reminder_time"
                            type="time"
                            name="reminder_time"
                            value="{{ old('reminder_time', $settings->reminder_time) }}"
                            required
                            class="w-full rounded-xl border border-gray-300
                                   px-4 py-2.5 text-sm outline-none transition
                                   focus:border-indigo-500
                                   focus:ring-2 focus:ring-indigo-100"
                        >

                        <p class="mt-1.5 text-xs text-gray-500">
                            SMS буде відправлятися за день до прийому.
                        </p>

                    </div>

                </div>

            </div>


            {{-- Кнопки --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center justify-center rounded-xl
                           border border-gray-300 bg-white px-6 py-3
                           text-sm font-medium text-gray-700
                           transition hover:bg-gray-50"
                >
                    Скасувати
                </a>
                {{-- Google Maps --}}
                <div class="mt-6">

                    <label
                        for="google_maps_embed"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Google Maps
                    </label>

                    <textarea
                        id="google_maps_embed"
                        name="google_maps_embed"
                        rows="6"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2"
                        placeholder='<iframe src="https://www.google.com/maps/embed?pb=..." ...></iframe>'
                    >{{ old('google_maps_embed', $settings?->google_maps_embed) }}</textarea>

                    <p class="mt-2 text-xs text-gray-500">
                        Google Maps → Поділитися → Вбудувати карту → Копіювати HTML.
                        Можна вставити весь iframe-код.
                    </p>

                    @error('google_maps_embed')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                    @enderror

                </div>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-xl
                           bg-indigo-600 px-6 py-3
                           text-sm font-semibold text-white
                           shadow-sm transition hover:bg-indigo-700"
                >
                    Зберегти налаштування
                </button>

            </div>

        </form>

    </div>

@endsection

