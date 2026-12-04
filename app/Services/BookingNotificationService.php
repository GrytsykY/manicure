<?php

namespace App\Services;

use App\Models\Booking;

class BookingNotificationService
{
    public function __construct(
        protected SmsService $smsService
    ) {
    }

    public function sendCreatedSms(
        Booking $booking
    ): void {
        $booking->loadMissing('master');

        $smsText =
            "Ейфорія: ваш запис "
            . $booking->appointment_date->format('d.m.Y')
            . " о "
            . $booking->appointment_start
            . " Чекаємо на вас!";

        $this->smsService->send(
            $booking->client_phone,
            $smsText
        );
    }
}
