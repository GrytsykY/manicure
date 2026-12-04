<?php

namespace App\Repositories;

use App\Models\Master;
use App\Models\Service;
use App\Repositories\Interfaces\MasterRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Carbon\CarbonInterface;

class MasterRepository
    implements MasterRepositoryInterface
{
    public function findActiveOrFail(
        int $id
    ): Master {
        return Master::query()
            ->where('is_active', true)
            ->findOrFail($id);
    }

    public function performsService(
        Master $master,
        int $serviceId
    ): bool {
        return $master
            ->services()
            ->where(
                'services.id',
                $serviceId
            )
            ->exists();
    }

    public function paginateForAdmin(
        int $perPage = 15
    ): LengthAwarePaginator {
        return Master::query()
            ->with('services')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function getSelectedServiceIds(
        Master $master
    ): array {
        return $master
            ->services()
            ->pluck('services.id')
            ->map(
                fn ($id) => (int) $id
            )
            ->toArray();
    }

    public function createWithServices(
        array $data,
        array $serviceIds
    ): Master {
        return DB::transaction(
            function () use (
                $data,
                $serviceIds
            ) {
                $master =
                    Master::create($data);

                $master
                    ->services()
                    ->sync($serviceIds);

                return $master;
            }
        );
    }

    public function updateWithServices(
        Master $master,
        array $data,
        array $serviceIds
    ): Master {
        return DB::transaction(
            function () use (
                $master,
                $data,
                $serviceIds
            ) {
                $master->update($data);

                $master
                    ->services()
                    ->sync($serviceIds);

                return $master->refresh();
            }
        );
    }

    public function deleteWithRelations(
        Master $master
    ): void {
        DB::transaction(
            function () use ($master) {

                $master
                    ->services()
                    ->detach();

                $master->delete();
            }
        );
    }
    public function getActiveForMasterForm(): \Illuminate\Support\Collection
    {
        return Service::query()
            ->active()
            ->orderBy('category')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function getForBookingForm(): \Illuminate\Support\Collection
    {
        return Master::query()
            ->orderBy('name')
            ->get();
    }

    public function findOrFail(
        int $id
    ): Master {
        return Master::query()
            ->findOrFail($id);
    }

    public function getActiveForSchedule(): \Illuminate\Support\Collection
    {
        return Master::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
    public function getStatsForMonth(
        CarbonInterface $date
    ): \Illuminate\Support\Collection {
        return Master::query()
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
            ->get();
    }
}
