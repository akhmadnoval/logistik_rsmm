<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

#[Fillable([
    'loan_no', 'asset_id', 'unit_id', 'borrower_name', 'borrower_phone',
    'purpose', 'status', 'requested_at', 'borrowed_at', 'due_return_at',
    'returned_at', 'condition_on_return', 'return_notes', 'handled_by',
])]
class AssetLoan extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'requested_at' => 'datetime',
            'borrowed_at' => 'datetime',
            'due_return_at' => 'date',
            'returned_at' => 'datetime',
        ];
    }

    /**
     * Generate sequential loan number e.g. PJM-20261205-0001.
     */
    public static function generateLoanNo(): string
    {
        $prefix = 'PJM-'.now()->format('Ymd').'-';

        return DB::transaction(function () use ($prefix) {
            $last = static::where('loan_no', 'like', $prefix.'%')
                ->lockForUpdate()
                ->orderByDesc('id')
                ->first();

            $seq = $last ? ((int) substr($last->loan_no, -4)) + 1 : 1;

            return $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
        });
    }

    /**
     * Asset being loaned.
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    /**
     * Unit borrowing the asset.
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * Staff who handled the loan.
     */
    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
