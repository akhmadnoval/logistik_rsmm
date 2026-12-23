<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['category_id', 'name', 'unit_of_measure', 'stock', 'min_stock', 'batch_no', 'expired_at', 'available_days', 'is_active', 'condition'])]
class Item extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'available_days' => 'array',
            'is_active' => 'boolean',
            'stock' => 'integer',
            'min_stock' => 'integer',
            'expired_at' => 'date',
        ];
    }

    /**
     * Check if item is damaged or under repair.
     */
    public function isDamaged(): bool
    {
        return in_array($this->condition ?? 'baik', ['rusak', 'perbaikan'], true);
    }

    /**
     * Check if item has available stock and good condition.
     */
    public function isAvailableToRequest(): bool
    {
        return $this->is_active && $this->stock > 0 && ! $this->isDamaged();
    }

    /**
     * Check if item is already expired.
     */
    public function isExpired(): bool
    {
        return $this->expired_at && $this->expired_at->isPast();
    }

    /**
     * Check if item is near expiration date (default within 90 days).
     */
    public function isNearExpiry(int $days = 90): bool
    {
        return $this->expired_at && ! $this->isExpired() && now()->diffInDays($this->expired_at, false) <= $days;
    }

    /**
     * Category this item belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ItemCategory::class, 'category_id');
    }

    /**
     * Quotas for this item.
     */
    public function quotas(): HasMany
    {
        return $this->hasMany(ItemQuota::class);
    }

    /**
     * Stock movements for this item.
     */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Stock receipts for this item.
     */
    public function stockReceipts(): HasMany
    {
        return $this->hasMany(StockReceipt::class);
    }

    /**
     * Check if the item is available today based on available_days.
     */
    public function isAvailableToday(): bool
    {
        if ($this->available_days === null) {
            return true;
        }

        return in_array(now()->dayOfWeekIso, $this->available_days);
    }

    /**
     * Check if stock is below minimum threshold.
     */
    public function isBelowMinStock(): bool
    {
        return $this->stock <= $this->min_stock;
    }
}
