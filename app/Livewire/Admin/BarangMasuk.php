<?php

namespace App\Livewire\Admin;

use App\Models\Asset;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\StockMovement;
use App\Models\StockReceipt;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class BarangMasuk extends Component
{
    use WithPagination;

    // Active Tab: 'habis_pakai' or 'inventaris'
    public string $activeTab = 'habis_pakai';

    // Modal popup visibility state
    public bool $showModal = false;

    // ─── Mode: Pilih Barang yang Ada vs Input Barang Baru ───
    public bool $is_new_item = false;

    // Fields for Existing Item
    public ?int $item_id = null;

    // Fields for New Item (if item not yet in catalog)
    public string $new_name = '';

    public ?int $new_category_id = null;

    public string $new_unit_of_measure = 'Pcs';

    public int $new_min_stock = 10;

    // Shared Fields for Barang Habis Pakai Receipt
    public int $qty = 10;

    public string $received_date = '';

    public string $supplier = '';

    public string $document_no = '';

    public string $notes = '';

    // Standar BMHP: Batch & Expiration Date
    public string $batch_no = '';

    public ?string $expired_at = null;

    // ─── Fields for Barang Inventaris (ASPAK 9 Parameter) ───
    public ?int $seq_no = null;

    public string $asset_name = '';

    public string $inventory_no = '';

    public string $serial_no = '';

    public string $brand = '';

    public string $model = '';

    public ?int $procurement_year = null;

    public string $vendor = '';

    public string $kemenkes_permit_no = '';

    // Search & Filter
    public string $search = '';

    public string $categoryFilter = '';

    public function mount(): void
    {
        $this->received_date = now()->toDateString();
        $this->procurement_year = (int) date('Y');
        $this->new_category_id = ItemCategory::first()?->id;
        $this->initAssetDefaults();
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->showModal = false;
        $this->resetPage();
        if ($tab === 'inventaris') {
            $this->initAssetDefaults();
        }
    }

    public function openModal(): void
    {
        $this->resetValidation();
        if ($this->activeTab === 'inventaris') {
            $this->initAssetDefaults();
        } else {
            $this->received_date = now()->toDateString();
        }
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetValidation();
    }

    public function toggleItemMode(bool $isNew): void
    {
        $this->is_new_item = $isNew;
        $this->resetValidation();
    }

    private function initAssetDefaults(): void
    {
        $maxSeq = Asset::max('seq_no') ?? 0;
        $this->seq_no = $maxSeq + 1;
        $this->inventory_no = 'INV-ASPAK-'.date('Y').'-'.str_pad((string) ($maxSeq + 1), 4, '0', STR_PAD_LEFT);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    /**
     * Submit Barang Habis Pakai (BMHP / ATK)
     * Supports both existing catalog item and newly registered item
     */
    public function submitHabisPakai(): void
    {
        if ($this->is_new_item) {
            // Validation for brand-new item
            $this->validate([
                'new_name' => 'required|string|max:150|unique:items,name',
                'new_category_id' => 'required|exists:item_categories,id',
                'new_unit_of_measure' => 'required|string|max:50',
                'new_min_stock' => 'required|integer|min:0',
                'qty' => 'required|integer|min:1',
                'received_date' => 'required|date',
                'batch_no' => 'nullable|string|max:100',
                'expired_at' => 'nullable|date',
                'supplier' => 'nullable|string|max:150',
                'document_no' => 'nullable|string|max:100',
                'notes' => 'nullable|string|max:255',
            ], [
                'new_name.required' => 'Nama barang baru wajib diisi.',
                'new_name.unique' => 'Nama barang ini sudah terdaftar di katalog.',
                'new_category_id.required' => 'Kategori barang wajib dipilih.',
                'new_unit_of_measure.required' => 'Satuan barang wajib diisi.',
                'qty.min' => 'Jumlah barang masuk minimal 1.',
                'received_date.required' => 'Tanggal penerimaan wajib diisi.',
            ]);

            DB::transaction(function () {
                // 1. Create new item in catalog
                $item = Item::create([
                    'category_id' => $this->new_category_id,
                    'name' => $this->new_name,
                    'unit_of_measure' => $this->new_unit_of_measure,
                    'stock' => $this->qty,
                    'min_stock' => $this->new_min_stock,
                    'batch_no' => $this->batch_no ?: null,
                    'expired_at' => $this->expired_at ?: null,
                    'is_active' => true,
                ]);

                // 2. Record StockReceipt
                StockReceipt::create([
                    'item_id' => $item->id,
                    'qty' => $this->qty,
                    'received_date' => $this->received_date,
                    'supplier' => $this->supplier ?: null,
                    'batch_no' => $this->batch_no ?: null,
                    'expired_at' => $this->expired_at ?: null,
                    'created_by' => auth()->id(),
                ]);

                // 3. Record StockMovement
                $ref = 'Penerimaan Awal (Barang Baru)';
                if ($this->batch_no) {
                    $ref .= " Batch: {$this->batch_no}";
                }
                if ($this->document_no) {
                    $ref .= " No. Dok: {$this->document_no}";
                }
                if ($this->supplier) {
                    $ref .= " (Supplier: {$this->supplier})";
                }
                if ($this->notes) {
                    $ref .= " - {$this->notes}";
                }

                StockMovement::create([
                    'item_id' => $item->id,
                    'type' => 'in',
                    'qty' => $this->qty,
                    'unit_id' => null,
                    'request_id' => null,
                    'reference' => $ref,
                    'created_by' => auth()->id(),
                    'created_at' => now(),
                ]);
            });

            session()->flash('success', "Barang baru '{$this->new_name}' berhasil didaftarkan ke katalog dan stok masuk sebanyak {$this->qty} {$this->new_unit_of_measure} telah dicatat!");
            $this->reset(['new_name', 'supplier', 'document_no', 'notes', 'batch_no', 'expired_at']);
            $this->qty = 10;
            $this->is_new_item = false;
            $this->showModal = false;
        } else {
            // Validation for existing catalog item
            $this->validate([
                'item_id' => 'required|exists:items,id',
                'qty' => 'required|integer|min:1',
                'received_date' => 'required|date',
                'batch_no' => 'nullable|string|max:100',
                'expired_at' => 'nullable|date',
                'supplier' => 'nullable|string|max:150',
                'document_no' => 'nullable|string|max:100',
                'notes' => 'nullable|string|max:255',
            ], [
                'item_id.required' => 'Barang habis pakai wajib dipilih. Atau centang "Barang Baru" jika belum ada di katalog.',
                'qty.min' => 'Jumlah barang masuk minimal 1.',
                'received_date.required' => 'Tanggal penerimaan wajib diisi.',
            ]);

            $item = Item::findOrFail($this->item_id);

            DB::transaction(function () use ($item) {
                $item->increment('stock', $this->qty);
                if ($this->batch_no || $this->expired_at) {
                    $item->update([
                        'batch_no' => $this->batch_no ?: $item->batch_no,
                        'expired_at' => $this->expired_at ?: $item->expired_at,
                    ]);
                }

                StockReceipt::create([
                    'item_id' => $item->id,
                    'qty' => $this->qty,
                    'received_date' => $this->received_date,
                    'supplier' => $this->supplier ?: null,
                    'batch_no' => $this->batch_no ?: null,
                    'expired_at' => $this->expired_at ?: null,
                    'created_by' => auth()->id(),
                ]);

                $ref = 'Penerimaan Habis Pakai';
                if ($this->batch_no) {
                    $ref .= " Batch: {$this->batch_no}";
                }
                if ($this->document_no) {
                    $ref .= " No. Dok: {$this->document_no}";
                }
                if ($this->supplier) {
                    $ref .= " (Supplier: {$this->supplier})";
                }
                if ($this->notes) {
                    $ref .= " - {$this->notes}";
                }

                StockMovement::create([
                    'item_id' => $item->id,
                    'type' => 'in',
                    'qty' => $this->qty,
                    'unit_id' => null,
                    'request_id' => null,
                    'reference' => $ref,
                    'created_by' => auth()->id(),
                    'created_at' => now(),
                ]);
            });

            session()->flash('success', "Stok {$item->name} berhasil ditambahkan sebanyak {$this->qty} {$item->unit_of_measure}.");
            $this->reset(['item_id', 'supplier', 'document_no', 'notes', 'batch_no', 'expired_at']);
            $this->qty = 10;
            $this->showModal = false;
        }

        $this->received_date = now()->toDateString();
    }

    /**
     * Submit Barang Inventaris (ASPAK 9 Parameter)
     */
    public function submitInventaris(): void
    {
        $this->validate([
            'seq_no' => 'required|integer|min:1',
            'asset_name' => 'required|string|max:150',
            'inventory_no' => 'required|string|max:100|unique:assets,inventory_no',
            'serial_no' => 'nullable|string|max:100|unique:assets,serial_no',
            'brand' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'procurement_year' => 'nullable|integer|digits:4',
            'vendor' => 'nullable|string|max:150',
            'kemenkes_permit_no' => 'nullable|string|max:100',
        ], [
            'seq_no.required' => 'Nomor urut pencatatan wajib diisi.',
            'asset_name.required' => 'Nama alat/aset inventaris wajib diisi.',
            'inventory_no.required' => 'Nomor inventaris RS wajib diisi.',
            'inventory_no.unique' => 'Nomor inventaris sudah pernah digunakan.',
            'serial_no.unique' => 'Nomor seri fisik sudah terdaftar.',
        ]);

        $asset = Asset::create([
            'seq_no' => $this->seq_no,
            'name' => $this->asset_name,
            'inventory_no' => $this->inventory_no,
            'serial_no' => $this->serial_no ?: null,
            'brand' => $this->brand ?: null,
            'model' => $this->model ?: null,
            'procurement_year' => $this->procurement_year,
            'vendor' => $this->vendor ?: null,
            'kemenkes_permit_no' => $this->kemenkes_permit_no ?: null,
        ]);

        $this->reset(['asset_name', 'serial_no', 'brand', 'model', 'vendor', 'kemenkes_permit_no']);
        $this->procurement_year = (int) date('Y');
        $this->initAssetDefaults();
        $this->showModal = false;

        session()->flash('success', "Barang inventaris/aset ASPAK {$asset->name} berhasil ditambahkan!");
    }

    public function render()
    {
        $items = Item::with('category')->where('is_active', true)->orderBy('name')->get();
        $categories = ItemCategory::orderBy('name')->get();
        $selectedItem = (! $this->is_new_item && $this->item_id) ? Item::find($this->item_id) : null;

        // Receipts for Habis Pakai
        $receiptsQuery = StockReceipt::with(['item.category', 'createdBy'])->latest('received_date');
        if (! empty($this->categoryFilter)) {
            $receiptsQuery->whereHas('item', fn ($q) => $q->where('category_id', $this->categoryFilter));
        }
        if (! empty($this->search) && $this->activeTab === 'habis_pakai') {
            $term = '%'.trim($this->search).'%';
            $receiptsQuery->where(function ($q) use ($term) {
                $q->where('supplier', 'like', $term)
                    ->orWhereHas('item', fn ($iq) => $iq->where('name', 'like', $term));
            });
        }
        $receipts = $receiptsQuery->paginate(10, ['*'], 'receipts_page');

        // Assets for Inventaris
        $assetsQuery = Asset::latest('id');
        if (! empty($this->search) && $this->activeTab === 'inventaris') {
            $term = '%'.trim($this->search).'%';
            $assetsQuery->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('inventory_no', 'like', $term)
                    ->orWhere('serial_no', 'like', $term)
                    ->orWhere('brand', 'like', $term)
                    ->orWhere('vendor', 'like', $term);
            });
        }
        $assets = $assetsQuery->paginate(10, ['*'], 'assets_page');

        return view('livewire.admin.barang-masuk', [
            'items' => $items,
            'categories' => $categories,
            'selectedItem' => $selectedItem,
            'receipts' => $receipts,
            'assets' => $assets,
        ])->layout('layouts.app', ['title' => 'Input Barang Masuk']);
    }
}
