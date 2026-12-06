<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\User;
use App\Notifications\NewBookingNotification;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Repositories\Interfaces\MasterRepositoryInterface;
use App\Repositories\Interfaces\ServiceRepositoryInterface;
use App\Repositories\Interfaces\SettingRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingCreationService
{
    public function __construct(
        protected BookingRepositoryInterface $bookings,
        protected BookingService             $bookingService,
        protected BookingNotificationService $notificationService,
        protected MasterRepositoryInterface $masterRepository,
        protected SettingRepositoryInterface $settingRepository,
        protected ServiceRepositoryInterface $serviceRepository,
    )
    {
    }

    /*
    |--------------------------------------------------------------------------
    | Створення запису з клієнтської частини
    |--------------------------------------------------------------------------
    */


    public function createFromClient(array $data): Booking
    {
        $settings = $this->settingRepository->get();

        $advanceDays = (int) ($settings?->booking_advance_days ?? 7);

        $bookingDate = Carbon::parse($data['date'])->startOfDay();

        $today = Carbon::today();
        $maxDate = $today->copy()->addDays($advanceDays);

        if ($bookingDate->lt($today) || $bookingDate->gt($maxDate)) {
            throw ValidationException::withMessages([
                'date' => "Онлайн-запис доступний лише на {$advanceDays} днів наперед.",
            ]);
        }

        $booking = $this->createBooking([
            'master_id' => $data['master_id'],
            'service_id' => $data['service_id'],
            'date' => $data['date'],
            'start' => $data['start'],
            'client_name' => $data['client_name'],
            'client_phone' => $data['client_phone'],
            'client_email' => null,
            'comment' => $data['client_comment'] ?? null,
        ]);

        $this->notifyAdminAboutNewBooking($booking);

        return $booking;
    }


    /*
    |--------------------------------------------------------------------------
    | Створення запису з адмін-панелі
    |--------------------------------------------------------------------------
    */

    public function createFromAdmin(array $data): Booking
    {
        return $this->createBooking([
            'master_id' => $data['master_id'],
            'service_id' => $data['service_id'],

            'date' => $data['appointment_date'],
            'start' => $data['appointment_start'],

            'client_name' => $data['client_name'],
            'client_phone' => $data['client_phone'],

            'client_email' => $data['client_email'] ?? null,

            'comment' => $data['comment'] ?? null,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Спільна логіка створення запису
    |--------------------------------------------------------------------------
    */

    private function createBooking(array $data): Booking
    {
        /*
        |--------------------------------------------------------------------------
        | Майстер
        |--------------------------------------------------------------------------
        */

        $master = $this->masterRepository
            ->findActiveOrFail(
                (int) $data['master_id']
            );

        /*
        |--------------------------------------------------------------------------
        | Послуга
        |--------------------------------------------------------------------------
        */

        $service = $this->serviceRepository
            ->findActiveOrFail(
                (int) $data['service_id']
            );

        $settings = $this->settingRepository->get();

        if (
            $settings?->only_90_minute_services &&
            (int) $service->duration !== 90
        ) {
            throw ValidationException::withMessages([
                'service_id' => 'Зараз дозволені тільки послуги тривалістю 90 хвилин.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Перевіряємо, чи майстер виконує послугу
        |--------------------------------------------------------------------------
        */

        if (
            !$this->masterRepository
                ->performsService(
                    $master,
                    $service->id
                )
        ) {
            throw ValidationException::withMessages([
                'service_id' =>
                    'Цей майстер не виконує вибрану послугу.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Розрахунок часу завершення
        |--------------------------------------------------------------------------
        */

        $start = Carbon::createFromFormat(
            'H:i',
            $data['start']
        );

        $end = $start
            ->copy()
            ->addMinutes(
                $service->duration
            );

        $appointmentStart =
            $start->format('H:i');

        $appointmentEnd =
            $end->format('H:i');

        /*
        |--------------------------------------------------------------------------
        | Перевіряємо актуальний доступний слот
        |--------------------------------------------------------------------------
        */

        $freeTimes =
            $this->bookingService
                ->getFreeTimes(
                    $master,
                    $service,
                    $data['date']
                );

        $selectedSlot =
            $freeTimes->first(
                fn (array $time) =>
                    $time['start']
                    === $appointmentStart
                    && $time['end']
                    === $appointmentEnd
            );

        if (!$selectedSlot) {
            throw ValidationException::withMessages([
                'start' =>
                    'Цей час уже недоступний. Будь ласка, виберіть інший.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Додаткова перевірка конфлікту
        |--------------------------------------------------------------------------
        */

        if (
            $this->bookings
                ->hasConflict(
                    $master->id,
                    $data['date'],
                    $appointmentStart,
                    $appointmentEnd
                )
        ) {
            throw ValidationException::withMessages([
                'start' =>
                    'Цей час щойно зайняли. Будь ласка, виберіть інший.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Налаштування салону
        |--------------------------------------------------------------------------
        */

//        $settings =
//            $this->settingRepository
//                ->get();

        /*
        |--------------------------------------------------------------------------
        | Розрахунок вартості
        |--------------------------------------------------------------------------
        */

        $servicePrice =
            (float) $service->price;

        $isOvertime =
            !empty(
            $selectedSlot['is_overtime']
            );

        $overtimeFee = 0;

        if (
            ($settings?->allow_overtime_booking ?? false)
            && $isOvertime
        ) {
            $overtimeFee =
                (float) (
                    $settings?->overtime_fee
                    ?? 0
                );
        }

        $totalPrice =
            $servicePrice
            + $overtimeFee;

        /*
        |--------------------------------------------------------------------------
        | Створення запису
        |--------------------------------------------------------------------------
        */

        $booking = DB::transaction(
            function () use (
                $data,
                $master,
                $service,
                $appointmentStart,
                $appointmentEnd,
                $servicePrice,
                $overtimeFee,
                $totalPrice,
                $isOvertime
            ) {
                return $this->bookings
                    ->create([
                        'master_id' =>
                            $master->id,

                        'service_id' =>
                            $service->id,

                        'service_price' =>
                            $servicePrice,

                        'overtime_fee' =>
                            $overtimeFee,

                        'total_price' =>
                            $totalPrice,

                        'is_overtime' =>
                            $isOvertime,

                        'client_name' =>
                            $data['client_name'],

                        'client_phone' =>
                            $data['client_phone'],

                        'client_email' =>
                            $data['client_email'],

                        'appointment_date' =>
                            $data['date'],

                        'appointment_start' =>
                            $appointmentStart,

                        'appointment_end' =>
                            $appointmentEnd,

                        'status' =>
                            'confirmed',

                        'comment' =>
                            $data['comment'],
                    ]);
            }
        );

        $booking->load([
            'master',
            'service',
        ]);

        $this->notificationService
            ->sendCreatedSms($booking);

        return $booking;
    }

    private function notifyAdminAboutNewBooking(Booking $booking): void
    {
//        $admin = User::query()->first();
        $admin = User::query()->find(2);

        if (!$admin) {
            return;
        }

        $admin->notify(
            new NewBookingNotification($booking)
        );
    }
}
