<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MasterScheduleOverride extends Model
{
    protected $fillable = [
        'master_id',
        'date',
        'start_time',
        'end_time',
        'is_working',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_working' => 'boolean',
        ];
    }

    public function master(): BelongsTo
    {
        return $this->belongsTo(Master::class);
    }
}
