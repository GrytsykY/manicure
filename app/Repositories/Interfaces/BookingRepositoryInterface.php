<?php

namespace App\Repositories\Interfaces;

use App\Models\Booking;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface BookingRepositoryInterface
{
    public function create(array $data): Booking;

    public function update(
        Booking $booking,
        array $data
    ): Booking;

    public function hasConflict(
        int $masterId,
        string $date,
        string $start,
        string $end,
        ?int $excludeBookingId = null
    ): bool;

    public function getActiveForMasterAndDate(
        int $masterId,
        string $date
    ): Collection;

    public function paginateClients(
        ?string $search,
        int $perPage = 20
    ): LengthAwarePaginator;

    public function paginateClientBookings(
        string $name,
        string $phone,
        int $perPage = 15
    ): LengthAwarePaginator;

    public function paginateForAdmin(
        array $filters,
        int $perPage = 15
    ): LengthAwarePaginator;

    public function loadForAdmin(
        Booking $booking
    ): Booking;

    public function delete(
        Booking $booking
    ): void;

    public function updateStatus(
        Booking $booking,
        string $status
    ): Booking;
    public function getForScheduleDate(
        string $date
    ): Collection;
    public function getDashboardTodayBookings(
        CarbonInterface $date
    ): Collection;

    public function countByStatusForDate(
        string $status,
        CarbonInterface $date
    ): int;

    public function countByStatusForMonth(
        string $status,
        CarbonInterface $date
    ): int;

    public function getCompletedForDate(
        CarbonInterface $date
    ): Collection;

    public function getCompletedForMonth(
        CarbonInterface $date
    ): Collection;

    public function countForMonth(
        CarbonInterface $date
    ): int;

    public function countActiveForDate(
        CarbonInterface $date
    ): int;

    public function getUpcoming(
        CarbonInterface $date,
        int $limit = 10
    ): Collection;
    public function getForStatisticsRange(
        CarbonInterface $from,
        CarbonInterface $to
    ): Collection;
}
