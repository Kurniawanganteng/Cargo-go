<?php

namespace App\Models;

use App\Enums\ExceptionSeverity;
use App\Enums\ExceptionStatus;
use App\Enums\ExceptionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentException extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_id',
        'type',
        'severity',
        'status',
        'notes',
        'detected_at',
        'resolved_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'type' => ExceptionType::class,
            'severity' => ExceptionSeverity::class,
            'status' => ExceptionStatus::class,
            'detected_at' => 'datetime',
            'resolved_at' => 'datetime',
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

    // ── Scopes ────────────────────────────────────────────

    public function scopeOpen($query)
    {
        return $query->where('status', '!=', ExceptionStatus::RESOLVED->value);
    }

    public function scopeResolved($query)
    {
        return $query->where('status', ExceptionStatus::RESOLVED->value);
    }

    // ── Helpers ───────────────────────────────────────────

    public function isResolved(): bool
    {
        return $this->status === ExceptionStatus::RESOLVED;
    }
}
