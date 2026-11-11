<?php

namespace App\Livewire\Admin;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class StockOpname extends Component
{
    use WithPagination;

    public ?int $selectedItemId = null;

    public ?Item $selectedItem = null;

    public ?int $physicalStock = null;

    public string $reasonCategory = 'Opname Fisik Rutin';

    public string $notes = '';

    public string $search = '';

    public string $categoryFilter = '';

    public bool $showModal = false;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function selectItem(int $itemId): void
    {
        $this->selectedItemId = $itemId;
        $this->selectedItem = Item::with('category')->find($itemId);
        $this->physicalStock = $this->selectedItem?->stock ?? 0;
        $this->notes = '';
        $this->reasonCategory = 'Opname Fisik Rutin';
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->selectedItemId = null;
        $this->selectedItem = null;
        $this->physicalStock = null;
        $this->resetValidation();
    }

    public function submitOpname(): void
    {
        if (! $this->selectedItem) {
            return;
        }

        $this->validate([
            'physicalStock' => 'required|integer|min:0',
            'reasonCategory' => 'required|string|max:100',
            'notes' => 'nullable|string|max:255',
        ], [
            'physicalStock.required' => 'Stok fisik hasil hitung wajib diisi.',
            'physicalStock.min' => 'Stok fisik tidak boleh kurang dari 0.',
        ]);

        $item = $this->selectedItem;
        $systemStock = $item->stock;
        $physicalStock = (int) $this->physicalStock;
        $difference = $physicalStock - $systemStock;

        if ($difference === 0) {
            session()->flash('info', "Stok fisik '{$item->name}' sudah sama persis dengan sistem ({$systemStock} {$item->unit_of_measure}). Tidak ada perubahan.");
            $this->closeModal();

            return;
        }

        DB::transaction(function () use ($item, $systemStock, $physicalStock, $difference) {
            $item->update(['stock' => $physicalStock]);

            $diffText = ($difference > 0 ? "+{$difference}" : "{$difference}");
            $ref = "Stock Opname: {$this->reasonCategory} (Sistem: {$systemStock} -> Fisik: {$physicalStock}, Selisih: {$diffText})";
            if ($this->notes) {
                $ref .= " - {$this->notes}";
            }

            StockMovement::create([
                'item_id' => $item->id,
                'type' => 'opname',
                'qty' => abs($difference),
                'unit_id' => null,
                'request_id' => null,
                'reference' => $ref,
                'created_by' => auth()->id(),
                'created_at' => now(),
            ]);
        });

        session()->flash('success', "Penyesuaian stok opname untuk '{$item->name}' berhasil disimpan. Stok fisik kini menjadi {$physicalStock} {$item->unit_of_measure}.");
        $this->closeModal();
    }

    public function render()
    {
        $categories = ItemCategory::orderBy('name')->get();

        $itemsQuery = Item::with('category')->where('is_active', true);
        if (! empty($this->categoryFilter)) {
            $itemsQuery->where('category_id', $this->categoryFilter);
        }
        if (! empty($this->search)) {
            $term = '%'.trim($this->search).'%';
            $itemsQuery->where('name', 'like', $term);
        }
        $items = $itemsQuery->orderBy('name')->paginate(10);

        $opnameHistories = StockMovement::with(['item', 'createdBy'])
            ->where('type', 'opname')
            ->latest('id')
            ->take(15)
            ->get();

        return view('livewire.admin.stock-opname', [
            'categories' => $categories,
            'items' => $items,
            'opnameHistories' => $opnameHistories,
        ])->layout('layouts.app', ['title' => 'Stock Opname Logistik']);
    }
}

