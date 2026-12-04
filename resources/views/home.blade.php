@extends('layouts.app')

@section(
    'title',
    'Манікюр та педикюр у Бориславі — Ейфорія'
)

@section(
    'description',
    'Салон краси «Ейфорія» у Бориславі — професійний манікюр та педикюр, догляд за нігтями та зручний онлайн-запис.'
)

@section('content')

    {{-- =========================================
         HERO
    ========================================= --}}

    <section class="hero">

        <div class="hero__container">

            <div class="hero__content">

            <span class="hero__eyebrow">
                Манікюр • Педикюр • Догляд
            </span>

                <h1>
                    Краса, яка починається
                    з турботи про себе
                </h1>

                <p>
                    Професійний манікюр та педикюр
                    у затишній атмосфері.
                    Оберіть процедуру та запишіться
                    онлайн у зручний для вас час.
                </p>

                <div class="hero__actions">

                    <a
                        href="{{ route('bookings.create') }}"
                        class="btn btn-primary"
                    >
                        Записатися онлайн
                    </a>

                    <a
                        href="#services"
                        class="btn btn-outline"
                    >
                        Наші послуги
                    </a>

                </div>

            </div>


            <div class="hero__visual">

                <div class="hero__card">

                <span>
                    ✦
                </span>

                    <strong>
                        Ваш час для себе
                    </strong>

                    <small>
                        Професійний догляд
                    </small>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
         SERVICES
    ========================================= --}}

    <section
        class="services-section"
        id="services"
    >

        <div class="section-container">

            <div class="section-heading">

            <span class="section-eyebrow">
                Наші послуги
            </span>

                <h2>
                    Оберіть свою процедуру
                </h2>

                <p>
                    Ми подбали про те, щоб ви могли
                    знайти процедуру саме для себе.
                </p>

            </div>


            <div class="services-grid">

                @forelse($services as $service)

                    <article class="service-card">

                        <div class="service-card__icon">
                            {{ $service->icon ?: '✦' }}
                        </div>

                        <h3>
                            {{ $service->name }}
                        </h3>

                        @if($service->description)

                            <p>
                                {{ $service->description }}
                            </p>

                        @endif

                        <div class="service-card__bottom">

                            <span>
                                {{ $service->duration }} хв
                            </span>

                            <strong>
                                {{ number_format($service->price, 0, ',', ' ') }}
                                ₴
                            </strong>

                        </div>

                    </article>

                @empty

                    <p>
                        Послуги поки що не додані.
                    </p>

                @endforelse

            </div>

        </div>

    </section>


    {{-- =========================================
         ADVANTAGES
    ========================================= --}}

    <section class="advantages-section">

        <div class="section-container">

            <div class="section-heading">

            <span class="section-eyebrow">
                Чому ми
            </span>

                <h2>
                    Турбота в кожній деталі
                </h2>

            </div>


            <div class="advantages-grid">

                <div class="advantage">

                    <div class="advantage__icon">
                        ♡
                    </div>

                    <h3>
                        Індивідуальний підхід
                    </h3>

                    <p>
                        Підбираємо процедуру відповідно
                        до ваших побажань.
                    </p>

                </div>


                <div class="advantage">

                    <div class="advantage__icon">
                        ✦
                    </div>

                    <h3>
                        Професійні майстри
                    </h3>

                    <p>
                        Досвідчені спеціалісти,
                        які люблять свою справу.
                    </p>

                </div>


                <div class="advantage">

                    <div class="advantage__icon">
                        ◇
                    </div>

                    <h3>
                        Комфортна атмосфера
                    </h3>

                    <p>
                        Затишний простір, де можна
                        відпочити та присвятити час собі.
                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================
         CTA
    ========================================= --}}

    <section class="cta-section">

        <div class="cta-container">

            <div>

            <span class="section-eyebrow">
                Онлайн-запис
            </span>

                <h2>
                    Оберіть зручний час
                    для себе
                </h2>

                <p>
                    Запишіться онлайн за кілька хвилин.
                </p>

            </div>


            <a
                href="{{ route('bookings.create') }}"
                class="btn btn-light"
            >
                Записатися
            </a>

        </div>

    </section>

@endsection
