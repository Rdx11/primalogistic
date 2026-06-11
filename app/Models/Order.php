<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_code',
        'client_id',
        'material_type_id',
        'origin_address',
        'destination_address',
        'origin_lat',
        'origin_lng',
        'destination_lat',
        'destination_lng',
        'weight_kg',
        'notes',
        'status',
        'scheduled_at',
        'delivered_at',
        'created_by',
    ];

    protected $appends = [
        'is_overdue',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'scheduled_at' => 'datetime',
            'delivered_at' => 'datetime',
            'weight_kg' => 'decimal:2',
            'origin_lat' => 'decimal:8',
            'origin_lng' => 'decimal:8',
            'destination_lat' => 'decimal:8',
            'destination_lng' => 'decimal:8',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function materialType(): BelongsTo
    {
        return $this->belongsTo(MaterialType::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(OrderAssignment::class);
    }

    public function activeAssignment(): HasOne
    {
        return $this->hasOne(OrderAssignment::class)
            ->where('is_active', true)
            ->latestOfMany('assigned_at');
    }

    public function trackingLogs(): HasMany
    {
        return $this->hasMany(TrackingLog::class)->orderBy('created_at', 'asc');
    }

    public function latestTrackingLog(): HasOne
    {
        return $this->hasOne(TrackingLog::class)->latestOfMany();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', OrderStatus::PENDING);
    }

    public function scopeConfirmed(Builder $query): Builder
    {
        return $query->where('status', OrderStatus::CONFIRMED);
    }

    public function scopeOnDelivery(Builder $query): Builder
    {
        return $query->where('status', OrderStatus::ON_DELIVERY);
    }

    public function scopeDelivered(Builder $query): Builder
    {
        return $query->where('status', OrderStatus::DELIVERED);
    }

    public function scopeCancelled(Builder $query): Builder
    {
        return $query->where('status', OrderStatus::CANCELLED);
    }

    public function scopeByStatus(Builder $query, OrderStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeByClient(Builder $query, int $clientId): Builder
    {
        return $query->where('client_id', $clientId);
    }

    public function scopeScheduledBetween(Builder $query, Carbon $from, Carbon $to): Builder
    {
        return $query->whereBetween('scheduled_at', [$from, $to]);
    }

    protected function isOverdue(): Attribute
    {
        return Attribute::make(
            get: fn() => ! in_array($this->status, [OrderStatus::DELIVERED, OrderStatus::CANCELLED])
                && $this->scheduled_at?->isPast(),
        );
    }
}
