<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dog extends Model
{
    use HasFactory;

    protected $fillable = [
        'qr_code',
        'dog_name',
        'breed',
        'age',
        'gender',
        'color',
        'image',
        'date_impounded',
        'location_found',
        'description',
        'dog_status',
        'capture_location',
        'apprehension_date',
        'cage_number',
        'owner_name',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date_impounded' => 'date',
            'apprehension_date' => 'datetime',
            'age' => 'integer',
            'status' => 'integer',
        ];
    }

    public function adoptionRequests(): HasMany
    {
        return $this->hasMany(AdoptionRequest::class);
    }

    public function impoundRecords(): HasMany
    {
        return $this->hasMany(ImpoundRecord::class);
    }
}