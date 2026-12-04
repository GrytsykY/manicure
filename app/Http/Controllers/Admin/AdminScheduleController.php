<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ScheduleIndexRequest;
use App\Services\AdminScheduleService;

class AdminScheduleController extends Controller
{
    public function __construct(
        protected AdminScheduleService $scheduleService
    ) {
    }

    public function index(
        ScheduleIndexRequest $request
    ) {
        $data = $request->validated();

        $schedule = $this->scheduleService
            ->getSchedule(
                $data['date']
            );

        return view(
            'admin.schedule.index',
            [
                'date' =>
                    $schedule['date'],

                'masters' =>
                    $schedule['masters'],

                'bookings' =>
                    $schedule['bookings'],
            ]
        );
    }
}
