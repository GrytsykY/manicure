<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        foreach ([
                     'reminder_time',
                     'overtime_start_time',
                     'overtime_end_time',
                 ] as $field) {

            $value = $this->input($field);

            if ($value) {
                $this->merge([
                    $field => substr($value, 0, 5),
                ]);
            }
        }

        $this->merge([
            'allow_overtime_booking' =>
                $this->boolean(
                    'allow_overtime_booking'
                ),
            'only_90_minute_services' => $this->boolean('only_90_minute_services'),
        ]);
    }

    public function rules(): array
    {
        return [
            'salon_name' => [
                'required',
                'string',
                'max:255',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:50',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'address' => [
                'nullable',
                'string',
                'max:255',
            ],

            'footer_text' => [
                'nullable',
                'string',
            ],

            'sms_sender' => [
                'nullable',
                'string',
                'max:50',
            ],

            'reminder_time' => [
                'required',
                'date_format:H:i',
            ],

            'allow_overtime_booking' => [
                'required',
                'boolean',
            ],

            'google_maps_embed' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'overtime_start_time' => [
                'required',
                'date_format:H:i',
            ],

            'overtime_end_time' => [
                'required',
                'date_format:H:i',
            ],

            'overtime_fee' => [
                'required',
                'numeric',
                'min:0',
                'max:999999.99',
            ],

            'booking_advance_days' => [
                'required',
                'integer',
                'min:1',
                'max:365',
            ],
            'only_90_minute_services' => [
                'required',
                'boolean',
            ],
        ];
    }

    public function withValidator(
        Validator $validator
    ): void {
        $validator->after(
            function (Validator $validator) {

                $map =
                    $this->input(
                        'google_maps_embed'
                    );

                if (!$map) {
                    return;
                }

                if (
                    str_contains(
                        $map,
                        '<iframe'
                    )
                ) {
                    if (
                        !preg_match(
                            '/src=["\']([^"\']+)["\']/i',
                            $map,
                            $matches
                        )
                    ) {
                        $validator
                            ->errors()
                            ->add(
                                'google_maps_embed',
                                'Не вдалося знайти посилання Google Maps у iframe-коді.'
                            );

                        return;
                    }

                    $map = $matches[1];
                }

                if (
                    !filter_var(
                        $map,
                        FILTER_VALIDATE_URL
                    )
                ) {
                    $validator
                        ->errors()
                        ->add(
                            'google_maps_embed',
                            'Некоректне посилання Google Maps.'
                        );

                    return;
                }

                if (
                    !str_starts_with(
                        $map,
                        'https://www.google.com/maps/embed'
                    )
                ) {
                    $validator
                        ->errors()
                        ->add(
                            'google_maps_embed',
                            'Дозволене тільки посилання Google Maps Embed.'
                        );
                }
            }
        );
    }

    public function googleMapsUrl(): ?string
    {
        $map =
            $this->input(
                'google_maps_embed'
            );

        if (!$map) {
            return null;
        }

        if (
            str_contains(
                $map,
                '<iframe'
            )
        ) {
            preg_match(
                '/src=["\']([^"\']+)["\']/i',
                $map,
                $matches
            );

            return $matches[1] ?? null;
        }

        return $map;
    }
}
