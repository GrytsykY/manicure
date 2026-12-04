@extends('admin.layouts.app')

@section('title', 'Послуги')
@section('page_title', 'Послуги')

@section('content')

    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">
                    Послуги
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Керуйте послугами Ейфорія.
                </p>
            </div>

            <a
                href="{{ route('admin.services.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl
                   bg-indigo-600 px-5 py-2.5 text-sm font-semibold !text-white
                   shadow-sm transition hover:bg-indigo-700"
            >
                <span class="text-lg leading-none">+</span>
                Додати послугу
            </a>

        </div>


        {{-- Services --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            @if($services->count())

                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">

                        <tr>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Послуга
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Тривалість
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Ціна
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Статус
                            </th>

                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Дії
                            </th>

                        </tr>

                        </thead>


                        <tbody class="divide-y divide-gray-100 bg-white">

                        @foreach($services as $service)

                            <tr class="transition hover:bg-gray-50">

                                {{-- Name --}}
                                <td class="px-6 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-lg text-indigo-600">
                                            {{ $service->icon ?: '✦' }}
                                        </div>

                                        <div class="min-w-0">

                                            <p class="truncate font-semibold text-gray-900">
                                                {{ $service->name }}
                                            </p>

                                            @if($service->description)

                                                <p class="mt-1 max-w-md truncate text-sm text-gray-500">
                                                    {{ $service->description }}
                                                </p>

                                            @endif

                                        </div>

                                    </div>

                                </td>


                                {{-- Duration --}}
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">

                                    {{ $service->duration }} хв

                                </td>


                                {{-- Price --}}
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-gray-900">

                                    {{ number_format($service->price, 0, ',', ' ') }} ₴

                                </td>


                                {{-- Status --}}
                                <td class="whitespace-nowrap px-6 py-4">

                                    @if($service->is_active)

                                        <span class="inline-flex items-center rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                            Активна
                                        </span>

                                    @else

                                        <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                            Неактивна
                                        </span>

                                    @endif

                                </td>


                                {{-- Actions --}}
                                <td class="whitespace-nowrap px-6 py-4 text-right">

                                    <div class="flex items-center justify-end gap-2">


                                        <form
                                            method="POST"
                                            action="{{ route('admin.services.toggle-active', $service) }}"
                                            onsubmit="return confirm('{{ $service->is_active ? 'Приховати' : 'Активувати' }} процедуру «{{ addslashes($service->name) }}»?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="rounded-lg px-3 py-2 text-sm font-medium transition
                                                    {{ $service->is_active
                                                        ? 'text-amber-600 hover:bg-amber-50'
                                                        : 'text-green-600 hover:bg-green-50' }}"
                                            >
                                                {{ $service->is_active ? 'Приховати' : 'Активувати' }}
                                            </button>
                                        </form>


                                        <button
                                            type="button"
                                            onclick="openDeleteServiceModal({{ $service->id }}, @js($service->name))"
                                            class="rounded-lg px-3 py-2 text-sm font-medium
                                                   text-red-600 transition hover:bg-red-50"
                                        >
                                            Видалити
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                @if($services->hasPages())

                    <div class="border-t border-gray-200 px-6 py-4">
                        {{ $services->links() }}
                    </div>

                @endif

            @else

                {{-- Empty state --}}
                <div class="flex flex-col items-center justify-center px-6 py-16 text-center">

                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-2xl text-gray-400">
                        ✦
                    </div>

                    <h3 class="mt-5 text-lg font-semibold text-gray-900">
                        Послуг поки немає
                    </h3>

                    <p class="mt-1 max-w-sm text-sm text-gray-500">
                        Додайте першу послугу, щоб клієнти могли записуватися на неї.
                    </p>

                    <a
                        href="{{ route('admin.services.create') }}"
                        class="mt-5 inline-flex items-center gap-2 rounded-xl
                           bg-indigo-600 px-5 py-2.5 text-sm font-semibold
                           text-white transition hover:bg-indigo-700"
                    >
                        + Додати послугу
                    </a>

                </div>

            @endif

        </div>

    </div>


    {{-- Delete modal --}}
    <div
        id="deleteServiceModal"
        class="fixed inset-0 z-50 hidden"
        aria-labelledby="deleteServiceTitle"
        role="dialog"
        aria-modal="true"
    >

        <div
            class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm"
            onclick="closeDeleteServiceModal()"
        ></div>


        <div class="relative flex min-h-full items-center justify-center p-4">

            <div
                class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl"
                onclick="event.stopPropagation()"
            >

                <div class="flex justify-center pt-7">

                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-red-50">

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


                <div class="px-6 pb-6 pt-5 text-center">

                    <h3
                        id="deleteServiceTitle"
                        class="text-lg font-semibold text-gray-900"
                    >
                        Видалити послугу?
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-gray-500">

                        Ви дійсно хочете видалити послугу

                        <span
                            id="deleteServiceName"
                            class="font-semibold text-gray-800"
                        ></span>?

                    </p>

                    <p class="mt-1 text-xs text-red-500">
                        Цю дію неможливо скасувати.
                    </p>

                </div>


                <div class="flex gap-3 border-t border-gray-100 bg-gray-50 px-6 py-4">

                    <button
                        type="button"
                        onclick="closeDeleteServiceModal()"
                        class="flex-1 rounded-xl border border-gray-300 bg-white px-4 py-2.5
                           text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
                    >
                        Скасувати
                    </button>


                    <form
                        id="deleteServiceForm"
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

        function openDeleteServiceModal(id, name) {

            const modal = document.getElementById('deleteServiceModal');
            const form = document.getElementById('deleteServiceForm');
            const nameElement = document.getElementById('deleteServiceName');

            form.action = `/admin/services/${id}`;

            nameElement.textContent = name;

            modal.classList.remove('hidden');

            document.body.classList.add('overflow-hidden');
        }


        function closeDeleteServiceModal() {

            const modal = document.getElementById('deleteServiceModal');

            modal.classList.add('hidden');

            document.body.classList.remove('overflow-hidden');
        }


        document.addEventListener('keydown', function (event) {

            if (event.key === 'Escape') {

                closeDeleteServiceModal();

            }

        });

    </script>

@endsection
