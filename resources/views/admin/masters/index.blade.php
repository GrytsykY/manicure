@extends('admin.layouts.app')

@section('title', 'Майстри')
@section('page_title', 'Майстри')

@section('content')

    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">
                    Майстри
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Керуйте майстрами Ейфорія.
                </p>
            </div>

            <a
                href="{{ route('admin.masters.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl
                   bg-indigo-600 px-5 py-2.5 text-sm font-semibold
                   !text-white shadow-sm transition hover:bg-indigo-700"
            >
                <span class="text-lg leading-none">+</span>
                Додати майстра
            </a>

        </div>

        {{-- Masters --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            @if($masters->isNotEmpty())

                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">

                        <tr>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Майстер
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Контакти
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Статус
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Порядок
                            </th>

                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Дії
                            </th>

                        </tr>

                        </thead>


                        <tbody class="divide-y divide-gray-100">

                        @foreach($masters as $master)

                            <tr class="transition hover:bg-gray-50">

                                {{-- Master --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    <div class="flex items-center gap-3">

                                        @if($master->photo)

                                            <img
                                                src="{{ asset('storage/' . $master->photo) }}"
                                                alt="{{ $master->name }}"
                                                class="h-11 w-11 rounded-full object-cover"
                                            >

                                        @else

                                            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-indigo-50 text-sm font-bold text-indigo-600">
                                                {{ mb_strtoupper(mb_substr($master->name, 0, 1)) }}
                                            </div>

                                        @endif


                                        <div>

                                            <p class="text-sm font-semibold text-gray-900">
                                                {{ $master->name }}
                                            </p>

                                            @if($master->description)

                                                <p class="mt-0.5 max-w-xs truncate text-xs text-gray-500">
                                                    {{ $master->description }}
                                                </p>

                                            @endif

                                        </div>

                                    </div>

                                </td>


                                {{-- Contacts --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    <div class="space-y-1 text-sm">

                                        @if($master->phone)

                                            <p class="text-gray-700">
                                                {{ $master->phone }}
                                            </p>

                                        @endif

                                        @if($master->email)

                                            <p class="text-xs text-gray-500">
                                                {{ $master->email }}
                                            </p>

                                        @endif

                                        @if(!$master->phone && !$master->email)

                                            <span class="text-sm text-gray-400">
                                                —
                                            </span>

                                        @endif

                                    </div>

                                </td>


                                {{-- Status --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    @if($master->is_active)

                                        <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            Активний
                                        </span>

                                    @else

                                        <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                            Неактивний
                                        </span>

                                    @endif

                                </td>


                                {{-- Sort order --}}
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ $master->sort_order }}
                                </td>


                                {{-- Actions --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    <div class="flex items-center justify-end gap-2">

                                        <a
                                            href="{{ route('admin.masters.schedule.edit', $master) }}"
                                            class="rounded-lg px-3 py-2 text-sm font-medium
               text-green-600 transition hover:bg-green-50"
                                        >
                                            Розклад
                                        </a>

                                        <a
                                            href="{{ route('admin.masters.edit', $master) }}"
                                            class="rounded-lg px-3 py-2 text-sm font-medium
                                                    text-indigo-600 transition hover:bg-indigo-50"
                                        >
                                            Редагувати
                                        </a>

                                        {{-- Delete button --}}
                                        <button type="button" onclick="openDeleteMasterModal({{ $master->id }}, @js($master->name))"
                                                class="rounded-lg px-3 py-2 text-sm font-medium text-red-600 transition hover:bg-red-50" >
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
                @if($masters->hasPages())

                    <div class="border-t border-gray-200 px-5 py-4">
                        {{ $masters->links() }}
                    </div>

                @endif

            @else

                <div class="flex flex-col items-center justify-center px-5 py-16 text-center">

                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-gray-100">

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
                                d="M12 4v16m8-8H4"
                            />
                        </svg>

                    </div>

                    <h3 class="mt-4 text-base font-semibold text-gray-900">
                        Майстрів поки немає
                    </h3>

                    <p class="mt-1 max-w-sm text-sm text-gray-500">
                        Додайте першого майстра, щоб він з'явився у системі.
                    </p>

                    <a
                        href="{{ route('admin.masters.create') }}"
                        class="mt-5 inline-flex items-center rounded-xl bg-indigo-600
                           px-5 py-2.5 text-sm font-semibold text-white
                           transition hover:bg-indigo-700"
                    >
                        + Додати майстра
                    </a>

                </div>

            @endif

        </div>

    </div>

    {{-- Delete Master Modal --}}
    <div
        id="deleteMasterModal"
        class="fixed inset-0 z-50 hidden"
        aria-labelledby="deleteMasterTitle"
        role="dialog"
        aria-modal="true"
    >
        {{-- Background --}}
        <div
            class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm"
            onclick="closeDeleteMasterModal()"
        ></div>

        {{-- Modal --}}
        <div class="relative flex min-h-full items-center justify-center p-4">

            <div
                class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl"
                onclick="event.stopPropagation()"
            >

                {{-- Icon --}}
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


                {{-- Content --}}
                <div class="px-6 pb-6 pt-5 text-center">

                    <h3
                        id="deleteMasterTitle"
                        class="text-lg font-semibold text-gray-900"
                    >
                        Видалити майстра?
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-gray-500">
                        Ви дійсно хочете видалити майстра
                        <span
                            id="deleteMasterName"
                            class="font-semibold text-gray-800"
                        ></span>?
                    </p>

                    <p class="mt-1 text-xs text-red-500">
                        Цю дію неможливо скасувати.
                    </p>

                </div>


                {{-- Actions --}}
                <div class="flex gap-3 border-t border-gray-100 bg-gray-50 px-6 py-4">

                    <button
                        type="button"
                        onclick="closeDeleteMasterModal()"
                        class="flex-1 rounded-xl border border-gray-300 bg-white px-4 py-2.5
                           text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
                    >
                        Скасувати
                    </button>

                    <form
                        id="deleteMasterForm"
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
        function openDeleteMasterModal(id, name) {
            const modal = document.getElementById('deleteMasterModal');
            const form = document.getElementById('deleteMasterForm');
            const nameElement = document.getElementById('deleteMasterName');

            form.action = `/admin/masters/${id}`;
            nameElement.textContent = name;

            modal.classList.remove('hidden');

            document.body.classList.add('overflow-hidden');
        }

        function closeDeleteMasterModal() {
            const modal = document.getElementById('deleteMasterModal');

            modal.classList.add('hidden');

            document.body.classList.remove('overflow-hidden');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeDeleteMasterModal();
            }
        });
    </script>

@endsection
