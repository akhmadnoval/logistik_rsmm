<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'seq_no', 'name', 'inventory_no', 'serial_no',
    'brand', 'model', 'procurement_year', 'vendor', 'kemenkes_permit_no',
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
        ];
    }
}
