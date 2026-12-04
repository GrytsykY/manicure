<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected bool $enabled;
    protected ?string $url;
    protected ?string $apiKey;
    protected string $sender;

    public function __construct()
    {
        $this->enabled = (bool) config('services.sms_fly.enabled', false);

        $this->url = config('services.sms_fly.url');

        $this->apiKey = config('services.sms_fly.api_key');

        $this->sender = config(
            'services.sms_fly.sender',
            'InfoCenter'
        );
    }

    public function send(string $phone, string $text): bool
    {
        /*
        |--------------------------------------------------------------------------
        | SMS вимкнені
        |--------------------------------------------------------------------------
        */

        if (!$this->enabled) {
            Log::info('SMS відправку пропущено: SMS_ENABLED=false', [
                'phone' => $phone,
            ]);

            return true;
        }

        /*
        |--------------------------------------------------------------------------
        | Перевірка налаштувань
        |--------------------------------------------------------------------------
        */

        if (!$this->url) {
            Log::error('SMS-fly URL не налаштований.');

            return false;
        }

        if (!$this->apiKey) {
            Log::error('SMS-fly API key не налаштований.');

            return false;
        }

        if (!$this->sender) {
            Log::error('SMS-fly sender не налаштований.');

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | Нормалізація номера
        |--------------------------------------------------------------------------
        */

        $phone = $this->normalizePhone($phone);

        /*
        |--------------------------------------------------------------------------
        | Відправка SMS
        |--------------------------------------------------------------------------
        */

        try {
            $response = Http::timeout(15)
                ->acceptJson()
                ->post($this->url, [
                    'auth' => [
                        'key' => $this->apiKey,
                    ],

                    'action' => 'SENDMESSAGE',

                    'data' => [
                        'recipient' => $phone,

                        'channels' => [
                            'sms',
                        ],

                        'sms' => [
                            'source' => $this->sender,
                            'ttl' => 300,
                            'flash' => 0,
                            'text' => $text,
                        ],
                    ],
                ]);

        } catch (\Throwable $e) {

            Log::error('SMS-fly connection error', [
                'message' => $e->getMessage(),
            ]);

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | HTTP помилка
        |--------------------------------------------------------------------------
        */

        if (!$response->successful()) {
            Log::error('SMS-fly HTTP error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | Відповідь API
        |--------------------------------------------------------------------------
        */

        $data = $response->json();

        if (($data['success'] ?? 0) != 1) {
            Log::error('SMS-fly API error', [
                'response' => $data,
            ]);

            return false;
        }

        return true;
    }

    protected function normalizePhone(string $phone): string
    {
        $phone = preg_replace(
            '/[^0-9+]/',
            '',
            $phone
        );

        if (str_starts_with($phone, '+')) {
            $phone = substr($phone, 1);
        }

        if (str_starts_with($phone, '0')) {
            $phone = '38' . $phone;
        }

        return $phone;
    }
}
