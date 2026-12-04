<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MasterDayOff extends Model
{
    protected $fillable = [
        'master_id',
        'date',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function master(): BelongsTo
    {
        return $this->belongsTo(Master::class);
    }
}
