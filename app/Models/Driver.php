<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Driver extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'default_vehicle_id',
        'license_number',
        'license_expiry',
    ];

    protected $appends = [
        'license_expired',
    ];

    protected function casts(): array
    {
        return [
            'license_expiry' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function defaultVehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'default_vehicle_id');
    }

    public function orderAssignments(): HasMany
    {
        return $this->hasMany(OrderAssignment::class);
    }

    public function activeAssignment(): HasOne
    {
        return $this->hasOne(OrderAssignment::class)
            ->where('is_active', true)
            ->withDefault([]);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereHas('user', fn($q) => $q->where('is_active', true))
            ->whereNull('drivers.deleted_at');
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->whereDoesntHave('activeAssignment', function ($q) {
            $q->whereHas('order', function ($q2) {
                $q2->where('status', OrderStatus::ON_DELIVERY);
            });
        });
    }

    protected function licenseExpired(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->license_expiry?->isPast() ?? false,
        );
    }
}
