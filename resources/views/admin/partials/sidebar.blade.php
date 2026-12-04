<aside
    id="admin-sidebar"
    class="fixed inset-y-0 left-0 z-50 w-64
           -translate-x-full
           border-r border-green-900/20
           bg-green-950
           text-white
           transition-transform duration-300
           lg:translate-x-0"
>

    {{-- Logo --}}
    <div
        class="flex h-16 items-center border-b border-green-800/60 px-6"
    >
        <a
            href="{{ route('admin.dashboard') }}"
            class="flex h-16 items-center"
        >
            <img
                src="{{ asset('images/logo.png') }}"
                alt="Ейфорія"
                class="h-12 w-auto object-contain"
            >
        </a>
    </div>


    {{-- Navigation --}}
    <nav class="p-4">

        <p
            class="mb-2 px-3 text-xs font-semibold uppercase
                   tracking-wider text-green-300/70"
        >
            Основне
        </p>


        <div class="space-y-1">

            {{-- Dashboard --}}
            <a
                href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium
                        {{ request()->routeIs('admin.dashboard')
                            ? 'bg-emerald-600 text-white shadow-sm'
                            : 'text-white hover:bg-emerald-300 hover:text-emerald-900' }}"
            >

                <svg
                    class="h-5 w-5 shrink-0"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"
                    />
                </svg>

                Dashboard

            </a>


            {{-- Записи --}}
            <a
                href="{{ route('admin.bookings.index') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium
                        {{ request()->routeIs('admin.bookings.*')
                            ? 'bg-emerald-600 text-white shadow-sm'
                            : 'text-white hover:bg-emerald-300 hover:text-emerald-900' }}"
            >

                <svg
                    class="h-5 w-5 shrink-0"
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

                Записи

            </a>


            {{-- Майстри --}}
            <a
                href="{{ route('admin.masters.index') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium
                        {{ request()->routeIs('admin.masters.*')
                            ? 'bg-emerald-600 text-white shadow-sm'
                            : 'text-white hover:bg-emerald-300 hover:text-emerald-900' }}"
            >

                <svg
                    class="h-5 w-5 shrink-0"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m4-8a4 4 0 110-8 4 4 0 010 8zm6 2a4 4 0 100-8 4 4 0 000 8z"
                    />
                </svg>

                Майстри

            </a>


            {{-- Послуги --}}
            <a
                href="{{ route('admin.services.index') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium
                        {{ request()->routeIs('admin.services.*')
                            ? 'bg-emerald-600 text-white shadow-sm'
                            : 'text-white hover:bg-emerald-300 hover:text-emerald-900' }}"
            >

                <svg
                    class="h-5 w-5 shrink-0"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M20 7H4a2 2 0 00-2 2v9a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2zM7 7V5a5 5 0 0110 0v2"
                    />
                </svg>

                Послуги

            </a>


            {{-- Розклад --}}
            <a
                href="{{ route('admin.schedule.index') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium
                        {{ request()->routeIs('admin.schedule.*')
                            ? 'bg-emerald-600 text-white shadow-sm'
                            : 'text-white hover:bg-emerald-300 hover:text-emerald-900' }}"
            >

                <svg
                    class="h-5 w-5 shrink-0"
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

                Розклад

            </a>

            {{-- Графік роботи салону --}}
            <a
                href="{{ route('admin.business-hours.edit') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium
            {{ request()->routeIs('admin.business-hours.*')
                ? 'bg-emerald-600 text-white shadow-sm'
                : 'text-white hover:bg-emerald-300 hover:text-emerald-900' }}"
            >

                <svg
                    class="h-5 w-5 shrink-0"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2zm3 10h2m2 0h2m2 0h2"
                    />
                </svg>

                Графік роботи салону

            </a>


            {{-- Клієнти --}}
            <a
                href="{{ route('admin.clients.index') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium
                        {{ request()->routeIs('admin.clients.*')
                            ? 'bg-emerald-600 text-white shadow-sm'
                            : 'text-white hover:bg-emerald-300 hover:text-emerald-900' }}"
            >

                <svg
                    class="h-5 w-5 shrink-0"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 4a4 4 0 100 8 4 4 0 000-8zM4 20a8 8 0 0116 0"
                    />
                </svg>

                Клієнти

            </a>


            {{-- Статистика --}}
            <a
                href="{{ route('admin.statistics.index') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium
                        {{ request()->routeIs('admin.statistics.*')
                            ? 'bg-emerald-600 text-white shadow-sm'
                            : 'text-white hover:bg-emerald-300 hover:text-emerald-900' }}"
            >

                <svg
                    class="h-5 w-5 shrink-0"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 19V5m0 14h16M8 16v-5m4 5V7m4 9v-8"
                    />
                </svg>

                Статистика

            </a>

        </div>


        {{-- System --}}
        <p
            class="mb-2 mt-8 px-3 text-xs font-semibold uppercase
                   tracking-wider text-green-300/70"
        >
            Система
        </p>


        <div class="space-y-1">

            {{-- Налаштування --}}
            <a
                href="{{ route('admin.settings.edit') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium
                        {{ request()->routeIs('admin.settings.*')
                            ? 'bg-emerald-600 text-white shadow-sm'
                            : 'text-white hover:bg-emerald-300 hover:text-emerald-900' }}"
            >

                <svg
                    class="h-5 w-5 shrink-0"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M10.5 6h3M12 3v3m6.36 1.64l-2.12 2.12M21 12h-3m-1.64 6.36l-2.12-2.12M12 21v-3m-6.36-1.64l2.12 2.12M3 12h3m1.64-6.36l2.12 2.12"
                    />

                    <circle
                        cx="12"
                        cy="12"
                        r="3"
                    />
                </svg>

                Налаштування

            </a>

        </div>

    </nav>

</aside>


{{-- Mobile overlay --}}
<div
    id="admin-sidebar-overlay"
    class="fixed inset-0 z-40 hidden bg-green-950/60 lg:hidden"
></div>
