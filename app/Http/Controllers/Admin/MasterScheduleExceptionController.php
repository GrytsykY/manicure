<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Schedule\StoreScheduleExceptionRequest;
use App\Models\Master;
use App\Models\MasterDayOff;
use App\Models\MasterScheduleOverride;
use App\Services\MasterScheduleExceptionService;

class MasterScheduleExceptionController extends Controller
{
    public function __construct(
        protected MasterScheduleExceptionService $exceptionService
    ) {
    }

    public function index(
        Master $master
    ) {
        $data =
            $this->exceptionService
                ->getForMaster(
                    $master
                );

        $daysOff =
            $data['daysOff'];

        $overrides =
            $data['overrides'];

        return view(
            'admin.masters.schedule-exceptions',
            compact(
                'master',
                'daysOff',
                'overrides'
            )
        );
    }

    public function store(
        StoreScheduleExceptionRequest $request,
        Master $master
    ) {
        $message =
            $this->exceptionService
                ->store(
                    $master,
                    $request->validated()
                );

        return redirect()
            ->route(
                'admin.masters.schedule.exceptions',
                $master
            )
            ->with(
                'success',
                $message
            );
    }

    public function destroyDayOff(
        Master $master,
        MasterDayOff $dayOff
    ) {
        $this->exceptionService
            ->deleteDayOff(
                $master,
                $dayOff
            );

        return back()
            ->with(
                'success',
                'Вихідний видалено.'
            );
    }

    public function destroyOverride(
        Master $master,
        MasterScheduleOverride $override
    ) {
        $this->exceptionService
            ->deleteOverride(
                $master,
                $override
            );

        return back()
            ->with(
                'success',
                'Зміну графіка видалено.'
            );
    }
}
