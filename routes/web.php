<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminClientController;
use App\Http\Controllers\Admin\AdminMasterController;
use App\Http\Controllers\Admin\AdminScheduleController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\BusinessHourController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MasterScheduleController;
use App\Http\Controllers\Admin\MasterScheduleExceptionController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StatisticsController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\TestController;
use App\Models\Booking;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Головна
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/test', [TestController::class, 'test'])
    ->name('home');
/*
|--------------------------------------------------------------------------
| Майстри
|--------------------------------------------------------------------------
*/

Route::get('/masters', [MasterController::class, 'index'])
    ->name('masters.index');


/*
|--------------------------------------------------------------------------
| Запис
|--------------------------------------------------------------------------
*/

// Сторінка запису
Route::get('/booking', [BookingController::class, 'create'])
    ->name('bookings.create');

// Збереження запису
Route::post('/booking', [BookingController::class, 'store'])
    ->name('booking.store');

// Отримати майстрів для послуги
Route::get('/booking/masters/{service}', [BookingController::class, 'mastersByService'])
    ->name('booking.masters');

// Отримати вільний час
Route::get('/booking/free-times', [BookingController::class, 'freeTimes'])
    ->name('booking.free-times');

/*
|--------------------------------------------------------------------------
| Авторизація адміністратора
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.store');

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Адмін-панель
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/password', [AdminAuthController::class, 'showChangePassword'])
        ->name('password.edit');

    Route::put('/password', [AdminAuthController::class, 'updatePassword'])
        ->name('password.update');

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/schedule', [AdminScheduleController::class, 'index'])
        ->name('schedule.index');

    Route::get('/bookings', [AdminBookingController::class, 'index'])
        ->name('bookings.index');

    Route::get('/bookings/create', [AdminBookingController::class, 'create'])
        ->name('bookings.create');

    Route::post('/bookings', [AdminBookingController::class, 'store'])
        ->name('bookings.store');

    Route::get('/bookings/free-times', [BookingController::class, 'freeTimes'])
        ->name('bookings.free-times');

    Route::get('/bookings/{booking}/edit', [AdminBookingController::class, 'edit'])
        ->name('bookings.edit');

    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])
        ->name('bookings.show');

    Route::put('/bookings/{booking}', [AdminBookingController::class, 'update'])
        ->name('bookings.update');

    Route::put('/bookings/{booking}/cancel', [AdminBookingController::class, 'cancel'])
        ->name('bookings.cancel');

    Route::put('bookings/{booking}/complete', [AdminBookingController::class, 'complete'])
        ->name('bookings.complete');

    Route::put('bookings/{booking}/no-show', [AdminBookingController::class, 'noShow'])
        ->name('bookings.no-show');

    Route::delete('/bookings/{booking}', [AdminBookingController::class, 'destroy'])
        ->name('bookings.destroy');

    Route::resource('masters', AdminMasterController::class)
        ->except(['show']);

    Route::resource('services', AdminServiceController::class)
        ->except(['show']);

    Route::get('masters/{master}/schedule', [MasterScheduleController::class, 'edit'])
        ->name('masters.schedule.edit');

    Route::put('masters/{master}/schedule', [MasterScheduleController::class, 'update'])
        ->name('masters.schedule.update');

    Route::get('masters/{master}/schedule/exceptions', [MasterScheduleExceptionController::class, 'index'])
        ->name('masters.schedule.exceptions');

    Route::post('masters/{master}/schedule/exceptions', [MasterScheduleExceptionController::class, 'store'])
        ->name('masters.schedule.exceptions.store');

    Route::delete('masters/{master}/schedule/exceptions/day-off/{dayOff}', [MasterScheduleExceptionController::class, 'destroyDayOff'])
        ->name('masters.schedule.exceptions.day-off.destroy');

    Route::delete('masters/{master}/schedule/exceptions/override/{override}', [MasterScheduleExceptionController::class, 'destroyOverride'])
        ->name('masters.schedule.exceptions.override.destroy');

    Route::get('/clients', [AdminClientController::class, 'index'])
        ->name('clients.index');

    Route::get('/clients/show', [AdminClientController::class, 'show'])
        ->name('clients.show');

    Route::get('/settings', [SettingController::class, 'edit'])
        ->name('settings.edit');

    Route::put('/settings', [SettingController::class, 'update'])
        ->name('settings.update');

    Route::get('/statistics', [StatisticsController::class, 'index'])
        ->name('statistics.index');

    Route::get('/business-hours', [BusinessHourController::class, 'edit'])
        ->name('business-hours.edit');

    Route::put('/business-hours', [BusinessHourController::class, 'update'])
        ->name('business-hours.update');

    Route::patch('/services/{service}/toggle-active', [AdminServiceController::class, 'toggleActive'])
        ->name('services.toggle-active');

    Route::post('/notifications/{notification}/read', function ($notification) {

        $notification = auth()->user()
            ->notifications()
            ->whereKey($notification)
            ->firstOrFail();

        $bookingId = $notification->data['booking_id'] ?? null;

        $notification->markAsRead();

        if ($bookingId && Booking::whereKey($bookingId)->exists()) {
            return redirect()->route('admin.bookings.edit', $bookingId);
        }

        return redirect()->route('admin.bookings.index');

    })->name('notifications.read');

    Route::get('/notifications/unread', function () {

        $notifications = auth()->user()
            ->unreadNotifications()
            ->latest()
            ->take(8)
            ->get();

        return response()->json([
            'count' => auth()->user()
                ->unreadNotifications()
                ->count(),

            'notifications' => $notifications->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'title' => $notification->data['title'] ?? 'Нове сповіщення',
                    'client_name' => $notification->data['client_name'] ?? 'Клієнт',
                    'service' => $notification->data['service'] ?? '',
                    'master' => $notification->data['master'] ?? '',
                    'appointment_date' => $notification->data['appointment_date'] ?? '',
                    'appointment_start' => $notification->data['appointment_start'] ?? '',
                ];
            }),
        ]);

    })->name('notifications.unread');
});


