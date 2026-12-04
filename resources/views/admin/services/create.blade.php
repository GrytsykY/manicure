@extends('admin.layouts.app')

@section('title', 'Додати послугу')
@section('page_title', 'Додати послугу')

@section('content')

    <div class="mx-auto max-w-3xl">

        {{-- Header --}}
        <div class="mb-6">

            <a
                href="{{ route('admin.services.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-gray-700"
            >
                ← Назад до послуг
            </a>

            <h2 class="mt-4 text-2xl font-bold tracking-tight text-gray-900">
                Додати послугу
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Створіть нову послугу для клієнтів Ейфорія.
            </p>

        </div>


        {{-- Form --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <form
                method="POST"
                action="{{ route('admin.services.store') }}"
                class="space-y-6"
            >

                @csrf


                {{-- Name --}}
                <div>

                    <label
                        for="name"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Назва послуги <span class="text-red-500">*</span>
                    </label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm
                           outline-none transition
                           focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        placeholder="Наприклад: Манікюр з покриттям"
                    >

                    @error('name')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                    @enderror

                </div>


                {{-- Description --}}
                <div>

                    <label
                        for="description"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Опис
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        class="w-full resize-y rounded-xl border border-gray-300 px-4 py-3 text-sm
                           outline-none transition
                           focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        placeholder="Короткий опис послуги..."
                    >{{ old('description') }}</textarea>

                    @error('description')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                    @enderror

                </div>


                {{-- Duration / Price --}}
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    {{-- Duration --}}
                    <div>

                        <label
                            for="duration"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Тривалість <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="duration"
                            name="duration"
                            required
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm
                               outline-none transition
                               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        >

                            <option value="">Оберіть тривалість</option>

                            <option value="60" @selected(old('duration') == 60)>
                                60 хвилин
                            </option>

                            <option value="90" @selected(old('duration') == 90)>
                                90 хвилин
                            </option>

                        </select>

                        @error('duration')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                        @enderror

                    </div>


                    {{-- Price --}}
                    <div>

                        <label
                            for="price"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Ціна <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">

                            <input
                                id="price"
                                type="number"
                                name="price"
                                value="{{ old('price') }}"
                                required
                                min="0"
                                step="0.01"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 pr-12 text-sm
                                   outline-none transition
                                   focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                                placeholder="500"
                            >

                            <span class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-sm text-gray-400">
                            ₴
                        </span>

                        </div>

                        @error('price')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                        @enderror

                    </div>

                </div>

                {{-- Icon --}}
                <div>

                    <label class="mb-3 block text-sm font-medium text-gray-700">
                        Іконка
                    </label>

                    <input
                        type="hidden"
                        id="icon"
                        name="icon"
                        value="{{ old('icon', '💅') }}"
                    >

                    <div class="grid grid-cols-3 gap-3 sm:grid-cols-6">

                        @php
                            $icons = [
                                '💅' => 'Манікюр',
                                '🦶' => 'Педикюр',
                                '✨' => 'Догляд',
                                '🌸' => 'Дизайн',
                                '💎' => 'Покриття',
                                '🌿' => 'SPA',
                            ];
                        @endphp

                        @foreach($icons as $icon => $label)

                            <button
                                type="button"
                                onclick="selectServiceIcon('{{ $icon }}', this)"
                                class="service-icon flex flex-col items-center justify-center gap-1.5
                       rounded-xl border px-3 py-3 transition
                       {{ old('icon', '💅') === $icon
                            ? 'border-indigo-500 bg-indigo-50 ring-2 ring-indigo-100'
                            : 'border-gray-200 bg-white hover:border-indigo-300 hover:bg-indigo-50' }}"
                            >

                <span class="text-2xl">
                    {{ $icon }}
                </span>

                                <span class="text-xs font-medium text-gray-600">
                    {{ $label }}
                </span>

                            </button>

                        @endforeach

                    </div>

                    <p class="mt-2 text-xs text-gray-500">
                        Оберіть іконку, яка найкраще відповідає послузі.
                    </p>

                    @error('icon')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                    @enderror

                </div>


                <script>
                    function selectServiceIcon(icon, button) {

                        document.getElementById('icon').value = icon;

                        document.querySelectorAll('.service-icon').forEach(function (item) {

                            item.classList.remove(
                                'border-indigo-500',
                                'bg-indigo-50',
                                'ring-2',
                                'ring-indigo-100'
                            );

                            item.classList.add(
                                'border-gray-200',
                                'bg-white'
                            );

                        });

                        button.classList.remove(
                            'border-gray-200',
                            'bg-white'
                        );

                        button.classList.add(
                            'border-indigo-500',
                            'bg-indigo-50',
                            'ring-2',
                            'ring-indigo-100'
                        );
                    }
                </script>

                {{-- Active --}}
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">

                    <label class="flex cursor-pointer items-center gap-3">

                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', true))
                            class="h-4 w-4 rounded border-gray-300 text-indigo-600
                               focus:ring-indigo-500"
                        >

                        <span>

                        <span class="block text-sm font-medium text-gray-800">
                            Активна послуга
                        </span>

                        <span class="block text-xs text-gray-500">
                            Клієнти зможуть обирати цю послугу під час запису.
                        </span>

                    </span>

                    </label>

                </div>


                {{-- Validation errors --}}
                @if($errors->any())

                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3">

                        <ul class="list-inside list-disc text-sm text-red-700">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                {{-- Actions --}}
                <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-6 sm:flex-row sm:justify-end">

                    <a
                        href="{{ route('admin.services.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border
                           border-gray-300 px-5 py-2.5 text-sm font-semibold
                           text-gray-700 transition hover:bg-gray-50"
                    >
                        Скасувати
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-xl
                           bg-indigo-600 px-5 py-2.5 text-sm font-semibold
                           text-white shadow-sm transition hover:bg-indigo-700"
                    >
                        Зберегти послугу
                    </button>

                </div>

            </form>

        </div>

    </div>

@endsection

