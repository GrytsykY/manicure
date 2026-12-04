<?php

namespace App\Services;

use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Repositories\Interfaces\MasterRepositoryInterface;
use App\Repositories\Interfaces\ServiceRepositoryInterface;
use Carbon\Carbon;

class DashboardService
{
    public function __construct(
        protected BookingRepositoryInterface $bookings,
        protected ServiceRepositoryInterface $services,
        protected MasterRepositoryInterface $masters
    ) {
    }

    public function getDashboardData(): array
    {
        $today = Carbon::today();

        $todayBookings =
            $this->bookings
                ->getDashboardTodayBookings(
                    $today
                );

        $todayBookingsCount =
            $todayBookings->count();

        $confirmedTodayCount =
            $this->bookings
                ->countByStatusForDate(
                    'confirmed',
                    $today
                );

        $completedTodayCount =
            $this->bookings
                ->countByStatusForDate(
                    'completed',
                    $today
                );

        $monthCompletedCount =
            $this->bookings
                ->countByStatusForMonth(
                    'completed',
                    $today
                );

        $todayRevenue =
            $this->bookings
                ->getCompletedForDate(
                    $today
                )
                ->sum(
                    fn ($booking) =>
                    (float) (
                        $booking
                            ->service
                            ?->price
                        ?? 0
                    )
                );

        $monthRevenue =
            $this->bookings
                ->getCompletedForMonth(
                    $today
                )
                ->sum(
                    fn ($booking) =>
                    (float) (
                        $booking
                            ->service
                            ?->price
                        ?? 0
                    )
                );

        $averageCheck =
            $monthCompletedCount > 0
                ? $monthRevenue
                / $monthCompletedCount
                : 0;

        $monthBookingsCount =
            $this->bookings
                ->countForMonth(
                    $today
                );

        $monthCancelledCount =
            $this->bookings
                ->countByStatusForMonth(
                    'cancelled',
                    $today
                );

        $last7Days = collect();

        for ($i = 6; $i >= 0; $i--) {
            $date = $today
                ->copy()
                ->subDays($i);

            $count =
                $this->bookings
                    ->countActiveForDate(
                        $date
                    );

            $last7Days->push([
                'date' =>
                    $date->format('Y-m-d'),

                'label' =>
                    $date
                        ->locale('uk')
                        ->isoFormat('dd'),

                'count' =>
                    $count,
            ]);
        }

        $popularServices =
            $this->services
                ->getPopularForMonth(
                    $today,
                    5
                );

        $mastersStats =
            $this->masters
                ->getStatsForMonth(
                    $today
                );

        $upcomingBookings =
            $this->bookings
                ->getUpcoming(
                    $today,
                    10
                );

        return [
            'todayBookings' =>
                $todayBookings,

            'todayBookingsCount' =>
                $todayBookingsCount,

            'confirmedTodayCount' =>
                $confirmedTodayCount,

            'completedTodayCount' =>
                $completedTodayCount,

            'monthCompletedCount' =>
                $monthCompletedCount,

            'todayRevenue' =>
                $todayRevenue,

            'monthRevenue' =>
                $monthRevenue,

            'averageCheck' =>
                $averageCheck,

            'monthBookingsCount' =>
                $monthBookingsCount,

            'monthCancelledCount' =>
                $monthCancelledCount,

            'last7Days' =>
                $last7Days,

            'popularServices' =>
                $popularServices,

            'mastersStats' =>
                $mastersStats,

            'upcomingBookings' =>
                $upcomingBookings,
        ];
    }
}
