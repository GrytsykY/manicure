<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'salon_name',
        'phone',
        'email',
        'address',
        'footer_text',
        'sms_sender',
        'reminder_time',
        'booking_advance_days',
        'allow_overtime_booking',
        'overtime_fee',
        'overtime_start_time',
        'overtime_end_time',
        'google_maps_embed',
        'only_90_minute_services',
    ];

    protected function casts(): array
    {
        return [
            'allow_overtime_booking' => 'boolean',
            'overtime_fee' => 'decimal:2',
            'booking_advance_days' => 'integer',
            'only_90_minute_services' => 'boolean',
        ];
    }
}
