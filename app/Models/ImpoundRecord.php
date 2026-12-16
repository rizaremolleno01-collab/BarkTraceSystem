<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImpoundRecord extends Model
{
    protected $fillable = [
        'dog_id',
        'dog_name',
        'date_impounded',
        'location_found',
        'reason_for_impoundment',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'date_impounded' => 'date',
        ];
    }

    public function dog(): BelongsTo
    {
        return $this->belongsTo(Dog::class);
    }
}