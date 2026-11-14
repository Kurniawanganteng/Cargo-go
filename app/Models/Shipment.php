<?php

namespace App\Models;

use App\Enums\ExceptionSeverity;
use App\Enums\ShipmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_number',
        'customer_id',
        'carrier_id',
        'origin_id',
        'destination_id',
        'current_status',
        'cargo_type',
        'weight_kg',
        'volume_cbm',
        'expected_departure',
        'expected_arrival',
        'estimated_arrival',
        'actual_departure',
        'actual_arrival',
        'is_delayed',
        'delay_hours',
        'delay_severity',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'current_status' => ShipmentStatus::class,
            'delay_severity' => ExceptionSeverity::class,
            'expected_departure' => 'datetime',
            'expected_arrival' => 'datetime',
            'estimated_arrival' => 'datetime',
            'actual_departure' => 'datetime',
            'actual_arrival' => 'datetime',
            'weight_kg' => 'decimal:2',
            'volume_cbm' => 'decimal:3',
            'delay_hours' => 'decimal:2',
            'is_delayed' => 'boolean',
        ];
    }

    // ── Relationships ─────────────────────────────────────

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function carrier(): BelongsTo
    {
        return $this->belongsTo(Carrier::class);
    }

    public function origin(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'origin_id');
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'destination_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function trackingEvents(): HasMany
    {
        return $this->hasMany(TrackingEvent::class)->orderBy('occurred_at', 'asc');
    }

    public function exceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class);
    }

    public function openExceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class)->where('status', '!=', 'RESOLVED');
    }

    // ── Scopes ────────────────────────────────────────────

    public function scopeForCustomer($query, int $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    public function scopeDelayed($query)
    {
        return $query->where('is_delayed', true);
    }

    public function scopeByStatus($query, ShipmentStatus $status)
    {
        return $query->where('current_status', $status->value);
    }

    public function scopeSearch($query, ?string $search)
    {
        if (empty($search)) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('shipment_number', 'like', "%{$search}%")
              ->orWhereHas('customer', fn($q) => $q->where('name', 'like', "%{$search}%"))
              ->orWhereHas('carrier', fn($q) => $q->where('name', 'like', "%{$search}%"));
        });
    }

    // ── Helpers ───────────────────────────────────────────

    public function isDelivered(): bool
    {
        return $this->current_status === ShipmentStatus::DELIVERED;
    }

    public function isEditable(): bool
    {
        return $this->current_status !== ShipmentStatus::DELIVERED;
    }

    public function latestTrackingEvent(): ?TrackingEvent
    {
        return $this->trackingEvents()->latest('occurred_at')->first();
    }

    public static function generateShipmentNumber(): string
    {
        $prefix = config('logistics.shipment_prefix', 'CT');
        $timestamp = now()->format('Ymd');
        $random = strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        return "{$prefix}-{$timestamp}-{$random}";
    }
}
