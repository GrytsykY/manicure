<?php

namespace App\Services;

use App\Models\Service;
use App\Repositories\Interfaces\ServiceRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ServiceManagementService
{
    public function __construct(
        protected ServiceRepositoryInterface $services
    ) {
    }

    /**
     * Список послуг для адмінки.
     */
    public function getAdminServices(
        int $perPage = 15
    ): LengthAwarePaginator {
        return $this->services
            ->paginateForAdmin($perPage);
    }

    /**
     * Створення послуги.
     */
    public function create(
        array $data
    ): Service {
        return $this->services
            ->create($data);
    }

    /**
     * Оновлення послуги.
     */
    public function update(
        Service $service,
        array $data
    ): Service {
        return $this->services
            ->update(
                $service,
                $data
            );
    }

    /**
     * Видалення послуги.
     *
     * Якщо на послугу вже є записи —
     * видаляти її не можна.
     */
    public function delete(
        Service $service
    ): bool {
        if (
            $this->services
                ->hasBookings($service)
        ) {
            return false;
        }

        $this->services
            ->delete($service);

        return true;
    }

    public function toggleActive(Service $service): Service
    {
        return $this->services->toggleActive($service);
    }
}
