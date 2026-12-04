<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BookingFreeTimesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'master_id' => [
                'required',
                'integer',
                'exists:masters,id',
            ],

            'service_id' => [
                'required',
                'integer',
                'exists:services,id',
            ],

            'date' => [
                'required',
                'date',
            ],

            'booking_id' => [
                'nullable',
                'integer',
                'exists:bookings,id',
            ],
        ];
    }
}
