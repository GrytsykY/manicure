import {
    showBookingSuccessModal
} from './booking-success';

document.addEventListener('DOMContentLoaded', function () {

    console.log('BOOKING.JS ЗАПУСТИВСЯ');

    const config =
        document.getElementById('booking-config');

    if (!config) {
        return;
    }

    const serviceSelect =
        document.getElementById('service');

    const masterSelect =
        document.getElementById('master');

    const dateInput =
        document.getElementById('date');

    const timesContainer =
        document.getElementById('times');

    const clientData =
        document.getElementById('client-data');

    const submitButton =
        document.getElementById('submit-booking');

    let selectedTime = null;


    /*
    |--------------------------------------------------------------------------
    | Маска телефону
    |--------------------------------------------------------------------------
    */

    const phoneInput =
        document.getElementById('client_phone');

    if (phoneInput) {

        let phoneDigits = '';

        function formatPhone(digits) {

            if (!digits) {
                return '';
            }

            let result = '+38';

            if (digits.length >= 1) {
                result +=
                    ' (' + digits.substring(0, 3);
            }

            if (digits.length >= 3) {
                result += ')';
            }

            if (digits.length >= 4) {
                result +=
                    ' ' + digits.substring(3, 6);
            }

            if (digits.length >= 7) {
                result +=
                    '-' + digits.substring(6, 8);
            }

            if (digits.length >= 9) {
                result +=
                    '-' + digits.substring(8, 10);
            }

            return result;
        }


        function normalizePhone(value) {

            let digits =
                value.replace(/\D/g, '');

            if (
                digits.startsWith('380') &&
                digits.length > 10
            ) {
                digits = digits.substring(2);
            } else if (
                digits.startsWith('38') &&
                digits.length > 10
            ) {
                digits = digits.substring(2);
            }

            return digits.substring(0, 10);
        }


        phoneInput.addEventListener(
            'keydown',
            function (event) {

                if (event.key === 'Backspace') {

                    event.preventDefault();

                    phoneDigits =
                        phoneDigits.slice(0, -1);

                    this.value =
                        formatPhone(phoneDigits);

                    this.setSelectionRange(
                        this.value.length,
                        this.value.length
                    );

                    return;
                }


                if (event.key === 'Delete') {

                    event.preventDefault();

                    phoneDigits =
                        phoneDigits.slice(0, -1);

                    this.value =
                        formatPhone(phoneDigits);

                    this.setSelectionRange(
                        this.value.length,
                        this.value.length
                    );

                    return;
                }


                if (
                    event.key === 'Tab' ||
                    event.key === 'ArrowLeft' ||
                    event.key === 'ArrowRight' ||
                    event.key === 'Home' ||
                    event.key === 'End'
                ) {
                    return;
                }


                if (!/^\d$/.test(event.key)) {

                    event.preventDefault();

                    return;
                }


                if (phoneDigits.length >= 10) {

                    event.preventDefault();

                    return;
                }


                event.preventDefault();

                phoneDigits += event.key;

                this.value =
                    formatPhone(phoneDigits);

                this.setSelectionRange(
                    this.value.length,
                    this.value.length
                );
            }
        );


        phoneInput.addEventListener(
            'paste',
            function (event) {

                event.preventDefault();

                const pasted =
                    event.clipboardData
                        .getData('text');

                phoneDigits =
                    normalizePhone(pasted);

                this.value =
                    formatPhone(phoneDigits);

                this.setSelectionRange(
                    this.value.length,
                    this.value.length
                );
            }
        );


        if (phoneInput.value) {

            phoneDigits =
                normalizePhone(
                    phoneInput.value
                );

            phoneInput.value =
                formatPhone(phoneDigits);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Мінімальна дата — сьогодні
    |--------------------------------------------------------------------------
    */

    function formatLocalDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    const today = new Date();
    const advanceDays = Math.max(
        0,
        Number(config.dataset.advanceDays || 7)
    );

    const maxDate = new Date(
        today.getFullYear(),
        today.getMonth(),
        today.getDate() + advanceDays
    );

    dateInput.min = formatLocalDate(today);
    dateInput.max = formatLocalDate(maxDate);

    /*
    |--------------------------------------------------------------------------
    | Допоміжні функції
    |--------------------------------------------------------------------------
    */

    function resetTime() {

        timesContainer.innerHTML = `
            <div class="empty-message">
                Спочатку оберіть послугу,
                майстра та дату.
            </div>
        `;

        clientData.style.display = 'none';

        selectedTime = null;

        submitButton.disabled = true;

        submitButton.textContent =
            'Записатися';
    }


    function resetMaster() {

        masterSelect.innerHTML = `
            <option value="">
                Спочатку оберіть послугу
            </option>
        `;

        masterSelect.disabled = true;
    }


    function resetDate() {

        dateInput.value = '';

        dateInput.disabled = true;
    }


    /*
    |--------------------------------------------------------------------------
    | Форматування ціни
    |--------------------------------------------------------------------------
    */

    function formatPrice(price) {

        return Number(price).toLocaleString(
            'uk-UA',
            {
                minimumFractionDigits: 0,
                maximumFractionDigits: 2
            }
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Ціна вибраного запису
    |--------------------------------------------------------------------------
    */

    function showSelectedPrice(time) {

        let priceBlock =
            document.getElementById(
                'selected-price'
            );

        if (!priceBlock) {

            priceBlock =
                document.createElement('div');

            priceBlock.id =
                'selected-price';

            priceBlock.className =
                'mt-4 rounded-xl border border-gray-200 bg-gray-50 p-4';

            clientData.insertBefore(
                priceBlock,
                clientData.firstChild
            );
        }


        const servicePrice =
            Number(
                time.service_price || 0
            );

        const overtimeFee =
            Number(
                time.overtime_fee || 0
            );

        const totalPrice =
            Number(
                time.price ||
                servicePrice + overtimeFee
            );


        if (time.is_overtime) {

            priceBlock.innerHTML = `
                <div class="flex items-center justify-between gap-4">

                    <span class="text-sm text-gray-600">
                        Ціна послуги
                    </span>

                    <span class="text-sm font-medium text-gray-900">
                        ${formatPrice(servicePrice)} грн
                    </span>

                </div>

                <div class="mt-2 flex items-center justify-between gap-4">

                    <span class="text-sm text-orange-600">
                        Доплата за позаробочий час
                    </span>

                    <span class="text-sm font-medium text-orange-600">
                        +${formatPrice(overtimeFee)} грн
                    </span>

                </div>

                <div class="
                    mt-3
                    border-t
                    border-gray-200
                    pt-3
                    flex
                    items-center
                    justify-between
                    gap-4
                ">

                    <span class="font-semibold text-gray-900">
                        До сплати
                    </span>

                    <span class="text-lg font-bold text-gray-900">
                        ${formatPrice(totalPrice)} грн
                    </span>

                </div>
            `;

        } else {

            priceBlock.innerHTML = `
                <div class="flex items-center justify-between gap-4">

                    <span class="font-semibold text-gray-900">
                        До сплати
                    </span>

                    <span class="text-lg font-bold text-gray-900">
                        ${formatPrice(totalPrice)} грн
                    </span>

                </div>
            `;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Завантаження майстрів
    |--------------------------------------------------------------------------
    */

    async function loadMasters(serviceId) {

        masterSelect.disabled = true;

        masterSelect.innerHTML = `
            <option value="">
                Завантаження майстрів...
            </option>
        `;

        resetDate();
        resetTime();


        if (!serviceId) {

            resetMaster();

            return;
        }


        try {

            const url =
                `${config.dataset.mastersUrl}/${serviceId}`;

            console.log(
                'Запит майстрів:',
                url
            );


            const response =
                await fetch(
                    url,
                    {
                        method: 'GET',

                        headers: {
                            'Accept':
                                'application/json',

                            'X-Requested-With':
                                'XMLHttpRequest'
                        }
                    }
                );


            const data =
                await response.json();


            if (!response.ok) {

                throw new Error(
                    data.message ||
                    'Не вдалося завантажити майстрів.'
                );
            }


            masterSelect.innerHTML = `
                <option value="">
                    Оберіть майстра
                </option>
            `;


            if (
                !data.masters ||
                data.masters.length === 0
            ) {

                masterSelect.innerHTML = `
                    <option value="">
                        Для цієї послуги немає майстрів
                    </option>
                `;

                masterSelect.disabled = true;

                return;
            }


            data.masters.forEach(
                master => {

                    const option =
                        document.createElement(
                            'option'
                        );

                    option.value =
                        master.id;

                    option.textContent =
                        master.name;

                    masterSelect.appendChild(
                        option
                    );
                }
            );


            masterSelect.disabled = false;

        } catch (error) {

            console.error(
                'Помилка завантаження майстрів:',
                error
            );


            masterSelect.innerHTML = `
                <option value="">
                    Помилка завантаження майстрів
                </option>
            `;

            masterSelect.disabled = true;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Вибір послуги
    |--------------------------------------------------------------------------
    */

    serviceSelect.addEventListener(
        'change',
        function () {

            loadMasters(
                this.value
            );
        }
    );


    /*
    |--------------------------------------------------------------------------
    | Вибір майстра
    |--------------------------------------------------------------------------
    */

    masterSelect.addEventListener(
        'change',
        function () {

            const masterId =
                this.value;

            dateInput.disabled =
                !masterId;

            dateInput.value = '';

            timesContainer.innerHTML = `
                <div class="empty-message">
                    ${
                masterId
                    ? 'Оберіть дату.'
                    : 'Спочатку оберіть майстра.'
            }
                </div>
            `;

            clientData.style.display =
                'none';

            selectedTime = null;

            submitButton.disabled =
                true;

            submitButton.textContent =
                'Записатися';
        }
    );


/*
|--------------------------------------------------------------------------
| ЧАСТИНА 2 ПРОДОВЖУЄТЬСЯ ЗВІДСИ
|--------------------------------------------------------------------------
*/
    /*
    |--------------------------------------------------------------------------
    | Вибір дати
    |--------------------------------------------------------------------------
    */

    dateInput.addEventListener(
        'change',
        async function () {

            const serviceId =
                serviceSelect.value;

            const masterId =
                masterSelect.value;

            const date =
                this.value;

            if (
                !serviceId ||
                !masterId ||
                !date
            ) {
                resetTime();
                return;
            }


            timesContainer.innerHTML = `
            <div class="empty-message">
                Завантаження вільного часу...
            </div>
        `;

            clientData.style.display =
                'none';

            selectedTime = null;

            submitButton.disabled =
                true;

            submitButton.textContent =
                'Записатися';


            try {

                const params =
                    new URLSearchParams({
                        master_id:
                        masterId,

                        service_id:
                        serviceId,

                        date:
                        date
                    });


                const url =
                    `${config.dataset.freeTimesUrl}?${params.toString()}`;


                const response =
                    await fetch(
                        url,
                        {
                            headers: {
                                'Accept':
                                    'application/json',

                                'X-Requested-With':
                                    'XMLHttpRequest'
                            }
                        }
                    );


                const data =
                    await response.json();


                if (!response.ok) {

                    throw new Error(
                        data.message ||
                        'Не вдалося завантажити вільний час.'
                    );
                }


                timesContainer.innerHTML =
                    '';


                if (
                    !data.times ||
                    data.times.length === 0
                ) {

                    timesContainer.innerHTML = `
                    <div class="empty-message">
                        На цю дату немає
                        вільного часу.
                    </div>
                `;

                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | Створення кнопок часу
                |--------------------------------------------------------------------------
                */

                data.times.forEach(
                    time => {

                        const button =
                            document.createElement(
                                'button'
                            );

                        button.type =
                            'button';

                        button.className =
                            'time-slot';


                        button.dataset.start =
                            time.start;

                        button.dataset.end =
                            time.end;

                        button.dataset.price =
                            time.price;

                        button.dataset.servicePrice =
                            time.service_price;

                        button.dataset.overtimeFee =
                            time.overtime_fee;

                        button.dataset.isOvertime =
                            time.is_overtime
                                ? '1'
                                : '0';


                        if (!time.is_overtime) {

                            button.innerHTML = `
                            <span>
                                ${time.start} – ${time.end}
                            </span>

                            <span class="time-slot__price">
                                ${formatPrice(time.price)} грн
                            </span>
                        `;

                        } else {

                            button.classList.add(
                                'time-slot--overtime'
                            );

                            button.innerHTML = `
                            <span>
                                ${time.start} – ${time.end}
                            </span>

                            <span class="time-slot__price">
                                ${formatPrice(time.price)} грн
                            </span>

                            <small class="time-slot__overtime">
                                +${formatPrice(time.overtime_fee)} грн
                            </small>
                        `;
                        }


                        /*
                        |--------------------------------------------------------------------------
                        | Вибір часу
                        |--------------------------------------------------------------------------
                        */

                        button.addEventListener(
                            'click',
                            function () {

                                document
                                    .querySelectorAll(
                                        '#times .time-slot'
                                    )
                                    .forEach(
                                        btn => {

                                            btn.classList.remove(
                                                'selected'
                                            );
                                        }
                                    );


                                this.classList.add(
                                    'selected'
                                );


                                selectedTime = {
                                    start:
                                    this.dataset.start,

                                    end:
                                    this.dataset.end,

                                    price:
                                        Number(
                                            this.dataset.price
                                        ),

                                    service_price:
                                        Number(
                                            this.dataset.servicePrice
                                        ),

                                    overtime_fee:
                                        Number(
                                            this.dataset.overtimeFee
                                        ),

                                    is_overtime:
                                        this.dataset.isOvertime === '1'
                                };


                                showSelectedPrice(
                                    selectedTime
                                );


                                clientData.style.display =
                                    'block';

                                submitButton.disabled =
                                    false;
                            }
                        );


                        timesContainer.appendChild(
                            button
                        );
                    }
                );

            } catch (error) {

                console.error(
                    'Помилка завантаження часу:',
                    error
                );


                timesContainer.innerHTML = `
                <div class="empty-message">
                    ${
                    error.message ||
                    'Помилка завантаження часу.'
                }
                </div>
            `;
            }
        }
    );


    /*
    |--------------------------------------------------------------------------
    | Створення запису
    |--------------------------------------------------------------------------
    */

    submitButton.addEventListener(
        'click',
        async function () {

            if (!selectedTime) {

                alert(
                    'Оберіть час.'
                );

                return;
            }


            const clientName =
                document
                    .getElementById(
                        'client_name'
                    )
                    .value
                    .trim();


            const clientPhone =
                document
                    .getElementById(
                        'client_phone'
                    )
                    .value
                    .trim();


            const clientComment =
                document
                    .getElementById(
                        'client_comment'
                    )
                    .value
                    .trim();


            if (
                !clientName ||
                !clientPhone
            ) {

                alert(
                    'Вкажіть ім’я та телефон.'
                );

                return;
            }


            submitButton.disabled =
                true;

            submitButton.textContent =
                'Збереження...';


            try {

                const response =
                    await fetch(
                        config.dataset.storeUrl,
                        {
                            method:
                                'POST',

                            headers: {
                                'Content-Type':
                                    'application/json',

                                'Accept':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                config.dataset.csrf,

                                'X-Requested-With':
                                    'XMLHttpRequest'
                            },

                            body:
                                JSON.stringify({
                                    service_id:
                                    serviceSelect.value,

                                    master_id:
                                    masterSelect.value,

                                    date:
                                    dateInput.value,

                                    start:
                                    selectedTime.start,

                                    client_name:
                                    clientName,

                                    client_phone:
                                    clientPhone,

                                    client_comment:
                                    clientComment
                                })
                        }
                    );


                const data =
                    await response.json();


                if (!response.ok) {

                    if (data.errors) {

                        const firstError =
                            Object.values(
                                data.errors
                            )[0]?.[0];


                        throw new Error(
                            firstError ||
                            'Перевірте введені дані.'
                        );
                    }


                    throw new Error(
                        data.message ||
                        'Помилка створення запису.'
                    );
                }


                console.log(
                    'ВІДКРИВАЄМО НОВУ МОДАЛКУ',
                    data.booking
                );


                showBookingSuccessModal(
                    data.booking,
                    formatPrice
                );

            } catch (error) {

                console.error(
                    'Помилка створення запису:',
                    error
                );


                alert(
                    error.message ||
                    'Не вдалося створити запис.'
                );


                submitButton.disabled =
                    false;

                submitButton.textContent =
                    'Записатися';
            }
        }
    );

});
