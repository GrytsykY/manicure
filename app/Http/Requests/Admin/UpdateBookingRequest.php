<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookingRequest extends FormRequest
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

            'client_name' => [
                'required',
                'string',
                'max:255',
            ],

            'client_phone' => [
                'required',
                'string',
                'max:30',
            ],

            'client_email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'appointment_date' => [
                'required',
                'date',
            ],

            'appointment_start' => [
                'required',
                'date_format:H:i',
            ],

            'status' => [
                'required',
                'in:confirmed,completed,cancelled,no_show',
            ],

            'comment' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }
}
