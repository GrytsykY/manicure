<?php

namespace App\Repositories;

use App\Models\Booking;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use Illuminate\Support\Collection;
use Carbon\CarbonInterface;

class BookingRepository implements BookingRepositoryInterface
{
    public function create(array $data): Booking
    {
        return Booking::create($data);
    }

    public function update(
        Booking $booking,
        array $data
    ): Booking {
        $booking->update($data);

        return $booking->refresh();
    }
    public function getActiveForMasterAndDate(
        int $masterId,
        string $date
    ): Collection {
        return Booking::query()
            ->where('master_id', $masterId)
            ->whereDate('appointment_date', $date)
            ->active()
            ->get([
                'appointment_start',
                'appointment_end',
            ]);
    }

    public function hasConflict(
        int $masterId,
        string $date,
        string $start,
        string $end,
        ?int $excludeBookingId = null
    ): bool {
        $query = Booking::query()
            ->where('master_id', $masterId)
            ->whereDate('appointment_date', $date)
            ->active()
            ->where('appointment_start', '<', $end)
            ->where('appointment_end', '>', $start);

        if ($excludeBookingId !== null) {
            $query->where(
                'id',
                '!=',
                $excludeBookingId
            );
        }

        return $query->exists();
    }

    public function paginateClients(
        ?string $search,
        int $perPage = 20
    ): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return Booking::query()
            ->select([
                'client_name',
                'client_phone',
                'client_email',
            ])
            ->selectRaw(
                'COUNT(*) as bookings_count'
            )
            ->selectRaw(
                'MAX(appointment_date) as last_booking_date'
            )
            ->when(
                $search,
                function ($query) use ($search) {
                    $query->where(
                        function ($q) use ($search) {
                            $q->where(
                                'client_name',
                                'like',
                                "%{$search}%"
                            )
                                ->orWhere(
                                    'client_phone',
                                    'like',
                                    "%{$search}%"
                                )
                                ->orWhere(
                                    'client_email',
                                    'like',
                                    "%{$search}%"
                                );
                        }
                    );
                }
            )
            ->groupBy(
                'client_name',
                'client_phone',
                'client_email'
            )
            ->orderByDesc(
                'last_booking_date'
            )
            ->paginate($perPage)
            ->withQueryString();
    }

    public function paginateClientBookings(
        string $name,
        string $phone,
        int $perPage = 15
    ): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return Booking::query()
            ->with([
                'master',
                'service',
            ])
            ->where(
                'client_name',
                $name
            )
            ->where(
                'client_phone',
                $phone
            )
            ->orderByDesc(
                'appointment_date'
            )
            ->orderByDesc(
                'appointment_start'
            )
            ->paginate($perPage)
            ->withQueryString();
    }

    public function paginateForAdmin(
        array $filters,
        int $perPage = 15
    ): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return Booking::query()
            ->when(
                ($filters['period'] ?? 'today') === 'today',
                fn ($query) => $query->whereDate(
                    'appointment_date',
                    '>=',
                    today()
                )
            )
            ->with([
                'master',
                'service',
            ])
            ->when(
                $filters['search'] ?? null,
                function ($query, $search) {
                    $query->where(
                        function ($q) use ($search) {
                            $q->where(
                                'client_name',
                                'like',
                                "%{$search}%"
                            )
                                ->orWhere(
                                    'client_phone',
                                    'like',
                                    "%{$search}%"
                                );
                        }
                    );
                }
            )
            ->when(
                $filters['date'] ?? null,
                fn ($query, $date) =>
                $query->whereDate(
                    'appointment_date',
                    $date
                )
            )
            ->when(
                $filters['master_id'] ?? null,
                fn ($query, $masterId) =>
                $query->where(
                    'master_id',
                    $masterId
                )
            )
            ->when(
                $filters['status'] ?? null,
                fn ($query, $status) =>
                $query->where(
                    'status',
                    $status
                )
            )
            ->orderBy('appointment_date')
            ->orderBy('appointment_start')
//            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function loadForAdmin(
        Booking $booking
    ): Booking {
        return $booking->load([
            'master',
            'service',
        ]);
    }

    public function delete(
        Booking $booking
    ): void {
        $booking->delete();
    }

    public function updateStatus(
        Booking $booking,
        string $status
    ): Booking {
        $booking->update([
            'status' => $status,
        ]);

        return $booking->refresh();
    }
    public function getForScheduleDate(
        string $date
    ): \Illuminate\Support\Collection {
        return Booking::query()
            ->with([
                'master',
                'service',
            ])
            ->whereDate(
                'appointment_date',
                $date
            )
            ->whereNotIn(
                'status',
                [
                    'cancelled',
                    'no_show',
                ]
            )
            ->orderBy(
                'appointment_start'
            )
            ->get();
    }
    public function getDashboardTodayBookings(
        CarbonInterface $date
    ): Collection {
        return Booking::query()
            ->with([
                'master',
                'service',
            ])
            ->whereDate(
                'appointment_date',
                $date
            )
            ->whereNotIn(
                'status',
                [
                    'cancelled',
                    'no_show',
                ]
            )
            ->orderBy(
                'appointment_start'
            )
            ->get();
    }

    public function countByStatusForDate(
        string $status,
        CarbonInterface $date
    ): int {
        return Booking::query()
            ->where(
                'status',
                $status
            )
            ->whereDate(
                'appointment_date',
                $date
            )
            ->count();
    }

    public function countByStatusForMonth(
        string $status,
        CarbonInterface $date
    ): int {
        return Booking::query()
            ->where(
                'status',
                $status
            )
            ->whereYear(
                'appointment_date',
                $date->year
            )
            ->whereMonth(
                'appointment_date',
                $date->month
            )
            ->count();
    }

    public function getCompletedForDate(
        CarbonInterface $date
    ): Collection {
        return Booking::query()
            ->with('service')
            ->where(
                'status',
                'completed'
            )
            ->whereDate(
                'appointment_date',
                $date
            )
            ->get();
    }

    public function getCompletedForMonth(
        CarbonInterface $date
    ): Collection {
        return Booking::query()
            ->with('service')
            ->where(
                'status',
                'completed'
            )
            ->whereYear(
                'appointment_date',
                $date->year
            )
            ->whereMonth(
                'appointment_date',
                $date->month
            )
            ->get();
    }

    public function countForMonth(
        CarbonInterface $date
    ): int {
        return Booking::query()
            ->whereYear(
                'appointment_date',
                $date->year
            )
            ->whereMonth(
                'appointment_date',
                $date->month
            )
            ->count();
    }

    public function countActiveForDate(
        CarbonInterface $date
    ): int {
        return Booking::query()
            ->whereDate(
                'appointment_date',
                $date
            )
            ->whereNotIn(
                'status',
                [
                    'cancelled',
                    'no_show',
                ]
            )
            ->count();
    }

    public function getUpcoming(
        CarbonInterface $date,
        int                                     $limit = 10
    ): Collection {
        return Booking::query()
            ->with([
                'master',
                'service',
            ])
            ->whereDate(
                'appointment_date',
                '>=',
                $date
            )
            ->whereNotIn(
                'status',
                [
                    'cancelled',
                    'no_show',
                ]
            )
            ->orderBy(
                'appointment_date'
            )
            ->orderBy(
                'appointment_start'
            )
            ->limit($limit)
            ->get();
    }
    public function getForStatisticsRange(
        CarbonInterface $from,
        CarbonInterface $to
    ): Collection {
        return Booking::query()
            ->with([
                'master',
                'service',
            ])
            ->whereBetween(
                'appointment_date',
                [
                    $from->toDateString(),
                    $to->toDateString(),
                ]
            )
            ->get();
    }
}
