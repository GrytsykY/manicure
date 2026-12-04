<?php

namespace App\Providers;

use App\Models\BusinessHour;
use App\Models\Setting;
use App\Repositories\BookingRepository;
use App\Repositories\BusinessHourRepository;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Repositories\Interfaces\BusinessHourRepositoryInterface;
use App\Repositories\Interfaces\MasterRepositoryInterface;
use App\Repositories\Interfaces\MasterScheduleExceptionRepositoryInterface;
use App\Repositories\Interfaces\MasterScheduleRepositoryInterface;
use App\Repositories\Interfaces\ServiceRepositoryInterface;
use App\Repositories\Interfaces\SettingRepositoryInterface;
use App\Repositories\MasterRepository;
use App\Repositories\MasterScheduleExceptionRepository;
use App\Repositories\MasterScheduleRepository;
use App\Repositories\ServiceRepository;
use App\Repositories\SettingRepository;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            BookingRepositoryInterface::class,
            BookingRepository::class
        );

        $this->app->bind(
            MasterRepositoryInterface::class,
            MasterRepository::class
        );

        $this->app->bind(
            ServiceRepositoryInterface::class,
            ServiceRepository::class
        );

        $this->app->bind(
            SettingRepositoryInterface::class,
            SettingRepository::class
        );

        $this->app->bind(
            MasterScheduleRepositoryInterface::class,
            MasterScheduleRepository::class
        );

        $this->app->bind(
            MasterScheduleExceptionRepositoryInterface::class,
            MasterScheduleExceptionRepository::class
        );

        $this->app->bind(
            BusinessHourRepositoryInterface::class,
            BusinessHourRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $view->with(
                'settings',
                Setting::first()
            );

            $view->with(
                'businessHours',
                BusinessHour::query()
                    ->orderBy('day_of_week')
                    ->get()
            );
        });
    }
}
