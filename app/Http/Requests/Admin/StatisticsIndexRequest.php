<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StatisticsIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'from' => [
                'nullable',
                'date_format:Y-m-d',
            ],

            'to' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:from',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'from.date_format' =>
                'Дата початку має бути у форматі РРРР-ММ-ДД.',

            'to.date_format' =>
                'Дата завершення має бути у форматі РРРР-ММ-ДД.',

            'to.after_or_equal' =>
                'Дата завершення не може бути раніше дати початку.',
        ];
    }
}
