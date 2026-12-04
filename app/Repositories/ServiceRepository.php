<?php

namespace App\Repositories;

use App\Models\Service;
use App\Repositories\Interfaces\ServiceRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Carbon\CarbonInterface;

class ServiceRepository
    implements ServiceRepositoryInterface
{
    public function findActiveOrFail(
        int $id
    ): Service {
        return Service::query()
            ->where('is_active', true)
            ->findOrFail($id);
    }

    public function getActiveForMasterForm(): Collection
    {
        return Service::query()
            ->active()
            ->orderBy('category')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function paginateForAdmin(
        int $perPage = 15
    ): LengthAwarePaginator {
        return Service::query()
            ->orderBy('is_active', 'desc')
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function create(
        array $data
    ): Service {
        return Service::create($data);
    }

    public function update(
        Service $service,
        array $data
    ): Service {
        $service->update($data);

        return $service->refresh();
    }

    public function hasBookings(
        Service $service
    ): bool {
        return $service
            ->bookings()
            ->exists();
    }

    public function delete(
        Service $service
    ): void {
        $service->delete();
    }

    public function getActiveForBookingForm(): Collection
    {
        return Service::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    public function findOrFail(
        int $id
    ): Service {
        return Service::query()
            ->findOrFail($id);
    }
    public function getPopularForMonth(CarbonInterface $date, int $limit = 5): Collection {
        return Service::query()
            ->withCount([
                'bookings' => function ($query) use ($date) {
                    $query
                        ->whereYear(
                            'appointment_date',
                            $date->year
                        )
                        ->whereMonth(
                            'appointment_date',
                            $date->month
                        )
                        ->whereNotIn(
                            'status',
                            [
                                'cancelled',
                                'no_show',
                            ]
                        );
                },
            ])
            ->having(
                'bookings_count',
                '>',
                0
            )
            ->orderByDesc(
                'bookings_count'
            )
            ->limit($limit)
            ->get();
    }

    public function toggleActive(Service $service): Service
    {
        $service->is_active = ! $service->is_active;
        $service->save();

        return $service->refresh();
    }
}
