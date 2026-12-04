<?php

namespace App\Services;

use App\Models\Master;
use App\Repositories\Interfaces\MasterScheduleRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MasterScheduleService
{
    public function __construct(
        protected MasterScheduleRepositoryInterface $schedules
    ) {
    }

    public function getWeeklySchedule(
        Master $master
    ): Collection {
        return $this->schedules
            ->getWeeklySchedule(
                $master
            );
    }

    public function updateWeeklySchedule(
        Master $master,
        array $schedule
    ): void {
        DB::transaction(
            function () use (
                $master,
                $schedule
            ) {
                for ($day = 1; $day <= 7; $day++) {

                    $data =
                        $schedule[$day]
                        ?? [];

                    $isWorking =
                        isset(
                            $data['is_working']
                        );

                    $startTime =
                        $data['start_time']
                        ?? '09:00';

                    $endTime =
                        $data['end_time']
                        ?? '21:00';

                    if (!$isWorking) {
                        $startTime = '09:00';
                        $endTime = '21:00';
                    }

                    $this->schedules
                        ->updateOrCreateDay(
                            $master,
                            $day,
                            [
                                'start_time' =>
                                    $startTime,

                                'end_time' =>
                                    $endTime,

                                'is_working' =>
                                    $isWorking,
                            ]
                        );
                }
            }
        );
    }
}
