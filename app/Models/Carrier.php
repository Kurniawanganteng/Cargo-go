<?php

namespace App\Models;

use App\Enums\CarrierType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Carrier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'type',
        'contact_email',
        'contact_phone',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'type' => CarrierType::class,
            'is_active' => 'boolean',
        ];
    }

    // ── Relationships ─────────────────────────────────────

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    // ── Scopes ────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
