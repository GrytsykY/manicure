<?php

namespace App\Repositories\Interfaces;

use App\Models\Master;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface MasterRepositoryInterface
{
    /*
    |--------------------------------------------------------------------------
    | Існуючі методи
    |--------------------------------------------------------------------------
    */

    public function findActiveOrFail(
        int $id
    ): Master;

    public function performsService(
        Master $master,
        int $serviceId
    ): bool;

    /*
    |--------------------------------------------------------------------------
    | Admin CRUD
    |--------------------------------------------------------------------------
    */

    public function paginateForAdmin(
        int $perPage = 15
    ): LengthAwarePaginator;

    public function getSelectedServiceIds(
        Master $master
    ): array;

    public function createWithServices(
        array $data,
        array $serviceIds
    ): Master;

    public function updateWithServices(
        Master $master,
        array $data,
        array $serviceIds
    ): Master;

    public function deleteWithRelations(Master $master): void;
    public function getActiveForMasterForm(): Collection;

    public function getForBookingForm(): Collection;

    public function findOrFail(int $id): Master;
    public function getActiveForSchedule(): Collection;
    public function getStatsForMonth(CarbonInterface $date): Collection;
}
