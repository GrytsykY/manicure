<?php

namespace App\Services;

use App\Models\Master;
use App\Models\Service;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Repositories\Interfaces\MasterScheduleRepositoryInterface;
use App\Repositories\Interfaces\SettingRepositoryInterface;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class BookingService
{
    public function __construct(
        protected BookingRepositoryInterface        $bookings,
        protected MasterScheduleRepositoryInterface $schedules,
        protected SettingRepositoryInterface        $settings,
    )
    {
    }

    /**
     * Отримати вільні часи майстра.
     */
    public function getFreeTimes(
        Master  $master,
        Service $service,
        string  $date
    ): Collection
    {
        $date = Carbon::parse($date);

        /*
         * Повний вихідний залишається вихідним.
         */
        if (
            $this->schedules->isDayOff(
                $master,
                $date
            )
        ) {
            return collect();
        }

        /*
         * Отримуємо графік майстра
         * на конкретну дату.
         */
        $schedule = $this->schedules->getScheduleForDate(
            $master,
            $date
        );

        /*
         * Якщо майстер цього дня
         * не працює — запис недоступний.
         */
        if (!$schedule) {
            return collect();
        }

        $bookings = $this->bookings
            ->getActiveForMasterAndDate(
                $master->id,
                $date->toDateString()
            );

        $settings = $this->settings->get();

        $allowOvertime =
            $settings?->allow_overtime_booking ?? false;

        /*
         * Якщо позаробочий запис вимкнений —
         * використовуємо тільки звичайний графік.
         */
        if (!$allowOvertime) {
            return $this->generateSlots(
                $date,
                $schedule['start_time'],
                $schedule['end_time'],
                $service->duration,
                $bookings,
                false
            );
        }

        /*
         * Отримуємо налаштований діапазон
         * позаробочого часу.
         */
        $overtimeStart =
            $settings?->overtime_start_time
            ?? '18:00';

        $overtimeEnd =
            $settings?->overtime_end_time
            ?? '21:00';

        $overtimeStart = Carbon::parse(
            $overtimeStart
        )->format('H:i');

        $overtimeEnd = Carbon::parse(
            $overtimeEnd
        )->format('H:i');

        /*
         * Визначаємо загальний діапазон.
         *
         * Наприклад:
         *
         * графік:       09:00 — 18:00
         * overtime:     18:00 — 21:00
         *
         * Отримуємо:
         *               09:00 — 21:00
         */
        $normalStart = Carbon::parse(
            $schedule['start_time']
        );

        $normalEnd = Carbon::parse(
            $schedule['end_time']
        );

        $extraStart = Carbon::parse(
            $overtimeStart
        );

        $extraEnd = Carbon::parse(
            $overtimeEnd
        );

        /*
         * Початок запису — найраніший
         * із двох періодів.
         */
        $bookingStart = $normalStart->lt($extraStart)
            ? $normalStart->format('H:i')
            : $extraStart->format('H:i');

        /*
         * Кінець запису — найпізніший
         * із двох періодів.
         */
        $bookingEnd = $normalEnd->gt($extraEnd)
            ? $normalEnd->format('H:i')
            : $extraEnd->format('H:i');

        return $this->generateSlots(
            $date,
            $bookingStart,
            $bookingEnd,
            $service->duration,
            $bookings,
            true,
            $schedule['start_time'],
            $schedule['end_time'],
            $overtimeStart,
            $overtimeEnd
        );
    }

    protected function generateSlots(
        CarbonInterface $date,
        string          $startTime,
        string          $endTime,
        int             $duration,
        Collection      $bookings,
        bool            $withOvertime = false,
        ?string         $normalStartTime = null,
        ?string         $normalEndTime = null,
        ?string         $overtimeStartTime = null,
        ?string         $overtimeEndTime = null
    ): Collection
    {
        $dateString = $date->toDateString();

        $slots = collect();

        $settings = $this->settings->get();

        $slotStep = (
            $settings?->only_90_minute_services
            && $duration === 90
        ) ? 90 : 30;

        $makeTime = function (string $time) use ($dateString) {
            return Carbon::parse($dateString . ' ' . $time);
        };

        /*
        |--------------------------------------------------------------------------
        | Межі всього доступного дня
        |--------------------------------------------------------------------------
        */

        $normalStart = $normalStartTime
            ? $makeTime($normalStartTime)
            : $makeTime($startTime);

        $normalEnd = $normalEndTime
            ? $makeTime($normalEndTime)
            : $makeTime($endTime);

        /*
        | Якщо overtime дозволений:
        |
        | 07:00 ---------------------------- 23:00
        |        09:00 ------------ 17:00
        |          звичайний робочий час
        |
        | Генеруємо слоти по ВСЬОМУ доступному діапазону.
        */

        if (
            $withOvertime &&
            $overtimeStartTime &&
            $overtimeEndTime
        ) {
            $dayStart = $makeTime($overtimeStartTime);
            $dayEnd = $makeTime($overtimeEndTime);
        } else {
            $dayStart = $makeTime($startTime);
            $dayEnd = $makeTime($endTime);
        }

        /*
        |--------------------------------------------------------------------------
        | Захист від неправильних налаштувань
        |--------------------------------------------------------------------------
        */

        if ($dayStart->gte($dayEnd)) {
            return collect();
        }

        /*
        |--------------------------------------------------------------------------
        | Існуючі записи
        |--------------------------------------------------------------------------
        */

        $busyPeriods = $bookings
            ->map(function ($booking) use ($dateString) {
                return [
                    'start' => Carbon::parse(
                        $dateString . ' ' . $booking->appointment_start
                    ),

                    'end' => Carbon::parse(
                        $dateString . ' ' . $booking->appointment_end
                    ),
                ];
            })
            ->filter(function ($busy) use ($dayStart, $dayEnd) {
                return
                    $busy['end']->gt($dayStart) &&
                    $busy['start']->lt($dayEnd);
            })
            ->sortBy(fn($busy) => $busy['start']->timestamp)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Формуємо вільні блоки по ВСЬОМУ дню
        |--------------------------------------------------------------------------
        |
        | Важливо:
        |
        | overtime і normal більше не розривають вільний блок.
        |
        | Тому слот:
        |
        | 08:30–10:00
        |
        | може нормально пройти через межу 09:00.
        |--------------------------------------------------------------------------
        */

        $freeBlocks = collect();

        $cursor = $dayStart->copy();

        foreach ($busyPeriods as $busy) {
            $busyStart = $busy['start']->copy();
            $busyEnd = $busy['end']->copy();

            if ($busyStart->lt($dayStart)) {
                $busyStart = $dayStart->copy();
            }

            if ($busyEnd->gt($dayEnd)) {
                $busyEnd = $dayEnd->copy();
            }

            if ($busyStart->gt($cursor)) {
                $freeBlocks->push([
                    'start' => $cursor->copy(),
                    'end' => $busyStart->copy(),
                ]);
            }

            if ($busyEnd->gt($cursor)) {
                $cursor = $busyEnd->copy();
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Блок після останнього запису
        |--------------------------------------------------------------------------
        */

        if ($cursor->lt($dayEnd)) {
            $freeBlocks->push([
                'start' => $cursor->copy(),
                'end' => $dayEnd->copy(),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Генеруємо слоти
        |--------------------------------------------------------------------------
        */

        foreach ($freeBlocks as $block) {

            $blockStart = $this->alignUpToHalfHour(
                $block['start']->copy()
            );

            $blockEnd = $block['end']->copy();

            $slotStart = $blockStart->copy();

            while (true) {

                $slotEnd = $slotStart
                    ->copy()
                    ->addMinutes($duration);

                /*
                | Процедура повинна повністю поміститися
                | у вільний блок.
                */

                if ($slotEnd->gt($blockEnd)) {
                    break;
                }

                /*
                |--------------------------------------------------------------------------
                | Чи є слот позаробочим
                |--------------------------------------------------------------------------
                |
                | Якщо хоча б частина процедури виходить
                | за нормальний робочий час,
                | весь запис вважаємо overtime.
                |
                | Наприклад:
                |
                | normal: 09:00–17:00
                |
                | 09:00–10:30 -> false
                | 08:30–10:00 -> true
                | 16:00–17:30 -> true
                |--------------------------------------------------------------------------
                */

                $isOvertime = false;

                if ($withOvertime) {
                    $isOvertime =
                        $slotStart->lt($normalStart) ||
                        $slotEnd->gt($normalEnd);
                }

                /*
                |--------------------------------------------------------------------------
                | Перевіряємо зайнятість
                |--------------------------------------------------------------------------
                */

                if (
                    !$this->isSlotBooked(
                        $slotStart,
                        $slotEnd,
                        $bookings
                    )
                ) {

                    /*
                    |--------------------------------------------------------------------------
                    | Не залишаємо маленьку дірку біля існуючого запису
                    |--------------------------------------------------------------------------
                    */

                    $createsGap = $this->createsTooSmallGap(
                        $slotStart,
                        $slotEnd,
                        $bookings,
                        $dateString
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | Не залишаємо дірку < 60 хв усередині вільного блоку
                    |--------------------------------------------------------------------------
                    |
                    | Приклад:
                    |
                    | вільно 07:00–09:00
                    | процедура 90 хв
                    |
                    | 07:00–08:30 -> OK
                    | 07:30–09:00 -> НЕ показуємо
                    |
                    | Але після запису 07:00–08:30
                    | новий блок починається о 08:30:
                    |
                    | 08:30–10:00 -> OK
                    |--------------------------------------------------------------------------
                    */

                    $gapBeforeBlock = $block['start']
                        ->diffInMinutes($slotStart);

                    $gapAfterBlock = $slotEnd
                        ->diffInMinutes($blockEnd);

                    $createsBlockGap =
                        (
                            $gapBeforeBlock > 0 &&
                            $gapBeforeBlock < 60
                        )
                        ||
                        (
                            $gapAfterBlock > 0 &&
                            $gapAfterBlock < 60
                        );

                    /*
                    |--------------------------------------------------------------------------
                    | Додаємо слот
                    |--------------------------------------------------------------------------
                    */

                    if (!$createsGap && !$createsBlockGap) {

                        $slots->push([
                            'start' => $slotStart->format('H:i'),
                            'end' => $slotEnd->format('H:i'),
                            'is_overtime' => $isOvertime,
                        ]);
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | Наступний старт
                |--------------------------------------------------------------------------
                */

                $slotStart->addMinutes($slotStep);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Сортування
        |--------------------------------------------------------------------------
        */

        return $slots
            ->unique(function ($slot) {
                return $slot['start'] . '-' . $slot['end'];
            })
            ->sortBy('start')
            ->values();
    }

    protected function createsTooSmallGap(
        CarbonInterface $slotStart,
        CarbonInterface $slotEnd,
        Collection      $bookings,
        string          $dateString,
        int             $minimumGap = 60
    ): bool
    {
        $previousBookingEnd = null;
        $nextBookingStart = null;

        foreach ($bookings as $booking) {
            $bookingStart = Carbon::parse(
                $dateString . ' ' . $booking->appointment_start
            );

            $bookingEnd = Carbon::parse(
                $dateString . ' ' . $booking->appointment_end
            );

            /*
            |--------------------------------------------------------------------------
            | Найближчий попередній запис
            |--------------------------------------------------------------------------
            */

            if ($bookingEnd->lte($slotStart)) {
                if (
                    $previousBookingEnd === null ||
                    $bookingEnd->gt($previousBookingEnd)
                ) {
                    $previousBookingEnd = $bookingEnd->copy();
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Найближчий наступний запис
            |--------------------------------------------------------------------------
            */

            if ($bookingStart->gte($slotEnd)) {
                if (
                    $nextBookingStart === null ||
                    $bookingStart->lt($nextBookingStart)
                ) {
                    $nextBookingStart = $bookingStart->copy();
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Перевіряємо проміжок перед новим записом
        |--------------------------------------------------------------------------
        */

        if ($previousBookingEnd !== null) {
            $gapBefore = $previousBookingEnd
                ->diffInMinutes($slotStart);

            if ($gapBefore > 0 && $gapBefore < $minimumGap) {
                return true;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Перевіряємо проміжок після нового запису
        |--------------------------------------------------------------------------
        */

        if ($nextBookingStart !== null) {
            $gapAfter = $slotEnd
                ->diffInMinutes($nextBookingStart);

            if ($gapAfter > 0 && $gapAfter < $minimumGap) {
                return true;
            }
        }

        return false;
    }

    protected function alignUpToHalfHour(
        CarbonInterface $time
    ): Carbon
    {
        $time = Carbon::instance($time->copy());

        $minute = (int)$time->format('i');
        $second = (int)$time->format('s');

        if ($minute === 0 && $second === 0) {
            return $time;
        }

        if ($minute === 30 && $second === 0) {
            return $time;
        }

        if ($minute < 30) {
            return $time
                ->minute(30)
                ->second(0);
        }

        return $time
            ->addHour()
            ->minute(0)
            ->second(0);
    }

    protected function alignDownToHalfHour(
        CarbonInterface $time
    ): Carbon
    {
        $time = Carbon::instance($time->copy());

        $minute = (int)$time->format('i');
        $second = (int)$time->format('s');

        if ($minute === 0 && $second === 0) {
            return $time;
        }

        if ($minute === 30 && $second === 0) {
            return $time;
        }

        if ($minute < 30) {
            return $time
                ->minute(0)
                ->second(0);
        }

        return $time
            ->minute(30)
            ->second(0);
    }

    /**
     * Перевірити, чи слот зайнятий.
     */
    protected function isSlotBooked(
        CarbonInterface $slotStart,
        CarbonInterface $slotEnd,
        Collection      $bookings
    ): bool
    {
        foreach ($bookings as $booking) {
            $bookingStart = Carbon::parse(
                $slotStart->toDateString()
                . ' '
                . $booking->appointment_start
            );

            $bookingEnd = Carbon::parse(
                $slotStart->toDateString()
                . ' '
                . $booking->appointment_end
            );

            if (
                $slotStart->lt($bookingEnd)
                && $slotEnd->gt($bookingStart)
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * Перевірка доступності конкретного часу.
     */
    public function isTimeAvailable(
        Master $master,
        string $date,
        string $startTime,
        string $endTime,
        ?int   $excludeBookingId = null
    ): bool
    {
        return !$this->bookings->hasConflict(
            $master->id,
            $date,
            $startTime,
            $endTime,
            $excludeBookingId
        );
    }

}
