@extends('layouts.app')

@section('title', 'Онлайн-запис')

@section('content')

    <div class="booking-page">

        <div class="booking-container">

            <h1>Онлайн-запис</h1>

            {{-- Послуга --}}
            <div class="form-group">

                <label for="service">
                    Послуга
                </label>

                <select id="service">

                    <option value="">
                        Оберіть послугу
                    </option>

                    @foreach($services as $service)

                        <option value="{{ $service->id }}">
                            {{ $service->name }}
                            — {{ $service->duration }} хв
                        </option>

                    @endforeach

                </select>

            </div>


            {{-- Майстер --}}
            <div class="form-group">

                <label for="master">
                    Майстер
                </label>

                <select id="master" disabled>

                    <option value="">
                        Спочатку оберіть послугу
                    </option>

                </select>

            </div>


            {{-- Дата --}}
            <div class="form-group">

                <label for="date">
                    Дата
                </label>

                <input
                    type="date"
                    id="date"
                    disabled
                >

            </div>


            {{-- Вільний час --}}
            <div class="form-group">

                <label>
                    Вільний час
                </label>
                @if($settings?->allow_overtime_booking)
                    <div class="overtime-notice">
                        <strong>Запис поза робочим часом доступний</strong>

                        <span>
                            Для таких годин діє доплата
                            +{{ number_format($settings->overtime_fee, 0, '.', ' ') }} грн.
                        </span>
                    </div>
                @endif

                <div id="times">

                    <div class="empty-message">
                        Спочатку оберіть послугу,
                        майстра та дату.
                    </div>

                </div>

            </div>


            {{-- Дані клієнта --}}
            <div
                id="client-data"
                style="display:none;"
            >

                <div class="form-group">

                    <label for="client_name">
                        Ваше ім'я
                    </label>

                    <input
                        type="text"
                        id="client_name"
                        placeholder="Введіть ваше ім'я"
                    >

                </div>


                <div class="form-group">
                    <label for="client_phone">
                        Телефон
                    </label>

                    <input
                        type="tel"
                        id="client_phone"
                        name="client_phone"
                        value="{{ old('client_phone') }}"
                        placeholder="+38 (067) 123-45-67"
                        inputmode="numeric"
                        autocomplete="tel"
                        maxlength="19"
                    >
                </div>



                <div class="form-group">

                    <label for="client_comment">
                        Коментар
                    </label>

                    <textarea
                        id="client_comment"
                        rows="4"
                        placeholder="За бажанням"
                    ></textarea>

                </div>


                <button
                    type="button"
                    id="submit-booking"
                    disabled
                >
                    Записатися
                </button>

            </div>

        </div>

    </div>


    {{-- Налаштування для booking.js --}}
    <div
        id="booking-config"

        data-masters-url="/booking/masters"

        data-free-times-url="{{ route('booking.free-times') }}"

        data-store-url="{{ route('booking.store') }}"

        data-csrf="{{ csrf_token() }}"

        data-advance-days="{{ (int) ($settings?->booking_advance_days ?? 7) }}"
    ></div>

    <div
        id="booking-success-modal"
        class="booking-success-modal"
        hidden
    >
        <div class="booking-success-modal__backdrop"></div>

        <div
            class="booking-success-modal__dialog"
            role="dialog"
            aria-modal="true"
        >
            <button
                type="button"
                id="booking-success-x"
                class="booking-success-modal__close"
                aria-label="Закрити"
            >
                ×
            </button>

            <div class="booking-success-modal__icon">
                ✓
            </div>

            <h2 class="booking-success-modal__title">
                Запис успішно створено
            </h2>

            <p class="booking-success-modal__subtitle">
                Дякуємо за запис у салон «Ейфорія»
            </p>

            <div class="booking-success-modal__details">

                <div>
                    <span>Дата</span>
                    <strong id="success-date">—</strong>
                </div>

                <div>
                    <span>Час</span>
                    <strong id="success-time">—</strong>
                </div>

                <div>
                    <span>Послуга</span>
                    <strong id="success-service">—</strong>
                </div>

                <div>
                    <span>Майстер</span>
                    <strong id="success-master">—</strong>
                </div>

                <div>
                    <span>Сума</span>
                    <strong id="success-price">—</strong>
                </div>

                <div
                    id="success-overtime-row"
                    hidden
                >
                <span>
                    Доплата за позаробочий час
                </span>

                    <strong id="success-overtime">
                        —
                    </strong>
                </div>

            </div>

            <div class="booking-success-modal__message">
                Чекаємо на вас 💅
            </div>

            <div class="booking-success-modal__actions">

                <button
                    type="button"
                    id="booking-success-close"
                    class="booking-success-modal__button booking-success-modal__button--primary"
                >
                    Готово
                </button>

            </div>
        </div>
    </div>

    @vite('resources/js/booking.js')

@endsection


