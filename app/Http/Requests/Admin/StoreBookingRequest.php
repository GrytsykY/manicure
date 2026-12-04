<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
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

            'appointment_end' => [
                'required',
                'date_format:H:i',
                'after:appointment_start',
            ],

            'comment' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'appointment_end.after' =>
                'Час завершення повинен бути пізніше часу початку.',
        ];
    }
}
