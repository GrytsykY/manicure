@extends('layouts.app')

@section('title', 'Наші майстри — Ейфорія')

@section('content')

    <section class="services-section">

        <div class="section-container">

            {{-- Заголовок --}}
            <div class="section-heading">

            <span class="section-eyebrow">
                Наша команда
            </span>

                <h1>
                    Наші майстри
                </h1>

                <p>
                    Професійні майстри, які допоможуть
                    створити красивий та акуратний результат.
                </p>

            </div>


            {{-- Майстри --}}
            <div class="services-grid">

                @forelse($masters as $master)

                    <article class="service-card">

                        {{-- Фото майстра --}}
                        <div class="mb-5 overflow-hidden rounded-2xl">

                            @if($master->photo)

                                <img
                                    src="{{ asset('storage/' . $master->photo) }}"
                                    alt="{{ $master->name }}"
                                    class="h-64 w-full object-cover transition duration-500 hover:scale-105"
                                    loading="lazy"
                                >

                            @else

                                <div
                                    class="flex h-64 w-full items-center justify-center
                                       bg-gradient-to-br from-indigo-50 to-purple-50"
                                >
                                <span class="text-6xl text-indigo-300">
                                    ♡
                                </span>
                                </div>

                            @endif

                        </div>


                        {{-- Ім'я --}}
                        <h3>
                            {{ $master->name }}
                        </h3>


                        {{-- Опис --}}
                        @if($master->description)

                            <p>
                                {{ $master->description }}
                            </p>

                        @else

                            <p>
                                Майстер манікюру та педикюру.
                            </p>

                        @endif


                        {{-- Кнопка --}}
                        <div class="mt-5">

                            <a
                                href="{{ route('bookings.create', ['master_id' => $master->id]) }}"
                                class="btn btn-primary"
                            >
                                Записатися
                            </a>

                        </div>

                    </article>

                @empty

                    <div class="empty-message">
                        Майстрів поки немає.
                    </div>

                @endforelse

            </div>

        </div>

    </section>


@endsection
