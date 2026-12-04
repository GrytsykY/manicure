<?php

namespace App\Services;

use App\Repositories\Interfaces\BookingRepositoryInterface;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class StatisticsService
{
    public function __construct(
        protected BookingRepositoryInterface $bookings
    ) {
    }

    public function getStatistics(
        ?string $from = null,
        ?string $to = null
    ): array {
        $fromDate = $from
            ? Carbon::parse($from)->startOfDay()
            : Carbon::now()->startOfMonth();

        $toDate = $to
            ? Carbon::parse($to)->endOfDay()
            : Carbon::now()->endOfDay();

        $bookings = $this->bookings
            ->getForStatisticsRange(
                $fromDate,
                $toDate
            );

        $totalBookings =
            $bookings->count();

        $completedBookings =
            $bookings->where(
                'status',
                'completed'
            );

        $completedCount =
            $completedBookings->count();

        $cancelledCount =
            $bookings
                ->where(
                    'status',
                    'cancelled'
                )
                ->count();

        $noShowCount =
            $bookings
                ->where(
                    'status',
                    'no_show'
                )
                ->count();

        $confirmedCount =
            $bookings
                ->where(
                    'status',
                    'confirmed'
                )
                ->count();

        /*
         * Дохід.
         * Враховуємо тільки завершені записи.
         */
        $totalRevenue =
            $completedBookings
                ->sum(
                    fn ($booking) =>
                    (float) (
                        $booking->service?->price
                        ?? 0
                    )
                );

        /*
         * Статистика по майстрах.
         */
        $masterStatistics =
            $completedBookings
                ->groupBy('master_id')
                ->map(function ($items) {
                    return [
                        'master' =>
                            $items
                                ->first()
                                ->master,

                        'count' =>
                            $items->count(),

                        'revenue' =>
                            $items->sum(
                                fn ($booking) =>
                                (float) (
                                    $booking
                                        ->service
                                        ?->price
                                    ?? 0
                                )
                            ),
                    ];
                })
                ->sortByDesc('revenue')
                ->values();

        /*
         * Статистика по послугах.
         */
        $serviceStatistics =
            $completedBookings
                ->groupBy('service_id')
                ->map(function ($items) {
                    return [
                        'service' =>
                            $items
                                ->first()
                                ->service,

                        'count' =>
                            $items->count(),

                        'revenue' =>
                            $items->sum(
                                fn ($booking) =>
                                (float) (
                                    $booking
                                        ->service
                                        ?->price
                                    ?? 0
                                )
                            ),
                    ];
                })
                ->sortByDesc('count')
                ->values();

        /*
         * Статистика по днях.
         */
        $dailyStatistics =
            $bookings
                ->groupBy(function ($booking) {
                    return Carbon::parse(
                        $booking->appointment_date
                    )->format('Y-m-d');
                })
                ->map(
                    function (
                        $items,
                        $date
                    ) {
                        $completed =
                            $items->where(
                                'status',
                                'completed'
                            );

                        return [
                            'date' =>
                                $date,

                            'bookings' =>
                                $items->count(),

                            'completed' =>
                                $completed->count(),

                            'revenue' =>
                                $completed->sum(
                                    fn ($booking) =>
                                    (float) (
                                        $booking
                                            ->service
                                            ?->price
                                        ?? 0
                                    )
                                ),
                        ];
                    }
                )
                ->sortBy('date')
                ->values();

        return [
            'from' =>
                $fromDate,

            'to' =>
                $toDate,

            'totalBookings' =>
                $totalBookings,

            'completedCount' =>
                $completedCount,

            'cancelledCount' =>
                $cancelledCount,

            'noShowCount' =>
                $noShowCount,

            'confirmedCount' =>
                $confirmedCount,

            'totalRevenue' =>
                $totalRevenue,

            'masterStatistics' =>
                $masterStatistics,

            'serviceStatistics' =>
                $serviceStatistics,

            'dailyStatistics' =>
                $dailyStatistics,
        ];
    }
}
