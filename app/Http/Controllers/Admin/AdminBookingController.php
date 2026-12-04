<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BookingFreeTimesRequest;
use App\Http\Requests\Admin\BookingIndexRequest;
use App\Http\Requests\Admin\StoreBookingRequest;
use App\Http\Requests\Admin\UpdateBookingRequest;
use App\Models\Booking;
use App\Services\BookingCreationService;
use App\Services\BookingManagementService;
use App\Services\BookingService;
use App\Services\BookingUpdateService;

class AdminBookingController extends Controller
{
    public function __construct(
        protected BookingManagementService $bookingManagement,
        protected BookingService $bookingService,
        protected BookingCreationService $bookingCreationService,
        protected BookingUpdateService $bookingUpdateService
    ) {
    }

    /**
     * Список записів.
     */
    public function index(
        BookingIndexRequest $request
    ) {

        $bookings =
            $this->bookingManagement
                ->getAdminBookings(
                    $request->validated()
                );

        $masters =
            $this->bookingManagement
                ->getMasters();

        return view(
            'admin.bookings.index',
            compact(
                'bookings',
                'masters'
            )
        );
    }

    /**
     * Перегляд запису.
     */
    public function show(
        Booking $booking
    ) {
        $booking =
            $this->bookingManagement
                ->getBooking(
                    $booking
                );

        return view(
            'admin.bookings.show',
            compact('booking')
        );
    }

    /**
     * Форма створення.
     */
    public function create()
    {
        $masters =
            $this->bookingManagement
                ->getMasters();

        $services =
            $this->bookingManagement
                ->getServices();

        return view(
            'admin.bookings.create',
            compact(
                'masters',
                'services'
            )
        );
    }

    /**
     * Створення запису.
     */
    public function store(
        StoreBookingRequest $request
    ) {
        $booking =
            $this->bookingCreationService
                ->createFromAdmin(
                    $request->validated()
                );

        return redirect()
            ->route(
                'admin.bookings.show',
                $booking
            )
            ->with(
                'success',
                'Запис успішно створено та підтверджено.'
            )
            ->with(
                'booking_created',
                [
                    'date' =>
                        $booking
                            ->appointment_date
                            ->format('d.m.Y'),

                    'start' =>
                        $booking
                            ->appointment_start,

                    'end' =>
                        $booking
                            ->appointment_end,

                    'service' =>
                        $booking
                            ->service
                            ->name,

                    'master' =>
                        $booking
                            ->master
                            ->name,

                    'total_price' =>
                        (float)
                        $booking
                            ->total_price,

                    'overtime_fee' =>
                        (float)
                        $booking
                            ->overtime_fee,

                    'is_overtime' =>
                        (bool)
                        $booking
                            ->is_overtime,
                ]
            );
    }

    /**
     * Форма редагування.
     */
    public function edit(
        Booking $booking
    ) {
        $masters =
            $this->bookingManagement
                ->getMasters();

        $services =
            $this->bookingManagement
                ->getServices();

        $freeTimes =
            $this->bookingService
                ->getFreeTimes(
                    $booking->master,
                    $booking->service,
                    $booking
                        ->appointment_date
                        ->format('Y-m-d'),
                    $booking->id
                );

        return view(
            'admin.bookings.edit',
            compact(
                'booking',
                'masters',
                'services',
                'freeTimes'
            )
        );
    }

    /**
     * Оновлення запису.
     */
    public function update(
        UpdateBookingRequest $request,
        Booking $booking
    ) {
        $this->bookingUpdateService
            ->update(
                $booking,
                $request->validated()
            );

        return redirect()
            ->route(
                'admin.bookings.show',
                $booking
            )
            ->with(
                'success',
                'Запис успішно оновлено.'
            );
    }

    /**
     * Отримання вільного часу.
     */
    public function freeTimes(
        BookingFreeTimesRequest $request
    ) {
        $data =
            $request->validated();

        $master =
            $this->bookingManagement
                ->findMaster(
                    (int) $data['master_id']
                );

        $service =
            $this->bookingManagement
                ->findService(
                    (int) $data['service_id']
                );

        $freeTimes =
            $this->bookingService
                ->getFreeTimes(
                    $master,
                    $service,
                    $data['date'],
                    isset($data['booking_id'])
                        ? (int) $data['booking_id']
                        : null
                );

        return response()->json([
            'success' => true,
            'times' => $freeTimes->values(),
        ]);
    }

    /**
     * Видалення запису.
     */
    public function destroy(
        Booking $booking
    ) {
        $this->bookingManagement
            ->delete(
                $booking
            );

        return redirect()
            ->route(
                'admin.bookings.index'
            )
            ->with(
                'success',
                'Запис успішно видалено.'
            );
    }

    /**
     * Скасування запису.
     */
    public function cancel(
        Booking $booking
    ) {
        if (
            !$this->bookingManagement
                ->cancel($booking)
        ) {
            return back()
                ->with(
                    'error',
                    'Цей запис уже скасовано.'
                );
        }

        return back()
            ->with(
                'success',
                'Запис скасовано. SMS клієнту відправлено.'
            );
    }

    /**
     * Завершення запису.
     */
    public function complete(
        Booking $booking
    ) {
        if (
            !$this->bookingManagement
                ->complete($booking)
        ) {
            return back()
                ->with(
                    'error',
                    'Завершити можна тільки підтверджений запис.'
                );
        }

        return back()
            ->with(
                'success',
                'Запис позначено як завершений.'
            );
    }

    /**
     * Клієнт не прийшов.
     */
    public function noShow(
        Booking $booking
    ) {
        if (
            !$this->bookingManagement
                ->noShow($booking)
        ) {
            return back()
                ->with(
                    'error',
                    'Статус «Не прийшов» можна встановити тільки для підтвердженого запису.'
                );
        }

        return back()
            ->with(
                'success',
                'Запис позначено як «Не прийшов».'
            );
    }
}
