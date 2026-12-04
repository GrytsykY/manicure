<?php

namespace App\Repositories;

use App\Models\Master;
use App\Models\MasterSchedule;
use App\Repositories\Interfaces\MasterScheduleRepositoryInterface;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class MasterScheduleRepository implements MasterScheduleRepositoryInterface
{
    public function isDayOff(
        Master $master,
        CarbonInterface $date
    ): bool {
        return $master
            ->dayOffs()
            ->whereDate(
                'date',
                $date->toDateString()
            )
            ->exists();
    }

    public function getScheduleForDate(
        Master $master,
        CarbonInterface $date
    ): ?array {
        /*
        |--------------------------------------------------------------------------
        | Повний вихідний
        |--------------------------------------------------------------------------
        */

        if ($this->isDayOff($master, $date)) {
            return null;
        }

        /*
        |--------------------------------------------------------------------------
        | Особливий графік
        |--------------------------------------------------------------------------
        */

        $override = $master
            ->scheduleOverrides()
            ->whereDate(
                'date',
                $date->toDateString()
            )
            ->first();

        if ($override) {
            if (!$override->is_working) {
                return null;
            }

            return [
                'start_time' => Carbon::parse(
                    $override->start_time
                )->format('H:i'),

                'end_time' => Carbon::parse(
                    $override->end_time
                )->format('H:i'),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Звичайний тижневий графік
        |--------------------------------------------------------------------------
        */

        $schedule = $master
            ->schedules()
            ->where(
                'day_of_week',
                $date->dayOfWeekIso
            )
            ->first();

        if (
            !$schedule ||
            !$schedule->is_working
        ) {
            return null;
        }

        return [
            'start_time' => Carbon::parse(
                $schedule->start_time
            )->format('H:i'),

            'end_time' => Carbon::parse(
                $schedule->end_time
            )->format('H:i'),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Графік для адмін-панелі
    |--------------------------------------------------------------------------
    */

    public function getWeeklySchedule(
        Master $master
    ): Collection {
        return MasterSchedule::query()
            ->where(
                'master_id',
                $master->id
            )
            ->orderBy(
                'day_of_week'
            )
            ->get()
            ->keyBy(
                'day_of_week'
            );
    }

    public function updateOrCreateDay(
        Master $master,
        int $dayOfWeek,
        array $data
    ): void {
        MasterSchedule::updateOrCreate(
            [
                'master_id' =>
                    $master->id,

                'day_of_week' =>
                    $dayOfWeek,
            ],
            $data
        );
    }
}
