export function showBookingSuccessModal(
    booking,
    formatPrice
) {
    const modal =
        document.getElementById(
            'booking-success-modal'
        );

    if (!modal) {
        console.error(
            'Не знайдено #booking-success-modal'
        );

        return;
    }

    const dateElement =
        document.getElementById(
            'success-date'
        );

    const timeElement =
        document.getElementById(
            'success-time'
        );

    const serviceElement =
        document.getElementById(
            'success-service'
        );

    const masterElement =
        document.getElementById(
            'success-master'
        );

    const priceElement =
        document.getElementById(
            'success-price'
        );

    if (dateElement) {
        dateElement.textContent =
            booking.date ?? '—';
    }

    if (timeElement) {
        timeElement.textContent =
            `${booking.start}–${booking.end}`;
    }

    if (serviceElement) {
        serviceElement.textContent =
            booking.service ?? '—';
    }

    if (masterElement) {
        masterElement.textContent =
            booking.master ?? '—';
    }

    if (priceElement) {
        priceElement.textContent =
            `${formatPrice(
                booking.total_price
            )} грн`;
    }

    /*
    |--------------------------------------------------------------------------
    | Доплата за позаробочий час
    |--------------------------------------------------------------------------
    */

    const overtimeRow =
        document.getElementById(
            'success-overtime-row'
        );

    const overtimeValue =
        document.getElementById(
            'success-overtime'
        );

    if (
        booking.is_overtime &&
        Number(booking.overtime_fee) > 0
    ) {
        if (overtimeRow) {
            overtimeRow.hidden = false;
        }

        if (overtimeValue) {
            overtimeValue.textContent =
                `+${formatPrice(
                    booking.overtime_fee
                )} грн`;
        }
    } else {
        if (overtimeRow) {
            overtimeRow.hidden = true;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Відкриваємо модальне вікно
    |--------------------------------------------------------------------------
    */

    modal.hidden = false;

    document.body.style.overflow =
        'hidden';

    launchBookingEmojis();

    /*
    |--------------------------------------------------------------------------
    | Закриття
    |--------------------------------------------------------------------------
    */

    function closeModal() {
        modal.hidden = true;

        document.body.style.overflow =
            '';

        window.location.reload();
    }

    /*
    |--------------------------------------------------------------------------
    | Кнопка "Готово"
    |--------------------------------------------------------------------------
    */

    const closeButton =
        document.getElementById(
            'booking-success-close'
        );

    if (closeButton) {
        closeButton.onclick =
            function () {

                closeButton.disabled = true;

                closeButton.textContent =
                    'Дякуємо! 💖';

                closeButton.classList.add(
                    'booking-success-modal__button--done'
                );

                launchDoneReaction(
                    closeButton
                );

                setTimeout(() => {
                    closeModal();
                }, 700);
            };
    }

    /*
    |--------------------------------------------------------------------------
    | Хрестик ×
    |--------------------------------------------------------------------------
    */

    const xButton =
        document.getElementById(
            'booking-success-x'
        );

    if (xButton) {
        xButton.onclick =
            function () {
                closeModal();
            };
    }

    /*
    |--------------------------------------------------------------------------
    | Клік по затемненому фону
    |--------------------------------------------------------------------------
    */

    const backdrop =
        modal.querySelector(
            '.booking-success-modal__backdrop'
        );

    if (backdrop) {
        backdrop.onclick =
            function () {
                closeModal();
            };
    }

    /*
    |--------------------------------------------------------------------------
    | Escape
    |--------------------------------------------------------------------------
    */

    document.onkeydown =
        function (event) {
            if (
                event.key === 'Escape' &&
                !modal.hidden
            ) {
                closeModal();
            }
        };


}

function launchBookingEmojis() {
    const emojis = ['💅', '✨', '🌸', '💖', '✨', '💅'];

    emojis.forEach((emoji, index) => {
        const element =
            document.createElement('div');

        element.className =
            'booking-success-emoji';

        element.textContent =
            emoji;

        element.style.left =
            `${15 + Math.random() * 70}%`;

        element.style.animationDelay =
            `${index * 0.12}s`;

        element.style.fontSize =
            `${28 + Math.random() * 18}px`;

        document.body.appendChild(
            element
        );

        setTimeout(() => {
            element.remove();
        }, 3000);
    });
}

function launchDoneReaction(button) {
    const emojis = ['💖', '✨', '💅', '✨'];

    const rect =
        button.getBoundingClientRect();

    emojis.forEach((emoji, index) => {
        const element =
            document.createElement('div');

        element.className =
            'booking-done-emoji';

        element.textContent =
            emoji;

        element.style.left =
            `${rect.left + rect.width / 2}px`;

        element.style.top =
            `${rect.top + rect.height / 2}px`;

        element.style.setProperty(
            '--x',
            `${(Math.random() - 0.5) * 120}px`
        );

        element.style.animationDelay =
            `${index * 0.08}s`;

        document.body.appendChild(
            element
        );

        setTimeout(() => {
            element.remove();
        }, 1200);
    });
}
