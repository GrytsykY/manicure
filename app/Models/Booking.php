<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'master_id',
        'service_id',

        // Ціни
        'service_price',
        'overtime_fee',
        'total_price',
        'is_overtime',

        'client_name',
        'client_phone',
        'client_email',

        'appointment_date',
        'appointment_start',
        'appointment_end',

        'status',
        'comment',
        'reminder_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'reminder_sent_at' => 'datetime',

            'service_price' => 'decimal:2',
            'overtime_fee' => 'decimal:2',
            'total_price' => 'decimal:2',

            'is_overtime' => 'boolean',
        ];
    }

    public function master(): BelongsTo
    {
        return $this->belongsTo(Master::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', [
            'cancelled',
            'no_show',
        ]);
    }

    public function scopeForDate($query, $date)
    {
        return $query->whereDate('appointment_date', $date);
    }
}
