<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['request_id', 'item_id', 'custom_item_name', 'custom_unit', 'custom_notes', 'qty', 'qty_fulfilled'])]
class RequestItem extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'qty_fulfilled' => 'integer',
        ];
    }

    /**
     * Check if this row is a custom/non-catalog item request.
     */
    public function isCustom(): bool
    {
        return empty($this->item_id) && ! empty($this->custom_item_name);
    }

    /**
     * Get display name (catalog or custom).
     */
    public function displayName(): string
    {
        return $this->item->name ?? $this->custom_item_name ?? '-';
    }

    /**
     * Get unit of measure (catalog or custom).
     */
    public function displayUnit(): string
    {
        return $this->item->unit_of_measure ?? $this->custom_unit ?? 'pcs';
    }

    /**
     * Get category label (catalog or custom).
     */
    public function displayCategory(): string
    {
        return $this->item?->category?->name ?? ($this->isCustom() ? 'Non-Katalog / Usulan' : 'Logistik');
    }

    /**
     * The request this item belongs to.
     */
    public function request(): BelongsTo
    {
        return $this->belongsTo(Request::class);
    }

    /**
     * The item being requested.
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}
