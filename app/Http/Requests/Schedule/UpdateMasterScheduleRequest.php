<?php

namespace App\Http\Requests\Schedule;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateMasterScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'schedule' => [
                'required',
                'array',
            ],

            'schedule.*' => [
                'array',
            ],

            'schedule.*.is_working' => [
                'nullable',
                'boolean',
            ],

            'schedule.*.start_time' => [
                'nullable',
                'date_format:H:i',
            ],

            'schedule.*.end_time' => [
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

                $schedule =
                    $this->input(
                        'schedule',
                        []
                    );

                foreach ($schedule as $day => $data) {

                    $isWorking =
                        isset(
                            $data['is_working']
                        );

                    if (!$isWorking) {
                        continue;
                    }

                    $start =
                        $data['start_time']
                        ?? null;

                    $end =
                        $data['end_time']
                        ?? null;

                    if (!$start || !$end) {
                        continue;
                    }

                    if ($end <= $start) {
                        $validator
                            ->errors()
                            ->add(
                                "schedule.$day.end_time",
                                'Час завершення роботи має бути пізніше за час початку.'
                            );
                    }
                }
            }
        );
    }

    public function messages(): array
    {
        return [
            'schedule.required' =>
                'Не передано розклад майстра.',

            'schedule.array' =>
                'Некоректний формат розкладу.',

            'schedule.*.start_time.date_format' =>
                'Час початку має бути у форматі ГГ:ХХ.',

            'schedule.*.end_time.date_format' =>
                'Час завершення має бути у форматі ГГ:ХХ.',
        ];
    }
}
