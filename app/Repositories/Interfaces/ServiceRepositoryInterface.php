<?php

namespace App\Repositories\Interfaces;

use App\Models\Service;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ServiceRepositoryInterface
{
    public function findActiveOrFail(int $id): Service;

    public function getActiveForMasterForm(): Collection;

    public function paginateForAdmin(int $perPage = 15): LengthAwarePaginator;

    public function create(array $data): Service;

    public function update(Service $service, array   $data): Service;

    public function hasBookings(Service $service): bool;

    public function delete(Service $service): void;
    public function getActiveForBookingForm(): Collection;
    public function findOrFail(int $id): Service;
    public function getPopularForMonth(CarbonInterface $date, int $limit = 5): Collection;
    public function toggleActive(Service $service): Service;
}
