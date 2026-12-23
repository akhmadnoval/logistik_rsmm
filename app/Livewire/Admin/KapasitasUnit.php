<?php

namespace App\Livewire\Admin;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\ItemQuota;
use App\Models\RequestItem;
use App\Models\Setting;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class KapasitasUnit extends Component
{
    use WithPagination;

    public ?int $selectedUnitId = null;

    public string $search = '';

    public string $categoryFilter = '';

    public bool $onlyConfigured = false;

    public bool $showQuotaToUnit = true;

    /** @var array<int, string> */
    public array $maxQtyInputs = [];

    /** @var array<int, string> */
    public array $periodInputs = [];

    /** @var array<int, bool> */
    public array $showToUnitInputs = [];

    public function mount(): void
    {
        $this->showQuotaToUnit = Setting::getValue('show_quota_to_unit', '1') === '1';
        $this->selectedUnitId = Unit::where('is_active', true)->orderBy('name')->value('id');
        $this->loadUnitQuotas();
    }

    public function toggleShowQuotaToUnit(): void
    {
        $this->showQuotaToUnit = ! $this->showQuotaToUnit;
        Setting::setValue('show_quota_to_unit', $this->showQuotaToUnit ? '1' : '0');

        $statusText = $this->showQuotaToUnit ? 'ditampilkan' : 'disembunyikan';
        session()->flash('success', "Info batas kapasitas stok di form pengajuan unit sekarang {$statusText}.");
    }

    public function updatedSelectedUnitId(): void
    {
        $this->resetPage();
        $this->loadUnitQuotas();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatingOnlyConfigured(): void
    {
        $this->resetPage();
    }

    public function loadUnitQuotas(): void
    {
        $this->maxQtyInputs = [];
        $this->periodInputs = [];
        $this->showToUnitInputs = [];

        if (! $this->selectedUnitId) {
            return;
        }

        $quotas = ItemQuota::where('unit_id', $this->selectedUnitId)->get();

        foreach ($quotas as $quota) {
            $this->maxQtyInputs[$quota->item_id] = $quota->max_qty > 0 ? (string) $quota->max_qty : '';
            $this->periodInputs[$quota->item_id] = $quota->period;
            $this->showToUnitInputs[$quota->item_id] = (bool) $quota->show_to_unit;
        }
    }

    public function saveUnitCapacities(): void
    {
        if (! $this->selectedUnitId) {
            return;
        }

        $unit = Unit::findOrFail($this->selectedUnitId);
        $updated = 0;
        $removed = 0;

        DB::transaction(function () use (&$updated, &$removed): void {
            foreach ($this->maxQtyInputs as $itemId => $rawQty) {
                $itemId = (int) $itemId;
                $trimmed = trim((string) $rawQty);

                if ($trimmed === '' || (int) $trimmed <= 0) {
                    $existing = ItemQuota::where('item_id', $itemId)
                        ->where('unit_id', $this->selectedUnitId)
                        ->first();
                    if ($existing && $existing->max_qty > 0) {
                        if ($existing->show_to_unit) {
                            $existing->delete();
                        } else {
                            $existing->update(['max_qty' => 0]);
                        }
                        $removed++;
                    }

                    continue;
                }

                $period = $this->periodInputs[$itemId] ?? 'per_week';
                if (! in_array($period, ['per_week', 'per_request'], true)) {
                    $period = 'per_week';
                }

                $showToUnit = array_key_exists($itemId, $this->showToUnitInputs)
                    ? (bool) $this->showToUnitInputs[$itemId]
                    : true;

                ItemQuota::updateOrCreate(
                    [
                        'item_id' => $itemId,
                        'unit_id' => $this->selectedUnitId,
                    ],
                    [
                        'max_qty' => (int) $trimmed,
                        'period' => $period,
                        'show_to_unit' => $showToUnit,
                    ]
                );
                $updated++;
            }
        });

        $this->loadUnitQuotas();

        $msg = "Kapasitas stok unit {$unit->name} disimpan ({$updated} barang diatur";
        if ($removed > 0) {
            $msg .= ", {$removed} batas dihapus";
        }
        session()->flash('success', $msg.').');
    }

    public function clearItemQuota(int $itemId): void
    {
        if (! $this->selectedUnitId) {
            return;
        }

        ItemQuota::where('item_id', $itemId)
            ->where('unit_id', $this->selectedUnitId)
            ->delete();

        unset($this->maxQtyInputs[$itemId], $this->periodInputs[$itemId], $this->showToUnitInputs[$itemId]);
        session()->flash('success', 'Batas kapasitas barang untuk unit ini telah dihapus.');
    }

    public function toggleItemVisibility(int $itemId): void
    {
        if (! $this->selectedUnitId) {
            return;
        }

        $current = array_key_exists($itemId, $this->showToUnitInputs)
            ? (bool) $this->showToUnitInputs[$itemId]
            : true;

        $next = ! $current;
        $this->showToUnitInputs[$itemId] = $next;

        $quota = ItemQuota::where('item_id', $itemId)
            ->where('unit_id', $this->selectedUnitId)
            ->first();

        $item = Item::find($itemId);
        $itemName = $item?->name ?? 'Barang';
        $statusText = $next ? 'ditampilkan ke unit' : 'disembunyikan dari unit';

        if ($quota) {
            $quota->update(['show_to_unit' => $next]);
            session()->flash('success', "Info kapasitas {$itemName} sekarang {$statusText}.");

            return;
        }

        $rawQty = trim((string) ($this->maxQtyInputs[$itemId] ?? ''));
        $period = $this->periodInputs[$itemId] ?? 'per_week';
        if (! in_array($period, ['per_week', 'per_request'], true)) {
            $period = 'per_week';
        }

        ItemQuota::create([
            'item_id' => $itemId,
            'unit_id' => $this->selectedUnitId,
            'max_qty' => ($rawQty !== '' && (int) $rawQty > 0) ? (int) $rawQty : 0,
            'period' => $period,
            'show_to_unit' => $next,
        ]);

        session()->flash('success', "Info stok {$itemName} sekarang {$statusText}.");
    }

    public function render()
    {
        $units = Unit::where('is_active', true)->orderBy('name')->get();
        $selectedUnit = $this->selectedUnitId ? $units->firstWhere('id', $this->selectedUnitId) : null;
        $categories = ItemCategory::orderBy('name')->get();

        $query = Item::with('category')->where('is_active', true)->orderBy('name');

        if (! empty($this->categoryFilter)) {
            $query->where('category_id', $this->categoryFilter);
        }

        if (! empty($this->search)) {
            $term = '%'.trim($this->search).'%';
            $query->where('name', 'like', $term);
        }

        if ($this->onlyConfigured && $this->selectedUnitId) {
            $configuredIds = ItemQuota::where('unit_id', $this->selectedUnitId)
                ->where('max_qty', '>', 0)
                ->pluck('item_id');
            $query->whereIn('id', $configuredIds);
        }

        $items = $query->paginate(20);

        $usedThisWeek = [];
        if ($this->selectedUnitId) {
            $usedThisWeek = RequestItem::query()
                ->selectRaw('item_id, SUM(qty) as total_qty')
                ->whereNotNull('item_id')
                ->whereHas('request', function ($q): void {
                    $q->where('unit_id', $this->selectedUnitId)
                        ->where('is_cito', false)
                        ->whereBetween('submitted_at', [now()->startOfWeek(), now()->endOfWeek()]);
                })
                ->groupBy('item_id')
                ->pluck('total_qty', 'item_id')
                ->map(fn ($v): int => (int) $v)
                ->all();
        }

        $globalQuotas = ItemQuota::whereNull('unit_id')
            ->get()
            ->keyBy('item_id');

        $configuredCount = $this->selectedUnitId
            ? ItemQuota::where('unit_id', $this->selectedUnitId)->where('max_qty', '>', 0)->count()
            : 0;

        return view('livewire.admin.kapasitas-unit', [
            'units' => $units,
            'selectedUnit' => $selectedUnit,
            'categories' => $categories,
            'items' => $items,
            'usedThisWeek' => $usedThisWeek,
            'globalQuotas' => $globalQuotas,
            'configuredCount' => $configuredCount,
        ])->layout('layouts.app', ['title' => 'Kapasitas Stok Unit']);
    }
}
