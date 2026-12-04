<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Master;
use App\Models\Service;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Repositories\Interfaces\MasterRepositoryInterface;
use App\Repositories\Interfaces\ServiceRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class BookingManagementService
{
    public function __construct(
        protected BookingRepositoryInterface $bookings,
        protected MasterRepositoryInterface $masters,
        protected ServiceRepositoryInterface $services,
        protected SmsService $smsService
    ) {
    }

    public function getAdminBookings(
        array $filters
    ): LengthAwarePaginator {
        return $this->bookings
            ->paginateForAdmin(
                $filters
            );
    }

    public function getMasters(): Collection
    {
        return $this->masters
            ->getForBookingForm();
    }

    public function getServices(): Collection
    {
        return $this->services
            ->getActiveForBookingForm();
    }

    public function getBooking(
        Booking $booking
    ): Booking {
        return $this->bookings
            ->loadForAdmin(
                $booking
            );
    }

    public function findMaster(
        int $id
    ): Master {
        return $this->masters
            ->findOrFail($id);
    }

    public function findService(
        int $id
    ): Service {
        return $this->services
            ->findOrFail($id);
    }

    public function delete(
        Booking $booking
    ): void {
        $this->bookings
            ->delete($booking);
    }

    public function cancel(
        Booking $booking
    ): bool {
        if ($booking->status === 'cancelled') {
            return false;
        }

        $booking = $this->bookings
            ->updateStatus(
                $booking,
                'cancelled'
            );

        $smsText =
            'Ейфорія: ваш запис '
            . $booking->appointment_date
                ->format('d.m.Y')
            . ' о '
            . substr(
                $booking->appointment_start,
                0,
                5
            )
            . ' скасовано.';

        $this->smsService->send(
            $booking->client_phone,
            $smsText
        );

        return true;
    }

    public function complete(
        Booking $booking
    ): bool {
        if ($booking->status !== 'confirmed') {
            return false;
        }

        $this->bookings
            ->updateStatus(
                $booking,
                'completed'
            );

        return true;
    }

    public function noShow(
        Booking $booking
    ): bool {
        if ($booking->status !== 'confirmed') {
            return false;
        }

        $this->bookings
            ->updateStatus(
                $booking,
                'no_show'
            );

        return true;
    }
}
