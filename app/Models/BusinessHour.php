<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessHour extends Model
{
    protected $fillable = [
        'day_of_week',
        'start_time',
        'end_time',
        'is_working',
    ];

    protected function casts(): array
    {
        return [
            'is_working' => 'boolean',
        ];
    }
}
