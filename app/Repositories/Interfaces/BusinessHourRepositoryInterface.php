<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;

interface BusinessHourRepositoryInterface
{
    public function ensureWeekExists(): void;

    public function getAllKeyedByDay(): Collection;

    public function updateOrCreateDay(
        int $dayOfWeek,
        array $data
    ): void;
}
