<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'seq_no', 'name', 'inventory_no', 'serial_no',
    'brand', 'model', 'procurement_year', 'vendor', 'kemenkes_permit_no',
    'condition', 'loan_status', 'borrowed_by_unit_id', 'borrowed_at',
])]
class Asset extends Model
{
    use SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'seq_no' => 'integer',
            'procurement_year' => 'integer',
            'borrowed_at' => 'datetime',
        ];
    }

    /**
     * The unit currently borrowing this asset.
     */
    public function borrowedByUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'borrowed_by_unit_id');
    }

    /**
     * Loan history for this asset.
     */
    public function loans(): HasMany
    {
        return $this->hasMany(AssetLoan::class);
    }

    /**
     * Check if asset can be borrowed (condition is baik and status is tersedia).
     */
    public function isAvailableForLoan(): bool
    {
        return ($this->condition ?? 'baik') === 'baik'
            && ($this->loan_status ?? 'tersedia') === 'tersedia';
    }
}
