<?php

namespace App\Services;

use App\Repositories\Interfaces\BookingRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ClientManagementService
{
    public function __construct(
        protected BookingRepositoryInterface $bookings
    ) {
    }

    public function getClients(
        ?string $search = null
    ): LengthAwarePaginator {
        return $this->bookings
            ->paginateClients(
                $search
            );
    }

    public function getClientDetails(
        string $name,
        string $phone
    ): ?array {
        $bookings = $this->bookings
            ->paginateClientBookings(
                $name,
                $phone
            );

        if ($bookings->isEmpty()) {
            return null;
        }

        return [
            'client' => $bookings->first(),
            'bookings' => $bookings,
        ];
    }
}
