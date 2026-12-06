<?php

namespace App\Repositories;

use App\Models\Setting;
use App\Repositories\Interfaces\SettingRepositoryInterface;

class SettingRepository
    implements SettingRepositoryInterface
{
    public function get(): ?Setting
    {
        return Setting::query()
            ->first();
    }

    public function getOrCreateDefaults(): Setting
    {
        return Setting::query()
            ->firstOrCreate(
                [],
                [
                    'salon_name' =>
                        'Ейфорія',

                    'reminder_time' =>
                        '10:00',

                    'overtime_start_time' =>
                        '07:00',

                    'overtime_end_time' =>
                        '21:00',

                    'overtime_fee' =>
                        100,

                    'allow_overtime_booking' =>
                        false,

                    'only_90_minute_services' => false,
                ]
            );
    }

    public function save(array $data): Setting
    {
        $settings =
            $this->get();

        if (!$settings) {
            $settings =
                new Setting();
        }

        $settings->fill(
            $data
        );

        $settings->save();

        return $settings;
    }
}
