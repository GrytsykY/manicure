<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BusinessHour\UpdateBusinessHoursRequest;
use App\Services\BusinessHourService;

class BusinessHourController extends Controller
{
    public function __construct(
        protected BusinessHourService $businessHourService
    ) {
    }

    public function edit()
    {
        $hours =
            $this->businessHourService
                ->getForEdit();

        return view(
            'admin.business-hours.edit',
            compact('hours')
        );
    }

    public function update(
        UpdateBusinessHoursRequest $request
    ) {
        $validated =
            $request->validated();

        $this->businessHourService
            ->updateWeek(
                $validated['hours']
            );

        return back()->with(
            'success',
            'Графік роботи салону успішно збережено.'
        );
    }
}
