<?php

namespace App\Repositories\Interfaces;

use App\Models\Master;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

interface MasterScheduleRepositoryInterface
{
    public function isDayOff(
        Master $master,
        CarbonInterface $date
    ): bool;

    public function getScheduleForDate(
        Master $master,
        CarbonInterface $date
    ): ?array;

    public function getWeeklySchedule(
        Master $master
    ): Collection;

    public function updateOrCreateDay(
        Master $master,
        int $dayOfWeek,
        array $data
    ): void;
}
