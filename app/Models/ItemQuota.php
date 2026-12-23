<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['item_id', 'unit_id', 'max_qty', 'period', 'show_to_unit'])]
class ItemQuota extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'max_qty' => 'integer',
            'show_to_unit' => 'boolean',
        ];
    }

    /**
     * Item this quota applies to.
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Unit this quota applies to (null = global).
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
