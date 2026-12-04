<!DOCTYPE html>

<html lang="uk">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <link
        rel="icon"
        type="image/png"
        href="{{ asset('favicon.png') }}"
    >

    <link
        rel="apple-touch-icon"
        href="{{ asset('favicon.png') }}"
    >

    <title>
        @yield(
            'title',
            ($settings?->salon_name ?? 'Ейфорія') . ' — манікюр та педикюр'
        )
    </title>

    @verbatim
        <script type="application/ld+json">
            {
                "@context": "https://schema.org",
                "@type": "BeautySalon",
                "name": "Ейфорія",
                "url": "https://manicure.hryts.hhos.net/",
                "telephone": "+380632853825",
                "address": {
                    "@type": "PostalAddress",
                    "streetAddress": "вул. Чорновола, 3",
                    "addressLocality": "Борислав",
                    "addressRegion": "Львівська область",
                    "addressCountry": "UA"
                },
                "areaServed": {
                    "@type": "City",
                    "name": "Борислав"
                }
            }
        </script>
    @endverbatim

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])


</head>

<body class="bg-[#f3f8ee] text-gray-800">

{{-- =========================================
HEADER
========================================= --}}

<header class="site-header bg-[#355e3b]">

    <div class="site-header__container">

        {{-- LOGO --}}

        <a
            href="{{ route('home') }}"
            class="flex items-center"
        >
            <img
                src="{{ asset('images/logo.png') }}"
                alt="{{ $settings?->salon_name ?? 'Ейфорія' }}"
                class="h-14 w-auto object-contain"
            >
        </a>


        {{-- DESKTOP NAVIGATION --}}

        <nav class="site-nav">

            <a
                href="{{ route('home') }}"
                class="{{ request()->routeIs('home') ? 'active' : '' }}"
            >
                Головна
            </a>

            <a href="{{ route('home') }}#services">
                Послуги
            </a>

            <a
                href="{{ route('masters.index') }}"
                class="{{ request()->routeIs('masters.*') ? 'active' : '' }}"
            >
                Майстри
            </a>

{{--            <a href="{{ route('home') }}#about">--}}
{{--                Про нас--}}
{{--            </a>--}}

            <a href="{{ route('home') }}#contacts">
                Контакти
            </a>

            <a
                href="{{ route('bookings.create') }}"
                class="site-nav__booking"
            >
                Записатися
            </a>

        </nav>


        {{-- MOBILE MENU BUTTON --}}

        <button
            type="button"
            class="mobile-menu-button"
            id="mobile-menu-button"
            aria-label="Відкрити меню"
            aria-expanded="false"
        >

            <span></span>
            <span></span>
            <span></span>

        </button>

    </div>


    {{-- =========================================
         MOBILE NAVIGATION
    ========================================== --}}

    <nav
        class="mobile-nav"
        id="mobile-nav"
    >

        <a href="{{ route('home') }}">
            Головна
        </a>

        <a href="{{ route('home') }}#services">
            Послуги
        </a>

        <a href="{{ route('masters.index') }}">
            Майстри
        </a>

{{--        <a href="{{ route('home') }}#about">--}}
{{--            Про нас--}}
{{--        </a>--}}

        <a href="{{ route('home') }}#contacts">
            Контакти
        </a>

        <a
            href="{{ route('bookings.create') }}"
            class="mobile-nav__booking"
        >
            Записатися
        </a>

    </nav>

</header>

{{-- =========================================
MAIN CONTENT
========================================= --}}

<main>

    @yield('content')

</main>

@stack('scripts')
{{-- =========================================
FOOTER
========================================= --}}

<footer
    class="site-footer"
    id="contacts"
>

    <div class="site-footer__container">

        <div>
            @if($settings?->google_maps_embed)

                <div
                    class="mx-auto mt-8 w-full max-w-5xl
               overflow-hidden rounded-2xl shadow-sm"
                >

                    <iframe
                        src="{{ $settings->google_maps_embed }}"
                        width="100%"
                        height="320"
                        style="border:0;"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="{{ $settings?->salon_name ?? 'Ейфорія' }} — карта"
                    ></iframe>

                </div>

            @endif
            {{-- Назва салону --}}

            <p class="">
                © {{ date('Y') }}
                {{ $settings?->salon_name ?? 'Ейфорія' }}
            </p>


            {{-- Текст footer з налаштувань --}}

            @if($settings?->footer_text)

                <p>
                    {{ $settings->footer_text }}
                </p>

            @else

                <p>
                    Манікюр · Педикюр · Догляд
                </p>

            @endif


            {{-- Телефон --}}

            @if($settings?->phone)

                <p>
                    <a href="tel:{{ $settings->phone }}">
                        {{ $settings->phone }}
                    </a>
                </p>

            @endif


            {{-- Email --}}

            @if($settings?->email)

                <p>
                    <a href="mailto:{{ $settings->email }}">
                        {{ $settings->email }}
                    </a>
                </p>

            @endif


            {{-- Адреса --}}

            @if($settings?->address)

                <p>
                    {{ $settings->address }}
                </p>

            @endif

            {{-- Графік роботи салону --}}
            @if(isset($businessHours) && $businessHours->isNotEmpty())

                @php
                    $dayNames = [
                        1 => 'Пн',
                        2 => 'Вт',
                        3 => 'Ср',
                        4 => 'Чт',
                        5 => 'Пт',
                        6 => 'Сб',
                        7 => 'Нд',
                    ];

                    $hoursByDay = $businessHours->keyBy('day_of_week');
                @endphp


                <div class="mx-auto mt-5 w-full max-w-[520px]">

                    <p class="mb-4 text-center font-semibold">
                        Графік роботи
                    </p>


                    {{-- Пн–Сб --}}
                    <div class="grid grid-cols-2 gap-x-12">

                        {{-- Ліва колонка: Пн–Ср --}}
                        <div class="space-y-1">

                            @foreach([1, 2, 3] as $day)

                                @php
                                    $hour = $hoursByDay->get($day);
                                @endphp

                                @if($hour)

                                    <div class="grid grid-cols-[40px_1fr] gap-2">

                            <span class="font-medium">
                                {{ $dayNames[$day] }}
                            </span>

                                        <span>
                                @if($hour->is_working)

                                                {{ substr($hour->start_time, 0, 5) }}
                                                –
                                                {{ substr($hour->end_time, 0, 5) }}

                                            @else

                                                вихідний

                                            @endif
                            </span>

                                    </div>

                                @endif

                            @endforeach

                        </div>


                        {{-- Права колонка: Чт–Сб --}}
                        <div class="space-y-1">

                            @foreach([4, 5, 6] as $day)

                                @php
                                    $hour = $hoursByDay->get($day);
                                @endphp

                                @if($hour)

                                    <div class="grid grid-cols-[40px_1fr] gap-2">

                            <span class="font-medium">
                                {{ $dayNames[$day] }}
                            </span>

                                        <span>
                                @if($hour->is_working)

                                                {{ substr($hour->start_time, 0, 5) }}
                                                –
                                                {{ substr($hour->end_time, 0, 5) }}

                                            @else

                                                вихідний

                                            @endif
                            </span>

                                    </div>

                                @endif

                            @endforeach

                        </div>

                    </div>


                    {{-- Неділя по центру --}}
                    @php
                        $sunday = $hoursByDay->get(7);
                    @endphp

                    @if($sunday)

                        <div class="mt-3 text-center">

                <span class="font-medium">
                    Нд
                </span>

                            <span class="ml-3">

                    @if($sunday->is_working)

                                    {{ substr($sunday->start_time, 0, 5) }}
                                    –
                                    {{ substr($sunday->end_time, 0, 5) }}

                                @else

                                    вихідний

                                @endif

                </span>

                        </div>

                    @endif

                </div>

            @endif

        </div>

    </div>

</footer>

{{-- =========================================
MOBILE MENU
========================================= --}}

<script>
    document.addEventListener('DOMContentLoaded', function () {

        /* =========================================
           MOBILE MENU
        ========================================= */

        const mobileButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-nav');

        if (mobileButton && mobileMenu) {

            mobileButton.addEventListener('click', function () {

                const isOpen = mobileMenu.classList.toggle('is-open');

                mobileButton.classList.toggle('is-open', isOpen);

                mobileButton.setAttribute(
                    'aria-expanded',
                    isOpen ? 'true' : 'false'
                );
            });


            mobileMenu.querySelectorAll('a').forEach(function (link) {

                link.addEventListener('click', function () {

                    mobileMenu.classList.remove('is-open');

                    mobileButton.classList.remove('is-open');

                    mobileButton.setAttribute(
                        'aria-expanded',
                        'false'
                    );

                });

            });
        }


        /* =========================================
           NAVIGATION
        ========================================= */

        const links = document.querySelectorAll(
            '.site-nav a, .mobile-nav a'
        );

        if (!links.length) {
            return;
        }


        function clearActive() {

            links.forEach(function (link) {
                link.classList.remove('active');
            });

        }


        function activateHash(hash) {

            clearActive();

            links.forEach(function (link) {

                const href = link.getAttribute('href');

                if (!href) {
                    return;
                }

                if (href.endsWith(hash)) {
                    link.classList.add('active');
                }

            });
        }


        function activateHome() {

            clearActive();

            links.forEach(function (link) {

                const href = link.getAttribute('href');

                if (
                    href === '{{ route('home') }}' ||
                    href === '/'
                ) {
                    link.classList.add('active');
                }

            });
        }


        /* =========================================
           CURRENT PAGE
        ========================================= */

        const currentPath =
            window.location.pathname.replace(/\/+$/, '') || '/';


        const homePath =
            '{{ parse_url(route('home'), PHP_URL_PATH) }}'
                .replace(/\/+$/, '') || '/';


        const mastersPath =
            '{{ parse_url(route('masters.index'), PHP_URL_PATH) }}'
                .replace(/\/+$/, '');


        /* =========================================
           MASTERS PAGE
        ========================================= */

        if (
            currentPath === mastersPath ||
            currentPath.startsWith(mastersPath + '/')
        ) {

            clearActive();

            links.forEach(function (link) {

                const href = link.getAttribute('href');

                if (
                    href === '{{ route('masters.index') }}'
                ) {
                    link.classList.add('active');
                }

            });

            return;
        }


        /* =========================================
           NOT HOME
        ========================================= */

        if (currentPath !== homePath) {
            return;
        }


        /* =========================================
           HOME SECTIONS
        ========================================= */

        const sections = [
            {
                id: 'services',
                hash: '#services'
            },
            {
                id: 'about',
                hash: '#about'
            },
            {
                id: 'contacts',
                hash: '#contacts'
            }
        ];


        const sectionElements = sections
            .map(function (item) {

                const element =
                    document.getElementById(item.id);

                if (!element) {
                    return null;
                }

                return {
                    element: element,
                    hash: item.hash
                };

            })
            .filter(Boolean);


        /* =========================================
           UPDATE ACTIVE MENU
        ========================================= */

        function updateMenu() {

            const header =
                document.querySelector('.site-header');


            const headerHeight =
                header ? header.offsetHeight : 76;


            /*
             * Точка визначення активної секції.
             *
             * Вона знаходиться трохи нижче header.
             */

            const currentPosition =
                window.scrollY + headerHeight + 80;


            let activeSection = null;


            sectionElements.forEach(function (item) {

                const top =
                    item.element.getBoundingClientRect().top
                    + window.scrollY;


                if (currentPosition >= top) {

                    activeSection = item;

                }

            });


            /*
             * Якщо ще на самому верху —
             * активна Головна.
             */

            if (!activeSection) {

                activateHome();

                return;
            }


            /*
             * Активуємо секцію.
             */

            activateHash(activeSection.hash);
        }


        /* =========================================
           SCROLL
        ========================================= */

        let ticking = false;

        window.addEventListener('scroll', function () {

            if (!ticking) {

                window.requestAnimationFrame(function () {

                    updateMenu();

                    ticking = false;

                });

                ticking = true;
            }

        });


        /* =========================================
           CLICK MENU
        ========================================= */

        links.forEach(function (link) {

            link.addEventListener('click', function () {

                const href =
                    link.getAttribute('href');

                if (!href) {
                    return;
                }


                if (href.endsWith('#services')) {
                    activateHash('#services');
                }

                else if (href.endsWith('#about')) {
                    activateHash('#about');
                }

                else if (href.endsWith('#contacts')) {
                    activateHash('#contacts');
                }

                else if (
                    href === '{{ route('home') }}' ||
                    href === '/'
                ) {
                    activateHome();
                }

            });

        });


        /* =========================================
           INITIAL
        ========================================= */

        updateMenu();

    });
</script>

</body>

</html>
