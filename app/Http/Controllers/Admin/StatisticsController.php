<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StatisticsIndexRequest;
use App\Services\StatisticsService;

class StatisticsController extends Controller
{
    public function __construct(
        protected StatisticsService $statisticsService
    ) {
    }

    public function index(
        StatisticsIndexRequest $request
    ) {
        $data = $request->validated();

        return view(
            'admin.statistics.index',
            $this->statisticsService
                ->getStatistics(
                    $data['from'] ?? null,
                    $data['to'] ?? null
                )
        );
    }
}
