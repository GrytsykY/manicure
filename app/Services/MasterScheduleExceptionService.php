<?php

namespace App\Services;

use App\Models\Master;
use App\Models\MasterDayOff;
use App\Models\MasterScheduleOverride;
use App\Repositories\Interfaces\MasterScheduleExceptionRepositoryInterface;
use Illuminate\Support\Facades\DB;

class MasterScheduleExceptionService
{
    public function __construct(
        protected MasterScheduleExceptionRepositoryInterface $exceptions
    ) {
    }

    public function getForMaster(
        Master $master
    ): array {
        return [
            'daysOff' =>
                $this->exceptions
                    ->getDaysOff(
                        $master
                    ),

            'overrides' =>
                $this->exceptions
                    ->getOverrides(
                        $master
                    ),
        ];
    }

    public function store(
        Master $master,
        array $data
    ): string {
        if (
            $data['type']
            === 'day_off'
        ) {
            $this->storeDayOff(
                $master,
                $data
            );

            return 'Вихідний успішно збережено.';
        }

        $this->storeOverride(
            $master,
            $data
        );

        return 'Змінений графік успішно збережено.';
    }

    private function storeDayOff(
        Master $master,
        array $data
    ): void {
        DB::transaction(
            function () use (
                $master,
                $data
            ) {
                $this->exceptions
                    ->deleteOverrideByDate(
                        $master,
                        $data['date']
                    );

                $this->exceptions
                    ->saveDayOff(
                        $master,
                        $data['date'],
                        $data['reason'] ?? null
                    );
            }
        );
    }

    private function storeOverride(
        Master $master,
        array $data
    ): void {
        DB::transaction(
            function () use (
                $master,
                $data
            ) {
                $this->exceptions
                    ->deleteDayOffByDate(
                        $master,
                        $data['date']
                    );

                $this->exceptions
                    ->saveOverride(
                        $master,
                        $data['date'],
                        $data['start_time'],
                        $data['end_time'],
                        $data['reason'] ?? null
                    );
            }
        );
    }

    public function deleteDayOff(
        Master $master,
        MasterDayOff $dayOff
    ): void {
        $this->ensureBelongsToMaster(
            $master,
            $dayOff->master_id
        );

        $this->exceptions
            ->deleteDayOff(
                $dayOff
            );
    }

    public function deleteOverride(
        Master $master,
        MasterScheduleOverride $override
    ): void {
        $this->ensureBelongsToMaster(
            $master,
            $override->master_id
        );

        $this->exceptions
            ->deleteOverride(
                $override
            );
    }

    private function ensureBelongsToMaster(
        Master $master,
        int $masterId
    ): void {
        abort_unless(
            $master->id === $masterId,
            404
        );
    }
}
