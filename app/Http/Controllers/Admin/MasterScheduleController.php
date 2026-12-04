<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Schedule\UpdateMasterScheduleRequest;
use App\Models\Master;
use App\Services\MasterScheduleService;

class MasterScheduleController extends Controller
{
    public function __construct(
        protected MasterScheduleService $scheduleService
    ) {
    }

    public function edit(
        Master $master
    ) {
        $schedules =
            $this->scheduleService
                ->getWeeklySchedule(
                    $master
                );

        $days = [
            1 => 'Понеділок',
            2 => 'Вівторок',
            3 => 'Середа',
            4 => 'Четвер',
            5 => 'П’ятниця',
            6 => 'Субота',
            7 => 'Неділя',
        ];

        return view(
            'admin.masters.schedule',
            compact(
                'master',
                'schedules',
                'days'
            )
        );
    }

    public function update(
        UpdateMasterScheduleRequest $request,
        Master $master
    ) {
        $validated =
            $request->validated();

        $this->scheduleService
            ->updateWeeklySchedule(
                $master,
                $validated['schedule']
            );

        return redirect()
            ->route(
                'admin.masters.schedule.edit',
                $master
            )
            ->with(
                'success',
                'Розклад майстра успішно збережено.'
            );
    }
}
