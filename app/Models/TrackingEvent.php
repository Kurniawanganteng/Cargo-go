<?php

namespace App\Models;

use App\Enums\ShipmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrackingEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_id',
        'created_by',
        'status',
        'location_id',
        'custom_location_name',
        'latitude',
        'longitude',
        'description',
        'occurred_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ShipmentStatus::class,
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'occurred_at' => 'datetime',
        ];
    }

    // ── Relationships ─────────────────────────────────────

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    // ── Accessors ─────────────────────────────────────────

    public function getLocationNameAttribute(): string
    {
        if ($this->location) {
            return $this->location->name;
        }
        return $this->custom_location_name ?? 'Unknown Location';
    }

    public function getCoordinatesAttribute(): ?array
    {
        if ($this->latitude && $this->longitude) {
            return [
                'lat' => (float) $this->latitude,
                'lng' => (float) $this->longitude,
            ];
        }

        if ($this->location) {
            return [
                'lat' => (float) $this->location->latitude,
                'lng' => (float) $this->location->longitude,
            ];
        }

        return null;
    }
}
