<?php

namespace App\Services;

use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Repositories\Interfaces\MasterRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AdminScheduleService
{
    public function __construct(
        protected MasterRepositoryInterface $masters,
        protected BookingRepositoryInterface $bookings
    ) {
    }

    public function getSchedule(
        string $date
    ): array {
        $carbonDate = Carbon::parse($date);

        $masters = $this->masters
            ->getActiveForSchedule();

        $bookings = $this->bookings
            ->getForScheduleDate(
                $carbonDate->format('Y-m-d')
            )
            ->groupBy('master_id');

        return [
            'date' => $carbonDate,
            'masters' => $masters,
            'bookings' => $bookings,
        ];
    }
}
