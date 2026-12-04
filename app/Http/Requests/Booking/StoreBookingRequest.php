<?php

namespace App\Http\Requests\Booking;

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

            'date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'start' => [
                'required',
                'date_format:H:i',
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

            'client_comment' => [
                'nullable',
                'string',
                'max:1000',
            ],

        ];
    }

    public function messages(): array
    {
        return [
            'master_id.required' =>
                'Оберіть майстра.',

            'service_id.required' =>
                'Оберіть послугу.',

            'date.required' =>
                'Оберіть дату.',

            'date.after_or_equal' =>
                'Дата запису не може бути в минулому.',

            'start.required' =>
                'Оберіть час.',

            'client_name.required' =>
                'Вкажіть ім’я.',

            'client_phone.required' =>
                'Вкажіть номер телефону.',
        ];
    }
}
