<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BookingIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => [
                'nullable',
                'string',
                'max:255',
            ],

            'date' => [
                'nullable',
                'date',
            ],

            'master_id' => [
                'nullable',
                'integer',
                'exists:masters,id',
            ],

            'status' => [
                'nullable',
                'in:pending,confirmed,completed,cancelled,no_show',
            ],

            'period' => [
                'nullable', 'in:today,all'
            ],
        ];
    }
}
