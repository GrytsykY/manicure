<?php

namespace App\Http\Controllers;

use App\Http\Requests\Booking\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Master;
use App\Models\Service;
use App\Models\Setting;
use App\Services\BookingCreationService;
use App\Services\BookingService;
use App\Services\SmsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function freeTimes(
        Request $request,
        BookingService $bookingService
    ): JsonResponse {
        $validated = $request->validate([
            'master_id' => ['required', 'integer', 'exists:masters,id'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'date' => ['required', 'date'],
        ]);

        $master = Master::query()
            ->where('is_active', true)
            ->findOrFail($validated['master_id']);

        $service = Service::query()
            ->where('is_active', true)
            ->findOrFail($validated['service_id']);

        $settings = Setting::first();

        if (
            $settings?->only_90_minute_services &&
            (int) $service->duration !== 90
        ) {
            return response()->json([
                'message' => 'Зараз доступні тільки послуги тривалістю 90 хвилин.',
                'times' => [],
            ], 422);
        }

        if (!$master->services()->whereKey($service->id)->exists()) {
            return response()->json([
                'message' => 'Цей майстер не виконує вибрану послугу.',
                'times' => [],
            ], 422);
        }

        $times = $bookingService->getFreeTimes(
            $master,
            $service,
            $validated['date']
        );

        /*
         * Отримуємо доплату для відображення
         * клієнту у браузері.
         */

        $overtimeFee = $settings?->allow_overtime_booking
            ? (float) ($settings->overtime_fee ?? 0)
            : 0;

        /*
         * Додаємо до кожного слоту:
         *
         * price       — кінцева ціна
         * service_price — звичайна ціна
         * overtime_fee — доплата
         */
        $times = $times->map(function (array $time) use (
            $service,
            $overtimeFee
        ) {
            $servicePrice = (float) $service->price;

            $fee = $time['is_overtime']
                ? $overtimeFee
                : 0;

            return [
                'start' => $time['start'],
                'end' => $time['end'],
                'is_overtime' => $time['is_overtime'],
                'service_price' => $servicePrice,
                'overtime_fee' => $fee,
                'price' => $servicePrice + $fee,
            ];
        });

        return response()->json([
            'times' => $times->values(),
        ]);
    }

    public function mastersByService(
        Service $service
    ): JsonResponse {
        $settings = Setting::first();

        if (
            $settings?->only_90_minute_services &&
            (int) $service->duration !== 90
        ) {
            return response()->json([
                'message' => 'Зараз доступні тільки послуги тривалістю 90 хвилин.',
                'masters' => [],
            ], 422);
        }

        $masters = $service->masters()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get([
                'masters.id',
                'masters.name',
                'masters.description',
            ])
            ->map(function ($master) {
                return [
                    'id' => $master->id,
                    'name' => $master->name,
                    'description' => $master->description,
                ];
            })
            ->values();

        return response()->json([
            'masters' => $masters,
        ]);
    }

    public function create()
    {
        $settings = Setting::first();

        $query = Service::query()
            ->where('is_active', true);

        if ($settings?->only_90_minute_services) {
            $query->where('duration', 90);
        }

        $services = $query
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('bookings.create', compact('services'));
    }

    public function store(
        StoreBookingRequest $request,
        BookingCreationService $bookingCreationService
    ): JsonResponse {
        $booking = $bookingCreationService->createFromClient(
            $request->validated()
        );

        return response()->json([
            'message' => 'Запис успішно створено.',

            'booking' => [
                'id' => $booking->id,

                'date' =>
                    $booking->appointment_date
                        ->format('d.m.Y'),

                'start' =>
                    $booking->appointment_start,

                'end' =>
                    $booking->appointment_end,

                'service' =>
                    $booking->service->name,

                'master' =>
                    $booking->master->name,

                'service_price' =>
                    (float) $booking->service_price,

                'overtime_fee' =>
                    (float) $booking->overtime_fee,

                'total_price' =>
                    (float) $booking->total_price,

                'is_overtime' =>
                    (bool) $booking->is_overtime,
            ],
        ], 201);
    }
}
