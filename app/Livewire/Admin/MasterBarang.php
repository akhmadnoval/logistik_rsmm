<?php

namespace App\Livewire\Admin;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\ItemQuota;
use App\Models\Unit;
use Livewire\Component;
use Livewire\WithPagination;

class MasterBarang extends Component
{
    use WithPagination;

    public string $search = '';

    public string $categoryFilter = '';

    public bool $lowStockOnly = false;

    // Modal state
    public bool $showFormModal = false;

    public bool $showQuotaModal = false;

    public ?int $editingItemId = null;

    public ?Item $selectedItemForQuota = null;

    // Item Form Fields
    public string $name = '';

    public ?int $category_id = null;

    public string $unit_of_measure = 'Pcs';

    public int $stock = 0;

    public int $min_stock = 10;

    public string $batch_no = '';

    public ?string $expired_at = null;

    public array $available_days = []; // e.g. [1] for Monday

    public bool $is_active = true;

    // Quota Form Fields
    public ?int $quota_unit_id = null; // null for global quota

    public int $quota_max_qty = 1;

    public string $quota_period = 'per_request'; // 'per_request' or 'per_week'

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatingLowStockOnly(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetValidation();
        $this->editingItemId = null;
        $this->name = '';
        $this->category_id = ItemCategory::first()?->id;
        $this->unit_of_measure = 'Pcs';
        $this->stock = 0;
        $this->min_stock = 10;
        $this->batch_no = '';
        $this->expired_at = null;
        $this->available_days = [];
        $this->is_active = true;
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $this->resetValidation();
        $item = Item::findOrFail($id);
        $this->editingItemId = $item->id;
        $this->name = $item->name;
        $this->category_id = $item->category_id;
        $this->unit_of_measure = $item->unit_of_measure;
        $this->stock = $item->stock;
        $this->min_stock = $item->min_stock;
        $this->batch_no = $item->batch_no ?: '';
        $this->expired_at = $item->expired_at ? $item->expired_at->format('Y-m-d') : null;
        $this->available_days = $item->available_days ?? [];
        $this->is_active = (bool) $item->is_active;
        $this->showFormModal = true;
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->editingItemId = null;
    }

    public function openQuotaModal(int $itemId): void
    {
        $this->selectedItemForQuota = Item::with(['quotas.unit'])->findOrFail($itemId);
        $this->quota_unit_id = null;
        $this->quota_max_qty = 1;
        $this->quota_period = 'per_request';
        $this->showQuotaModal = true;
    }

    public function closeQuotaModal(): void
    {
        $this->showQuotaModal = false;
        $this->selectedItemForQuota = null;
    }

    public function addQuota(): void
    {
        if (! $this->selectedItemForQuota) {
            return;
        }

        $this->validate([
            'quota_max_qty' => 'required|integer|min:1',
            'quota_period' => 'required|in:per_request,per_week',
        ]);

        ItemQuota::updateOrCreate(
            [
                'item_id' => $this->selectedItemForQuota->id,
                'unit_id' => $this->quota_unit_id ?: null,
            ],
            [
                'max_qty' => $this->quota_max_qty,
                'period' => $this->quota_period,
            ]
        );

        $this->selectedItemForQuota = $this->selectedItemForQuota->fresh(['quotas.unit']);
        session()->flash('success', 'Aturan kuota berhasil disimpan.');
    }

    public function deleteQuota(int $quotaId): void
    {
        ItemQuota::where('id', $quotaId)->delete();
        if ($this->selectedItemForQuota) {
            $this->selectedItemForQuota = $this->selectedItemForQuota->fresh(['quotas.unit']);
        }
        session()->flash('success', 'Aturan kuota berhasil dihapus.');
    }

    public function saveItem(): void
    {
        $this->validate([
            'name' => 'required|string|max:150|unique:items,name,'.$this->editingItemId,
            'category_id' => 'required|exists:item_categories,id',
            'unit_of_measure' => 'required|string|max:50',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'batch_no' => 'nullable|string|max:100',
            'expired_at' => 'nullable|date',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Nama barang wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'unit_of_measure.required' => 'Satuan barang wajib diisi.',
        ]);

        $days = empty($this->available_days) ? null : array_map('intval', $this->available_days);

        if ($this->editingItemId) {
            $item = Item::findOrFail($this->editingItemId);
            $item->update([
                'name' => $this->name,
                'category_id' => $this->category_id,
                'unit_of_measure' => $this->unit_of_measure,
                'stock' => $this->stock,
                'min_stock' => $this->min_stock,
                'batch_no' => $this->batch_no ?: null,
                'expired_at' => $this->expired_at ?: null,
                'available_days' => $days,
                'is_active' => $this->is_active,
            ]);
            session()->flash('success', "Barang {$item->name} berhasil diperbarui.");
        } else {
            $item = Item::create([
                'name' => $this->name,
                'category_id' => $this->category_id,
                'unit_of_measure' => $this->unit_of_measure,
                'stock' => $this->stock,
                'min_stock' => $this->min_stock,
                'batch_no' => $this->batch_no ?: null,
                'expired_at' => $this->expired_at ?: null,
                'available_days' => $days,
                'is_active' => $this->is_active,
            ]);
            session()->flash('success', "Barang {$item->name} berhasil ditambahkan.");
        }

        $this->closeFormModal();
    }

    public function render()
    {
        $query = Item::with(['category', 'quotas.unit'])->orderBy('name');

        if (! empty($this->categoryFilter)) {
            $query->where('category_id', $this->categoryFilter);
        }

        if ($this->lowStockOnly) {
            $query->whereRaw('stock <= min_stock');
        }

        if (! empty($this->search)) {
            $term = '%'.trim($this->search).'%';
            $query->where('name', 'like', $term);
        }

        $items = $query->paginate(15);
        $categories = ItemCategory::orderBy('name')->get();
        $units = Unit::where('is_active', true)->orderBy('name')->get();

        return view('livewire.admin.master-barang', [
            'items' => $items,
            'categories' => $categories,
            'units' => $units,
        ])->layout('layouts.app', ['title' => 'Master Barang & Kuota']);
    }
}
