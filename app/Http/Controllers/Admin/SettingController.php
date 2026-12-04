<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\UpdateSettingRequest;
use App\Services\SettingService;

class SettingController extends Controller
{
    public function __construct(
        protected SettingService $settingService
    ) {
    }

    public function edit()
    {
        $settings =
            $this->settingService
                ->getForEdit();

        return view(
            'admin.settings.edit',
            compact('settings')
        );
    }

    public function update(
        UpdateSettingRequest $request
    ) {
        $this->settingService
            ->update(
                $request->validated(),
                $request->googleMapsUrl()
            );

        return back()->with(
            'success',
            'Налаштування успішно збережено.'
        );
    }
}
