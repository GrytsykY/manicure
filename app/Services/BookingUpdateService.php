<?php

namespace App\Services;

use App\Models\Booking;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Repositories\Interfaces\MasterRepositoryInterface;
use App\Repositories\Interfaces\ServiceRepositoryInterface;
use App\Repositories\Interfaces\SettingRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingUpdateService
{
    public function __construct(
        protected BookingRepositoryInterface $bookings,
        protected MasterRepositoryInterface $masters,
        protected ServiceRepositoryInterface $services,
        protected SettingRepositoryInterface $settings,
        protected BookingService $bookingService,
    ) {
    }

    public function update(
        Booking $booking,
        array $data
    ): Booking {
        $master = $this->masters->findActiveOrFail(
            (int) $data['master_id']
        );

        $service = $this->services->findActiveOrFail(
            (int) $data['service_id']
        );

        $settings = $this->settings->get();

        if (
            $settings?->only_90_minute_services &&
            (int) $service->duration !== 90
        ) {
            throw ValidationException::withMessages([
                'service_id' => 'Зараз дозволені тільки послуги тривалістю 90 хвилин.',
            ]);
        }

        if (
            !$this->masters->performsService(
                $master,
                $service->id
            )
        ) {
            throw ValidationException::withMessages([
                'service_id' =>
                    'Цей майстер не виконує вибрану послугу.',
            ]);
        }

        $start = Carbon::createFromFormat(
            'H:i',
            $data['appointment_start']
        );

        $end = $start
            ->copy()
            ->addMinutes($service->duration);

        $appointmentStart = $start->format('H:i');
        $appointmentEnd = $end->format('H:i');

        /*
        |--------------------------------------------------------------------------
        | Перевіряємо конфлікт з іншими записами
        |--------------------------------------------------------------------------
        */

        if (
            $this->bookings->hasConflict(
                $master->id,
                $data['appointment_date'],
                $appointmentStart,
                $appointmentEnd,
                $booking->id
            )
        ) {
            throw ValidationException::withMessages([
                'appointment_start' =>
                    'Майстер уже має інший запис на цей час.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Перевіряємо доступність слота за розкладом
        |--------------------------------------------------------------------------
        */

        $freeTimes = $this->bookingService->getFreeTimes(
            $master,
            $service,
            $data['appointment_date']
        );

        $selectedSlot = $freeTimes->first(
            fn (array $time) =>
                $time['start'] === $appointmentStart
                && $time['end'] === $appointmentEnd
        );

        /*
        | Якщо дата/час не змінювалися, поточний Booking може сам
        | блокувати слот у getFreeTimes(). Тому це врахуємо.
        */

        $sameSlot =
            $booking->master_id === $master->id
            && $booking->service_id === $service->id
            && $booking->appointment_date->format('Y-m-d')
            === $data['appointment_date']
            && $booking->appointment_start === $appointmentStart
            && $booking->appointment_end === $appointmentEnd;

        if (!$selectedSlot && !$sameSlot) {
            throw ValidationException::withMessages([
                'appointment_start' =>
                    'Цей час недоступний за розкладом майстра.',
            ]);
        }

        $isOvertime = !empty(
            $selectedSlot['is_overtime'] ?? $booking->is_overtime
        );

        $servicePrice = (float) $service->price;

        $overtimeFee = 0;

        if (
            ($settings?->allow_overtime_booking ?? false)
            && $isOvertime
        ) {
            $overtimeFee = (float) (
                $settings?->overtime_fee ?? 0
            );
        }

        $totalPrice =
            $servicePrice + $overtimeFee;

        return DB::transaction(
            function () use (
                $booking,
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
                return $this->bookings->update(
                    $booking,
                    [
                        'master_id' => $master->id,
                        'service_id' => $service->id,

                        'client_name' =>
                            $data['client_name'],

                        'client_phone' =>
                            $data['client_phone'],

                        'client_email' =>
                            $data['client_email'] ?? null,

                        'appointment_date' =>
                            $data['appointment_date'],

                        'appointment_start' =>
                            $appointmentStart,

                        'appointment_end' =>
                            $appointmentEnd,

                        'service_price' =>
                            $servicePrice,

                        'overtime_fee' =>
                            $overtimeFee,

                        'total_price' =>
                            $totalPrice,

                        'is_overtime' =>
                            $isOvertime,

                        'status' =>
                            $data['status'],

                        'comment' =>
                            $data['comment'] ?? null,
                    ]
                );
            }
        )->load([
            'master',
            'service',
        ]);
    }
}
