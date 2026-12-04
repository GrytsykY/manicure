<?php

namespace App\Repositories\Interfaces;

use App\Models\Master;
use App\Models\MasterDayOff;
use App\Models\MasterScheduleOverride;
use Illuminate\Support\Collection;

interface MasterScheduleExceptionRepositoryInterface
{
    public function getDaysOff(
        Master $master
    ): Collection;

    public function getOverrides(
        Master $master
    ): Collection;

    public function saveDayOff(
        Master $master,
        string $date,
        ?string $reason
    ): MasterDayOff;

    public function saveOverride(
        Master $master,
        string $date,
        string $startTime,
        string $endTime,
        ?string $reason
    ): MasterScheduleOverride;

    public function deleteDayOffByDate(
        Master $master,
        string $date
    ): void;

    public function deleteOverrideByDate(
        Master $master,
        string $date
    ): void;

    public function deleteDayOff(
        MasterDayOff $dayOff
    ): void;

    public function deleteOverride(
        MasterScheduleOverride $override
    ): void;
}
