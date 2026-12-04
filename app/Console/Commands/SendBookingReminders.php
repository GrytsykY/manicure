<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Setting;
use App\Services\SmsService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendBookingReminders extends Command
{
    protected $signature = 'bookings:send-reminders';

    protected $description = 'Відправляє SMS-нагадування клієнтам за день до прийому';

    public function handle(SmsService $smsService): int
    {
        /*
         * Отримуємо налаштування салону.
         */
        $settings = Setting::first();

        if (!$settings) {
            $this->error('Налаштування салону не знайдені.');

            return self::FAILURE;
        }

        /*
         * Час, встановлений в адмінці.
         */
        $reminderTime = substr($settings->reminder_time, 0, 5);

        $currentTime = now();

        // Перевіряємо, чи настав час надсилання
        if ($currentTime->format('H:i') < $reminderTime) {
            $this->info(
                'Ще не час відправляти SMS. '
                . 'Налаштований час: '
                . $reminderTime
            );

            return self::SUCCESS;
        }

        /*
         * Запускаємо відправку тільки після
         * встановленого часу.
         *
         * Наприклад:
         * reminder_time = 10:00
         *
         * о 09:55 — нічого не робимо
         * о 10:00 — відправляємо
         * о 10:05 — reminder_sent_at вже заповнений,
         *           тому повторно SMS не піде.
         */
//        if ($currentTime->format('H:i') < $reminderTime->format('H:i')) {
//
//            $this->info(
//                'Ще не час відправляти нагадування. '
//                . 'Налаштований час: '
//                . $reminderTime->format('H:i')
//            );
//
//            return self::SUCCESS;
//        }

        /*
         * Завтрашня дата.
         */
        $tomorrow = Carbon::tomorrow();

        /*
         * Знаходимо тільки підтверджені записи
         * на завтра, яким ще не відправляли SMS.
         */
        $bookings = Booking::query()
            ->with([
                'master',
                'service',
            ])
            ->whereDate('appointment_date', $tomorrow)
            ->where('status', 'confirmed')
            ->whereNull('reminder_sent_at')
            ->get();

        $this->info(
            "Знайдено записів для нагадування: {$bookings->count()}"
        );

        foreach ($bookings as $booking) {

            $smsText =
                "Ейфорія: нагадуємо ваш запис "
                . $tomorrow->format('d.m.Y')
                . " о "
                . Carbon::parse($booking->appointment_start)->format('H:i')
                . ". Чекаємо на вас!";

            try {

                $sent = $smsService->send(
                    $booking->client_phone,
                    $smsText
                );

                if ($sent) {

                    /*
                     * Запам'ятовуємо, що SMS вже відправлено.
                     */
                    $booking->update([
                        'reminder_sent_at' => now(),
                    ]);

                    $this->info(
                        "SMS відправлено: {$booking->client_name}"
                    );

                } else {

                    $this->error(
                        "Не вдалося відправити SMS: {$booking->client_name}"
                    );
                }

            } catch (\Throwable $e) {

                Log::error(
                    'Помилка відправки SMS-нагадування',
                    [
                        'booking_id' => $booking->id,
                        'phone' => $booking->client_phone,
                        'error' => $e->getMessage(),
                    ]
                );

                $this->error(
                    "Помилка для запису #{$booking->id}: "
                    . $e->getMessage()
                );
            }
        }

        return self::SUCCESS;
    }
}

