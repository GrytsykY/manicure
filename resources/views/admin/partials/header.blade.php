@php use Carbon\Carbon; @endphp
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
            @php
                $adminNotifications = auth()->user()
                    ->unreadNotifications()
                    ->latest()
                    ->take(8)
                    ->get();

                $unreadNotificationsCount = auth()->user()
                    ->unreadNotifications()
                    ->count();
            @endphp

            <div class="relative" id="admin-notifications">

                <button
                    type="button"
                    id="admin-notifications-button"
                    class="relative inline-flex h-10 w-10 items-center justify-center
               rounded-lg text-green-100
               transition hover:bg-green-800 hover:text-white"
                    aria-label="Сповіщення"
                    aria-expanded="false"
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

{{--                    @if($unreadNotificationsCount > 0)--}}
                        <span
                            id="admin-notifications-badge"
                            class="absolute -right-0.5 -top-0.5 flex h-5 min-w-5
                                   items-center justify-center rounded-full
                                   bg-lime-300 px-1 text-[10px] font-bold
                                   text-red-800
                                   {{ $unreadNotificationsCount > 0 ? '' : 'hidden' }}"
                                                >
                            {{ $unreadNotificationsCount }}
                        </span>
{{--                    @endif--}}
                </button>

                {{-- Dropdown --}}
                <div
                    id="admin-notifications-menu"
                    class="absolute right-0 top-full z-50 mt-3 hidden
               w-[340px] max-w-[calc(100vw-2rem)]
               overflow-hidden rounded-2xl border border-green-100
               bg-white text-gray-800 shadow-xl"
                >
                    <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3">
                        <div>
                            <h3 class="font-semibold text-gray-900">
                                Сповіщення
                            </h3>

                            <p class="text-xs text-gray-500">
                                Нові повідомлення
                            </p>
                        </div>

                        <span
                            id="admin-notifications-count"
                            class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-red-800"
                        >
                            {{ $unreadNotificationsCount }}
                        </span>
                    </div>

                    <div
                        id="admin-notifications-list"
                        class="max-h-96 overflow-y-auto"
                        data-read-url="{{ route('admin.notifications.read', '__ID__') }}"
                    >

                        @forelse($adminNotifications as $notification)

                            <form
                                method="POST"
                                action="{{ route('admin.notifications.read', $notification->id) }}"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="flex w-full gap-3 border-b border-gray-50
                               px-4 py-4 text-left transition
                               hover:bg-green-50"
                                >
                                    <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-green-600"></span>

                                    <span class="min-w-0 flex-1">

                            <span class="block text-sm font-semibold text-gray-900">
                                {{ $notification->data['title'] ?? 'Нове сповіщення' }}
                            </span>

                            <span class="mt-1 block text-sm text-gray-600">
                                {{ $notification->data['client_name'] ?? 'Клієнт' }}
                            </span>

                            <span class="mt-1 block text-xs text-gray-500">
                                {{ $notification->data['service'] ?? '' }}
                                @if(!empty($notification->data['master']))
                                    · {{ $notification->data['master'] }}
                                @endif
                            </span>

                            <span class="mt-1 block text-xs text-green-700">
                                {{ $notification->data['appointment_date'] ?? '' }}
                                @if(!empty($notification->data['appointment_start']))
                                    @php $date = Carbon::parse($notification->data['appointment_start'])
    ->setTimezone('Europe/Kyiv'); @endphp
                                    · {{ $date->format('j.n.Y G:i') }}
                                @endif
                            </span>

                        </span>
                                </button>
                            </form>

                        @empty

                            <div class="px-4 py-10 text-center">
                                <div class="text-3xl text-gray-300">✓</div>

                                <p class="mt-2 text-sm font-medium text-gray-700">
                                    Нових сповіщень немає
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    Тут з'являтимуться нові записи
                                </p>
                            </div>

                        @endforelse

                    </div>
                </div>

            </div>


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

            /*
            |--------------------------------------------------------------------------
            | Admin notifications dropdown
            |--------------------------------------------------------------------------
            */

            const notificationsButton = document.getElementById(
                'admin-notifications-button'
            );

            const notificationsMenu = document.getElementById(
                'admin-notifications-menu'
            );

            if (notificationsButton && notificationsMenu) {

                notificationsButton.addEventListener('click', function (event) {

                    event.stopPropagation();

                    const isOpen = !notificationsMenu.classList.contains('hidden');

                    notificationsMenu.classList.toggle('hidden');

                    notificationsButton.setAttribute(
                        'aria-expanded',
                        String(!isOpen)
                    );

                });

                notificationsMenu.addEventListener('click', function (event) {
                    event.stopPropagation();
                });

                document.addEventListener('click', function () {

                    notificationsMenu.classList.add('hidden');

                    notificationsButton.setAttribute(
                        'aria-expanded',
                        'false'
                    );

                });

            }

            /*
            |--------------------------------------------------------------------------
            | Automatic notifications refresh
            |--------------------------------------------------------------------------
            */

            const notificationsBadge = document.getElementById(
                'admin-notifications-badge'
            );

            const notificationsCount = document.getElementById(
                'admin-notifications-count'
            );

            const notificationsList = document.getElementById(
                'admin-notifications-list'
            );

            const notificationsUrl = @json(route('admin.notifications.unread'));

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.content;

            function updateNotifications(data) {

                const count = Number(data.count) || 0;

                // Оновлюємо лічильник біля дзвіночка
                if (notificationsBadge) {
                    notificationsBadge.textContent = count > 99 ? '99+' : count;

                    notificationsBadge.classList.toggle('hidden', count === 0);
                }

                // Оновлюємо лічильник у меню
                if (notificationsCount) {
                    notificationsCount.textContent = count;
                }

                if (!notificationsList) return;

                notificationsList.replaceChildren();

                if (!data.notifications.length) {

                    const empty = document.createElement('div');

                    empty.className = 'px-4 py-10 text-center';

                    const title = document.createElement('p');
                    title.className = 'text-sm font-medium text-gray-700';
                    title.textContent = 'Нових сповіщень немає';

                    const description = document.createElement('p');
                    description.className = 'mt-1 text-xs text-gray-400';
                    description.textContent = 'Тут з’являтимуться нові записи';

                    empty.append(title, description);

                    notificationsList.appendChild(empty);

                    return;
                }

                data.notifications.forEach(notification => {

                    const form = document.createElement('form');

                    form.method = 'POST';

                    form.action = notificationsList.dataset.readUrl.replace(
                        '__ID__',
                        encodeURIComponent(notification.id)
                    );

                    const csrf = document.createElement('input');

                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = csrfToken || '';

                    const button = document.createElement('button');

                    button.type = 'submit';

                    button.className =
                        'flex w-full gap-3 border-b border-gray-50 px-4 py-4 ' +
                        'text-left transition hover:bg-green-50';

                    const dot = document.createElement('span');

                    dot.className =
                        'mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-green-600';

                    const content = document.createElement('span');

                    content.className = 'min-w-0 flex-1';

                    const title = document.createElement('span');

                    title.className =
                        'block text-sm font-semibold text-gray-900';

                    title.textContent = notification.title;

                    const client = document.createElement('span');

                    client.className = 'mt-1 block text-sm text-gray-600';

                    client.textContent = notification.client_name;

                    const details = document.createElement('span');

                    details.className = 'mt-1 block text-xs text-gray-500';

                    details.textContent = [
                        notification.service,
                        notification.master
                    ].filter(Boolean).join(' · ');

                    const date = document.createElement('span');

                    date.className = 'mt-1 block text-xs text-green-700';

                    const formatDate = (isoString) => {
                        if (!isoString) return '';
                        return new Date(isoString).toLocaleDateString('uk-UA'); // Виведе: 8.12.2026
                    };

                    date.textContent = [
                        formatDate(notification.appointment_date),
                        notification.appointment_start
                    ].filter(Boolean).join(' · ');

                    content.append(title, client, details, date);

                    button.append(dot, content);

                    form.append(csrf, button);

                    notificationsList.appendChild(form);

                });

            }

            async function refreshNotifications() {

                try {

                    const response = await fetch(notificationsUrl, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        cache: 'no-store'
                    });

                    if (!response.ok) return;

                    const data = await response.json();

                    updateNotifications(data);

                } catch (error) {

                    console.error('Не вдалося оновити сповіщення:', error);

                }

            }

            // Перевіряємо кожні 15 секунд
            refreshNotifications();


            setInterval(refreshNotifications, 15000);

        });



    </script>

@endpush
