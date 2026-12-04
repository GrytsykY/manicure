<?php

namespace App\Services;

use App\Repositories\Interfaces\BusinessHourRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BusinessHourService
{
    public function __construct(
        protected BusinessHourRepositoryInterface $businessHours
    ) {
    }

    public function getForEdit(): Collection
    {
        $this->businessHours
            ->ensureWeekExists();

        return $this->businessHours
            ->getAllKeyedByDay();
    }

    public function updateWeek(
        array $hours
    ): void {
        DB::transaction(
            function () use ($hours) {

                foreach (range(1, 7) as $day) {

                    $data =
                        $hours[$day]
                        ?? [];

                    $isWorking =
                        ($data['is_working'] ?? '0') === '1'
                        || ($data['is_working'] ?? false) === true
                        || ($data['is_working'] ?? 0) === 1;

                    $this->businessHours
                        ->updateOrCreateDay(
                            $day,
                            [
                                'is_working' =>
                                    $isWorking,

                                'start_time' =>
                                    $isWorking
                                        ? ($data['start_time'] ?? null)
                                        : null,

                                'end_time' =>
                                    $isWorking
                                        ? ($data['end_time'] ?? null)
                                        : null,
                            ]
                        );
                }
            }
        );
    }
}
