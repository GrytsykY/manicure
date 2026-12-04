@extends('admin.layouts.app')

@section('title', 'Редагування майстра')
@section('page_title', 'Редагування майстра')

@section('content')

    <div class="mx-auto max-w-3xl">

        {{-- Header --}}
        <div class="mb-6">

            <a
                href="{{ route('admin.masters.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-gray-700"
            >
                ← Назад до майстрів
            </a>

            <h2 class="mt-4 text-2xl font-bold tracking-tight text-gray-900">
                Редагування майстра
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Змініть інформацію про майстра Ейфорія.
            </p>

        </div>

        {{-- Form --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <form
                method="POST"
                action="{{ route('admin.masters.update', $master) }}"
                enctype="multipart/form-data"
                class="space-y-6"
            >

                @csrf
                @method('PUT')


                {{-- Name --}}
                <div>

                    <label
                        for="name"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Ім'я майстра <span class="text-red-500">*</span>
                    </label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $master->name) }}"
                        required
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm
                           outline-none transition
                           focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        placeholder="Наприклад: Анна"
                    >

                    @error('name')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                    @enderror

                </div>


                {{-- Phone / Email --}}
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>

                        <label
                            for="phone"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Телефон
                        </label>

                        <input
                            id="phone"
                            type="text"
                            name="phone"
                            value="{{ old('phone', $master->phone) }}"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm
                               outline-none transition
                               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                            placeholder="+380..."
                        >

                        @error('phone')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                        @enderror

                    </div>


                    <div>

                        <label
                            for="email"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Email
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email', $master->email) }}"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm
                               outline-none transition
                               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                            placeholder="master@example.com"
                        >

                        @error('email')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                        @enderror

                    </div>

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
                        rows="5"
                        class="w-full resize-y rounded-xl border border-gray-300 px-4 py-3 text-sm
                           outline-none transition
                           focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        placeholder="Короткий опис майстра..."
                    >{{ old('description', $master->description) }}</textarea>

                    @error('description')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                    @enderror

                </div>


                {{-- Current photo --}}
                @if($master->photo)

                    <div>

                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Поточне фото
                        </label>

                        <div class="flex items-center gap-4">

                            <img
                                src="{{ asset('storage/' . $master->photo) }}"
                                alt="{{ $master->name }}"
                                class="block h-24 w-24 shrink-0 rounded-2xl object-cover ring-1 ring-gray-200"
                                style="width: 96px; height: 96px; object-fit: cover;"
                            >

                            <div>
                                <p class="text-sm font-medium text-gray-800">
                                    {{ $master->name }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    Якщо завантажити нове фото, старе буде замінено.
                                </p>
                            </div>

                        </div>

                    </div>

                @endif


                {{-- New photo --}}
                <div>

                    <label
                        for="photo"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        {{ $master->photo ? 'Нове фото' : 'Фото' }}
                    </label>

                    <input
                        id="photo"
                        type="file"
                        name="photo"
                        accept="image/*"
                        class="block w-full rounded-xl border border-gray-300
                           bg-white text-sm text-gray-600
                           file:mr-4 file:rounded-lg file:border-0
                           file:bg-indigo-50 file:px-4 file:py-2
                           file:text-sm file:font-medium file:text-indigo-700
                           hover:file:bg-indigo-100"
                    >

                    <p class="mt-1 text-xs text-gray-500">
                        Максимальний розмір — 5 MB.
                    </p>

                    @error('photo')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                    @enderror

                </div>


                {{-- Settings --}}
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    {{-- Active --}}
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">

                        <label class="flex cursor-pointer items-center gap-3">

                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                @checked(old('is_active', $master->is_active))
                                class="h-4 w-4 rounded border-gray-300 text-indigo-600
                                   focus:ring-indigo-500"
                            >

                            <span>
                            <span class="block text-sm font-medium text-gray-800">
                                Активний майстер
                            </span>

                            <span class="block text-xs text-gray-500">
                                Майстер доступний для запису клієнтів.
                            </span>
                        </span>

                        </label>

                    </div>


                    {{-- Sort order --}}
                    <div>

                        <label
                            for="sort_order"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Порядок сортування
                        </label>

                        <input
                            id="sort_order"
                            type="number"
                            name="sort_order"
                            value="{{ old('sort_order', $master->sort_order ?? 0) }}"
                            min="0"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm
                               outline-none transition
                               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        >

                        @error('sort_order')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                        @enderror

                    </div>

                </div>


                {{-- Errors --}}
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
                        href="{{ route('admin.masters.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border
                           border-gray-300 px-5 py-2.5 text-sm font-semibold
                           text-gray-700 transition hover:bg-gray-50"
                    >
                        Скасувати
                    </a>

                    {{-- =========================================
                         ПОСЛУГИ МАЙСТРА
                    ========================================= --}}

                    <div class="mt-6">

                        <label class="mb-3 block text-sm font-semibold text-gray-700">
                            Послуги майстра
                        </label>

                        @if($services->isEmpty())

                            <div class="rounded-lg border border-yellow-200 bg-yellow-50 p-4 text-sm text-yellow-800">
                                Немає активних послуг.
                                Спочатку додайте послуги в розділі «Послуги».
                            </div>

                        @else

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                                @foreach($services as $service)

                                    <label
                                        class="flex cursor-pointer items-center gap-3 rounded-lg border border-gray-200
                           bg-white p-3 transition hover:border-green-400 hover:bg-green-50"
                                    >

                                        <input
                                            type="checkbox"
                                            name="services[]"
                                            value="{{ $service->id }}"
                                            class="h-4 w-4 rounded border-gray-300 text-green-600
                               focus:ring-green-500"
                                            {{ in_array($service->id, $selectedServices) ? 'checked' : '' }}
                                        >

                                        <div>

                                            <div class="font-medium text-gray-800">
                                                {{ $service->name }}
                                            </div>

                                            <div class="text-xs text-gray-500">
                                                {{ $service->duration }} хв ·
                                                {{ number_format($service->price, 0, ',', ' ') }} грн
                                            </div>

                                        </div>

                                    </label>

                                @endforeach

                            </div>

                        @endif

                    </div>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-xl
                           bg-indigo-600 px-5 py-2.5 text-sm font-semibold
                           text-white shadow-sm transition hover:bg-indigo-700"
                    >
                        Зберегти зміни
                    </button>

                </div>

            </form>

        </div>

    </div>

@endsection
