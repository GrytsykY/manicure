<?php

namespace App\Http\Requests\BusinessHour;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateBusinessHoursRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hours' => [
                'required',
                'array',
            ],

            'hours.*' => [
                'array',
            ],

            'hours.*.is_working' => [
                'nullable',
                'boolean',
            ],

            'hours.*.start_time' => [
                'nullable',
                'date_format:H:i',
            ],

            'hours.*.end_time' => [
                'nullable',
                'date_format:H:i',
            ],
        ];
    }

    public function withValidator(
        Validator $validator
    ): void {
        $validator->after(
            function (Validator $validator) {

                $hours =
                    $this->input(
                        'hours',
                        []
                    );

                foreach ($hours as $day => $data) {

                    $isWorking =
                        ($data['is_working'] ?? '0') === '1'
                        || ($data['is_working'] ?? false) === true
                        || ($data['is_working'] ?? 0) === 1;

                    if (!$isWorking) {
                        continue;
                    }

                    $start =
                        $data['start_time']
                        ?? null;

                    $end =
                        $data['end_time']
                        ?? null;

                    if (!$start) {
                        $validator
                            ->errors()
                            ->add(
                                "hours.$day.start_time",
                                'Вкажіть початок робочого дня.'
                            );
                    }

                    if (!$end) {
                        $validator
                            ->errors()
                            ->add(
                                "hours.$day.end_time",
                                'Вкажіть кінець робочого дня.'
                            );
                    }

                    if (
                        $start &&
                        $end &&
                        $start >= $end
                    ) {
                        $validator
                            ->errors()
                            ->add(
                                "hours.$day.end_time",
                                'Кінець робочого дня повинен бути пізніше початку.'
                            );
                    }
                }
            }
        );
    }
}
