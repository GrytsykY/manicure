<?php

namespace App\Services;

use App\Models\Master;
use App\Repositories\Interfaces\MasterRepositoryInterface;
use App\Repositories\Interfaces\ServiceRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MasterManagementService
{
    public function __construct(
        protected MasterRepositoryInterface $masters,
        protected ServiceRepositoryInterface $services
    ) {
    }

    public function getAdminMasters(
        int $perPage = 15
    ) {
        return $this->masters
            ->paginateForAdmin($perPage);
    }

    public function getServicesForForm()
    {
        return $this->services
            ->getActiveForMasterForm();
    }

    public function getSelectedServiceIds(
        Master $master
    ): array {
        return $this->masters
            ->getSelectedServiceIds(
                $master
            );
    }

    public function create(
        array $data
    ): Master {
        $serviceIds =
            $data['services'] ?? [];

        unset(
            $data['services']
        );

        $data['sort_order'] =
            $data['sort_order'] ?? 0;

        if (
            isset($data['photo']) &&
            $data['photo']
            instanceof UploadedFile
        ) {
            $data['photo'] =
                $this->storePhoto(
                    $data['photo']
                );
        }

        try {
            return $this->masters
                ->createWithServices(
                    $data,
                    $serviceIds
                );
        } catch (\Throwable $e) {

            if (!empty($data['photo'])) {
                $this->deletePhoto(
                    $data['photo']
                );
            }

            throw $e;
        }
    }

    public function update(
        Master $master,
        array $data
    ): Master {
        $serviceIds =
            $data['services'] ?? [];

        unset(
            $data['services']
        );

        $data['sort_order'] =
            $data['sort_order'] ?? 0;

        $oldPhoto =
            $master->photo;

        $newPhoto = null;

        if (
            isset($data['photo']) &&
            $data['photo']
            instanceof UploadedFile
        ) {
            $newPhoto =
                $this->storePhoto(
                    $data['photo']
                );

            $data['photo'] =
                $newPhoto;
        }

        try {
            $master =
                $this->masters
                    ->updateWithServices(
                        $master,
                        $data,
                        $serviceIds
                    );
        } catch (\Throwable $e) {

            if ($newPhoto) {
                $this->deletePhoto(
                    $newPhoto
                );
            }

            throw $e;
        }

        if (
            $newPhoto &&
            $oldPhoto
        ) {
            $this->deletePhoto(
                $oldPhoto
            );
        }

        return $master;
    }

    public function delete(
        Master $master
    ): void {
        $photo =
            $master->photo;

        $this->masters
            ->deleteWithRelations(
                $master
            );

        if ($photo) {
            $this->deletePhoto(
                $photo
            );
        }
    }

    private function storePhoto(
        UploadedFile $photo
    ): string {
        return $photo->store(
            'masters',
            'public'
        );
    }

    private function deletePhoto(
        string $path
    ): void {
        Storage::disk('public')
            ->delete($path);
    }
}
