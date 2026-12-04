<?php

namespace App\Http\Requests\Schedule;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreScheduleExceptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => [
                'required',
                'in:day_off,override',
            ],

            'date' => [
                'required',
                'date',
            ],

            'start_time' => [
                'nullable',
                'date_format:H:i',
            ],

            'end_time' => [
                'nullable',
                'date_format:H:i',
            ],

            'reason' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }

    public function withValidator(
        Validator $validator
    ): void {
        $validator->after(
            function (Validator $validator) {

                if (
                    $this->input('type')
                    !== 'override'
                ) {
                    return;
                }

                $start =
                    $this->input(
                        'start_time'
                    );

                $end =
                    $this->input(
                        'end_time'
                    );

                if (!$start) {
                    $validator
                        ->errors()
                        ->add(
                            'start_time',
                            'Для зміни графіка потрібно вказати час початку.'
                        );
                }

                if (!$end) {
                    $validator
                        ->errors()
                        ->add(
                            'end_time',
                            'Для зміни графіка потрібно вказати час завершення.'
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
                            'end_time',
                            'Час завершення повинен бути пізніше часу початку.'
                        );
                }
            }
        );
    }

    public function messages(): array
    {
        return [
            'type.required' =>
                'Оберіть тип винятку.',

            'type.in' =>
                'Некоректний тип винятку.',

            'date.required' =>
                'Оберіть дату.',

            'date.date' =>
                'Некоректна дата.',

            'start_time.date_format' =>
                'Некоректний час початку.',

            'end_time.date_format' =>
                'Некоректний час завершення.',

            'reason.max' =>
                'Причина не може перевищувати 255 символів.',
        ];
    }
}
