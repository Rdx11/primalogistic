<?php

namespace App\Models;

use App\Enums\VehicleStatus;
use App\Enums\VehicleType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'plate_number',
        'type',
        'capacity_kg',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'type' => VehicleType::class,
            'status' => VehicleStatus::class,
            'capacity_kg' => 'decimal:2',
        ];
    }

    public function drivers(): HasMany
    {
        return $this->hasMany(Driver::class, 'default_vehicle_id');
    }

    public function orderAssignments(): HasMany
    {
        return $this->hasMany(OrderAssignment::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', VehicleStatus::AVAILABLE);
    }

    public function scopeByType(Builder $query, VehicleType $type): Builder
    {
        return $query->where('type', $type);
    }
}
