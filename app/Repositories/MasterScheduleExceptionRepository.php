<?php

namespace App\Repositories;

use App\Models\Master;
use App\Models\MasterDayOff;
use App\Models\MasterScheduleOverride;
use App\Repositories\Interfaces\MasterScheduleExceptionRepositoryInterface;
use Illuminate\Support\Collection;

class MasterScheduleExceptionRepository
    implements MasterScheduleExceptionRepositoryInterface
{
    public function getDaysOff(
        Master $master
    ): Collection {
        return MasterDayOff::query()
            ->where(
                'master_id',
                $master->id
            )
            ->orderBy('date')
            ->get();
    }

    public function getOverrides(
        Master $master
    ): Collection {
        return MasterScheduleOverride::query()
            ->where(
                'master_id',
                $master->id
            )
            ->orderBy('date')
            ->get();
    }

    public function saveDayOff(
        Master $master,
        string $date,
        ?string $reason
    ): MasterDayOff {
        return MasterDayOff::updateOrCreate(
            [
                'master_id' =>
                    $master->id,

                'date' =>
                    $date,
            ],
            [
                'reason' =>
                    $reason,
            ]
        );
    }

    public function saveOverride(
        Master $master,
        string $date,
        string $startTime,
        string $endTime,
        ?string $reason
    ): MasterScheduleOverride {
        return MasterScheduleOverride::updateOrCreate(
            [
                'master_id' =>
                    $master->id,

                'date' =>
                    $date,
            ],
            [
                'start_time' =>
                    $startTime,

                'end_time' =>
                    $endTime,

                'is_working' =>
                    true,

                'reason' =>
                    $reason,
            ]
        );
    }

    public function deleteDayOffByDate(
        Master $master,
        string $date
    ): void {
        MasterDayOff::query()
            ->where(
                'master_id',
                $master->id
            )
            ->whereDate(
                'date',
                $date
            )
            ->delete();
    }

    public function deleteOverrideByDate(
        Master $master,
        string $date
    ): void {
        MasterScheduleOverride::query()
            ->where(
                'master_id',
                $master->id
            )
            ->whereDate(
                'date',
                $date
            )
            ->delete();
    }

    public function deleteDayOff(
        MasterDayOff $dayOff
    ): void {
        $dayOff->delete();
    }

    public function deleteOverride(
        MasterScheduleOverride $override
    ): void {
        $override->delete();
    }
}
