<?php

namespace App\Services;

use App\Models\Setting;
use App\Repositories\Interfaces\SettingRepositoryInterface;

class SettingService
{
    public function __construct(
        protected SettingRepositoryInterface $settings
    ) {
    }

    public function getForEdit(): Setting
    {
        return $this->settings
            ->getOrCreateDefaults();
    }

    public function update(
        array $data,
        ?string $googleMapsUrl
    ): Setting {
        $data['google_maps_embed'] =
            $googleMapsUrl;

        return $this->settings
            ->save($data);
    }
}
