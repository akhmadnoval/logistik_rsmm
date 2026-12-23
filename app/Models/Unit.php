<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'group', 'qr_token', 'schedule_days', 'is_active'])]
class Unit extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'schedule_days' => 'array',
        ];
    }

    /**
     * Effective ISO weekday numbers (1=Mon..6=Sat) assigned to this unit.
     *
     * @return array<int, int>
     */
    public function effectiveScheduleDays(): array
    {
        if (! empty($this->schedule_days)) {
            return array_values(array_unique(array_map('intval', $this->schedule_days)));
        }

        return [1, 4];
    }

    /**
     * Check if the given ISO day of week (default today) is a routine request day for this unit.
     */
    public function isRoutineDayToday(?int $dayOfWeekIso = null): bool
    {
        $day = $dayOfWeekIso ?? now()->dayOfWeekIso;

        return in_array($day, $this->effectiveScheduleDays(), true);
    }

    /**
     * Human-readable schedule day names in Indonesian.
     */
    public function formattedScheduleDays(): string
    {
        $dayNames = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $labels = array_map(fn (int $d) => $dayNames[$d] ?? (string) $d, $this->effectiveScheduleDays());

        return implode(', ', $labels);
    }

    /**
     * Requests from this unit.
     */
    public function requests(): HasMany
    {
        return $this->hasMany(Request::class);
    }

    /**
     * Stock movements for this unit.
     */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Item quotas specific to this unit.
     */
    public function itemQuotas(): HasMany
    {
        return $this->hasMany(ItemQuota::class);
    }

    /**
     * Users assigned to this unit.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'unit_id');
    }
}
