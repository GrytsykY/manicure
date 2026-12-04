<header
    class="sticky top-0 z-30 border-b border-green-800
           bg-green-900/95 text-white shadow-sm backdrop-blur"
>
    <div class="flex h-16 items-center justify-between px-4 sm:px-6 lg:px-8">

        {{-- Left --}}
        <div class="flex items-center gap-3">

            {{-- Mobile menu button --}}
            <button
                type="button"
                id="admin-sidebar-toggle"
                class="inline-flex h-10 w-10 items-center justify-center
                       rounded-lg text-green-100
                       hover:bg-green-800 hover:text-white
                       lg:hidden"
                aria-label="Відкрити меню"
                aria-controls="admin-sidebar"
                aria-expanded="false"
            >

                <svg
                    id="admin-menu-open-icon"
                    class="h-6 w-6"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"
                    />
                </svg>

                <svg
                    id="admin-menu-close-icon"
                    class="hidden h-6 w-6"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M6 18L18 6M6 6l12 12"
                    />
                </svg>

            </button>


            {{-- Page title --}}
            <div>

                <h1 class="text-lg font-semibold text-white">
                    @yield('page_title', 'Dashboard')
                </h1>

                <p class="hidden text-xs text-green-200 sm:block">
                    Панель керування Ейфорія
                </p>

            </div>

        </div>


        {{-- Right --}}
        <div class="flex items-center gap-3">

            {{-- Notifications --}}
            <button
                type="button"
                class="relative inline-flex h-10 w-10 items-center
                       justify-center rounded-lg
                       text-green-100
                       hover:bg-green-800 hover:text-white"
                aria-label="Сповіщення"
            >

                <svg
                    class="h-5 w-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0"
                    />
                </svg>

                <span
                    class="absolute right-2 top-2 h-2 w-2
                           rounded-full bg-lime-300"
                ></span>

            </button>


            {{-- Admin menu --}}
            <div class="relative">

                <button
                    type="button"
                    id="admin-user-menu-button"
                    class="hidden items-center gap-3 rounded-xl px-2 py-1.5
                           transition hover:bg-green-800 sm:flex"
                    aria-expanded="false"
                    aria-haspopup="true"
                >

                    {{-- Admin info --}}
                    <div class="text-right">

                        <p class="text-sm font-medium text-white">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-xs text-green-200">
                            {{ auth()->user()->email }}
                        </p>

                    </div>


                    {{-- Avatar --}}
                    <div
                        class="flex h-10 w-10 items-center justify-center
                               rounded-full bg-lime-100
                               text-sm font-bold text-green-900"
                    >
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </div>


                    {{-- Arrow --}}
                    <svg
                        id="admin-user-menu-arrow"
                        class="h-4 w-4 text-green-200 transition-transform"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M19 9l-7 7-7-7"
                        />
                    </svg>

                </button>


                {{-- Dropdown --}}
                <div
                    id="admin-user-menu"
                    class="absolute right-0 top-full mt-2 hidden w-64
                           overflow-hidden rounded-xl border border-green-100
                           bg-white shadow-xl"
                >

                    {{-- User info --}}
                    <div class="border-b border-gray-100 px-4 py-3">

                        <p class="font-semibold text-gray-800">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="mt-0.5 truncate text-sm text-gray-500">
                            {{ auth()->user()->email }}
                        </p>

                    </div>


                    {{-- Change password --}}
                    <a
                        href="{{ route('admin.password.edit') }}"
                        class="flex items-center gap-3 px-4 py-3
                               text-sm text-gray-700
                               transition hover:bg-green-50 hover:text-green-900"
                    >

                        <svg
                            class="h-5 w-5 text-green-700"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M15 7a3 3 0 10-6 0v2m-2 0h10a2 2 0 012 2v7a2 2 0 01-2 2H7a2 2 0 01-2-2v-7a2 2 0 012-2h10"
                            />
                        </svg>

                        <span>
                            Змінити пароль
                        </span>

                    </a>


                    {{-- Logout --}}
                    <form
                        method="POST"
                        action="{{ route('admin.logout') }}"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="flex w-full items-center gap-3
                                   border-t border-gray-100
                                   px-4 py-3 text-left text-sm
                                   text-red-600
                                   transition hover:bg-red-50"
                        >

                            <svg
                                class="h-5 w-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H9m4 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h4a2 2 0 012 2v1"
                                />
                            </svg>

                            <span>
                                Вийти
                            </span>

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>
</header>


@push('scripts')

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            /*
            |--------------------------------------------------------------------------
            | Sidebar
            |--------------------------------------------------------------------------
            */

            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('admin-sidebar-overlay');
            const toggle = document.getElementById('admin-sidebar-toggle');

            const openIcon = document.getElementById('admin-menu-open-icon');
            const closeIcon = document.getElementById('admin-menu-close-icon');

            if (sidebar && overlay && toggle) {

                function openSidebar() {

                    sidebar.classList.remove('-translate-x-full');

                    overlay.classList.remove('hidden');

                    openIcon?.classList.add('hidden');

                    closeIcon?.classList.remove('hidden');

                    toggle.setAttribute('aria-expanded', 'true');

                    document.body.classList.add('overflow-hidden');
                }


                function closeSidebar() {

                    sidebar.classList.add('-translate-x-full');

                    overlay.classList.add('hidden');

                    openIcon?.classList.remove('hidden');

                    closeIcon?.classList.add('hidden');

                    toggle.setAttribute('aria-expanded', 'false');

                    document.body.classList.remove('overflow-hidden');
                }


                toggle.addEventListener('click', function () {

                    const isOpen =
                        !sidebar.classList.contains('-translate-x-full');

                    if (isOpen) {
                        closeSidebar();
                    } else {
                        openSidebar();
                    }

                });


                overlay.addEventListener('click', closeSidebar);


                window.addEventListener('resize', function () {

                    if (window.innerWidth >= 1024) {
                        closeSidebar();
                    }

                });

            }


            /*
            |--------------------------------------------------------------------------
            | Admin user dropdown
            |--------------------------------------------------------------------------
            */

            const userButton =
                document.getElementById('admin-user-menu-button');

            const userMenu =
                document.getElementById('admin-user-menu');

            const userArrow =
                document.getElementById('admin-user-menu-arrow');


            if (userButton && userMenu) {

                userButton.addEventListener('click', function (event) {

                    event.stopPropagation();

                    const isOpen =
                        !userMenu.classList.contains('hidden');

                    if (isOpen) {

                        userMenu.classList.add('hidden');

                        userButton.setAttribute(
                            'aria-expanded',
                            'false'
                        );

                        userArrow?.classList.remove('rotate-180');

                    } else {

                        userMenu.classList.remove('hidden');

                        userButton.setAttribute(
                            'aria-expanded',
                            'true'
                        );

                        userArrow?.classList.add('rotate-180');

                    }

                });


                document.addEventListener('click', function () {

                    userMenu.classList.add('hidden');

                    userButton.setAttribute(
                        'aria-expanded',
                        'false'
                    );

                    userArrow?.classList.remove('rotate-180');

                });

            }

        });

    </script>

@endpush
