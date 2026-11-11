<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['request_id', 'item_id', 'qty', 'qty_fulfilled'])]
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
