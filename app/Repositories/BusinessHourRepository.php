<?php

namespace App\Repositories;

use App\Models\BusinessHour;
use App\Repositories\Interfaces\BusinessHourRepositoryInterface;
use Illuminate\Support\Collection;

class BusinessHourRepository
    implements BusinessHourRepositoryInterface
{
    public function ensureWeekExists(): void
    {
        foreach (range(1, 7) as $day) {

            BusinessHour::firstOrCreate(
                [
                    'day_of_week' => $day,
                ],
                [
                    'start_time' =>
                        $day === 7
                            ? null
                            : '09:00',

                    'end_time' =>
                        $day === 7
                            ? null
                            : '18:00',

                    'is_working' =>
                        $day !== 7,
                ]
            );
        }
    }

    public function getAllKeyedByDay(): Collection
    {
        return BusinessHour::query()
            ->orderBy('day_of_week')
            ->get()
            ->keyBy('day_of_week');
    }

    public function updateOrCreateDay(
        int $dayOfWeek,
        array $data
    ): void {
        BusinessHour::updateOrCreate(
            [
                'day_of_week' =>
                    $dayOfWeek,
            ],
            $data
        );
    }
}
