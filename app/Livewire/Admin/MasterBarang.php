<?php

namespace App\Livewire\Admin;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\ItemQuota;
use App\Models\RequestItem;
use App\Models\StockMovement;
use App\Models\StockReceipt;
use App\Models\Unit;
use App\Services\CsvService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MasterBarang extends Component
{
    use WithFileUploads;
    use WithPagination;

    public string $search = '';

    public string $categoryFilter = '';

    public bool $lowStockOnly = false;

    // Modal state
    public bool $showFormModal = false;

    public bool $showQuotaModal = false;

    public bool $showImportModal = false;

    public bool $showOpnameModal = false;

    public mixed $csvFile = null;

    public bool $replaceExisting = false;

    public ?int $editingItemId = null;

    public ?Item $selectedItemForQuota = null;

    public ?Item $selectedItemForOpname = null;

    // Opname / Penyesuaian Fisik Fields
    public ?int $physicalStock = null;

    public string $opnameReasonCategory = 'Opname Fisik Rutin Akhir Bulan';

    public string $opnameNotes = '';

    // Item Form Fields
    public string $name = '';

    public ?int $category_id = null;

    public string $unit_of_measure = 'Pcs';

    public int $stock = 0;

    public int $min_stock = 10;

    public string $batch_no = '';

    public ?string $expired_at = null;

    public bool $is_active = true;

    public string $condition = 'baik'; // 'baik', 'rusak', 'perbaikan'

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
        $this->is_active = true;
        $this->condition = 'baik';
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
        $this->is_active = (bool) $item->is_active;
        $this->condition = $item->condition ?? 'baik';
        $this->showFormModal = true;
    }

    public function updateCondition(int $itemId, string $condition): void
    {
        if (! in_array($condition, ['baik', 'rusak', 'perbaikan'], true)) {
            return;
        }

        $item = Item::findOrFail($itemId);
        $item->update(['condition' => $condition]);
        session()->flash('success', "Kondisi barang {$item->name} diubah menjadi ".ucfirst($condition).'.');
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
            'condition' => 'required|in:baik,rusak,perbaikan',
        ], [
            'name.required' => 'Nama barang wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'unit_of_measure.required' => 'Satuan barang wajib diisi.',
        ]);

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
                'available_days' => null,
                'is_active' => $this->is_active,
                'condition' => $this->condition,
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
                'available_days' => null,
                'is_active' => $this->is_active,
                'condition' => $this->condition,
            ]);
            session()->flash('success', "Barang {$item->name} berhasil ditambahkan.");
        }

        $this->closeFormModal();
    }

    public function openImportModal(): void
    {
        $this->reset(['csvFile', 'replaceExisting']);
        $this->resetValidation();
        $this->showImportModal = true;
    }

    public function closeImportModal(): void
    {
        $this->reset(['csvFile', 'replaceExisting', 'showImportModal']);
        $this->resetValidation();
    }

    public function downloadTemplate(): StreamedResponse
    {
        return CsvService::streamTemplate(
            'template-master-barang-rsmm.csv',
            ['nama_barang', 'kategori', 'satuan', 'stok', 'min_stok', 'no_batch', 'expired_at', 'kondisi'],
            [
                ['Spuit 3cc Terumo', 'Barang Habis Pakai Medis (BMHP)', 'Pcs', '150', '30', 'TRM-3CC-2601', '2028-06-30', 'baik'],
                ['Kertas HVS A4 70gr', 'Alat Tulis Kantor (ATK)', 'Rim', '25', '5', '', '', 'baik'],
            ],
        );
    }

    public function importCsv(): void
    {
        $this->validate([
            'csvFile' => 'required|file|mimes:csv,txt|max:5120',
        ], [
            'csvFile.required' => 'Pilih file CSV terlebih dahulu.',
            'csvFile.mimes' => 'Format file harus berupa .csv atau .txt.',
            'csvFile.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $rows = CsvService::parseFile($this->csvFile->getRealPath());

        if (count($rows) === 0) {
            $this->addError('csvFile', 'File CSV kosong atau format header tidak valid.');

            return;
        }

        $created = 0;
        $updated = 0;
        $removed = 0;

        DB::transaction(function () use ($rows, &$created, &$updated, &$removed): void {
            $importedIds = [];
            $userId = Auth::id();

            foreach ($rows as $row) {
                $name = trim((string) ($row['nama_barang'] ?? ''));

                if ($name === '') {
                    continue;
                }

                $categoryName = trim((string) ($row['kategori'] ?? '')) ?: 'Barang Habis Pakai Medis (BMHP)';
                $unitOfMeasure = trim((string) ($row['satuan'] ?? '')) ?: 'Pcs';
                $stock = max(0, (int) ($row['stok'] ?? 0));
                $minStock = max(0, (int) ($row['min_stok'] ?? 10));
                $batchNo = trim((string) ($row['no_batch'] ?? '')) ?: null;
                $expiredAt = $this->parseDateValue($row['expired_at'] ?? null);
                $condition = strtolower(trim((string) ($row['kondisi'] ?? 'baik')));

                if (! in_array($condition, ['baik', 'rusak', 'perbaikan'], true)) {
                    $condition = 'baik';
                }

                $category = ItemCategory::firstOrCreate(['name' => $categoryName]);
                $existing = Item::where('name', $name)->first();

                if ($existing) {
                    $oldStock = (int) $existing->stock;
                    $existing->update([
                        'category_id' => $category->id,
                        'unit_of_measure' => $unitOfMeasure,
                        'stock' => $stock,
                        'min_stock' => $minStock,
                        'batch_no' => $batchNo,
                        'expired_at' => $expiredAt,
                        'condition' => $condition,
                        'is_active' => true,
                    ]);

                    if ($stock !== $oldStock) {
                        StockMovement::create([
                            'item_id' => $existing->id,
                            'type' => 'adjustment',
                            'qty' => $stock - $oldStock,
                            'reference' => 'Sinkronisasi Import CSV Data RS',
                            'created_by' => $userId,
                        ]);
                    }

                    $importedIds[] = $existing->id;
                    $updated++;
                } else {
                    $item = Item::create([
                        'category_id' => $category->id,
                        'name' => $name,
                        'unit_of_measure' => $unitOfMeasure,
                        'stock' => $stock,
                        'min_stock' => $minStock,
                        'batch_no' => $batchNo,
                        'expired_at' => $expiredAt,
                        'is_active' => true,
                        'condition' => $condition,
                    ]);

                    if ($stock > 0) {
                        StockReceipt::create([
                            'item_id' => $item->id,
                            'qty' => $stock,
                            'received_date' => now()->toDateString(),
                            'supplier' => 'Import Data RS',
                            'batch_no' => $batchNo,
                            'expired_at' => $expiredAt,
                            'created_by' => $userId,
                        ]);

                        StockMovement::create([
                            'item_id' => $item->id,
                            'type' => 'in',
                            'qty' => $stock,
                            'reference' => 'Stok awal dari Import CSV Data RS',
                            'created_by' => $userId,
                        ]);
                    }

                    $importedIds[] = $item->id;
                    $created++;
                }
            }

            if ($this->replaceExisting && count($importedIds) > 0) {
                $staleItems = Item::whereNotIn('id', $importedIds)->get();

                foreach ($staleItems as $staleItem) {
                    if ($this->hasItemHistory($staleItem)) {
                        if ($staleItem->is_active) {
                            $staleItem->update(['is_active' => false]);
                            $removed++;
                        }
                    } else {
                        $staleItem->quotas()->delete();
                        $staleItem->delete();
                        $removed++;
                    }
                }
            }
        });

        $summary = "Import CSV selesai: {$created} barang ditambahkan, {$updated} diperbarui";
        if ($removed > 0) {
            $summary .= ", {$removed} data lama dihapus/dinonaktifkan";
        }

        session()->flash('success', $summary.'.');
        $this->closeImportModal();
    }

    public function deleteItem(int $id): void
    {
        $item = Item::findOrFail($id);

        if ($this->hasItemHistory($item)) {
            $item->update(['is_active' => false]);
            session()->flash('success', "Barang {$item->name} dinonaktifkan karena sudah memiliki riwayat transaksi.");

            return;
        }

        $item->quotas()->delete();
        $item->delete();
        session()->flash('success', "Barang {$item->name} berhasil dihapus dari katalog.");
    }

    private function hasItemHistory(Item $item): bool
    {
        return $item->stockMovements()->exists()
            || $item->stockReceipts()->exists()
            || RequestItem::where('item_id', $item->id)->exists();
    }

    public function openOpnameModal(int $itemId): void
    {
        $this->resetValidation();
        $this->selectedItemForOpname = Item::with('category')->findOrFail($itemId);
        $this->physicalStock = $this->selectedItemForOpname->stock;
        $this->opnameReasonCategory = 'Opname Fisik Rutin Akhir Bulan';
        $this->opnameNotes = '';
        $this->showOpnameModal = true;
    }

    public function closeOpnameModal(): void
    {
        $this->showOpnameModal = false;
        $this->selectedItemForOpname = null;
        $this->physicalStock = null;
        $this->opnameNotes = '';
        $this->resetValidation();
    }

    public function submitOpname(): void
    {
        if (! $this->selectedItemForOpname) {
            return;
        }

        $this->validate([
            'physicalStock' => 'required|integer|min:0',
            'opnameReasonCategory' => 'required|string|max:100',
            'opnameNotes' => 'nullable|string|max:255',
        ], [
            'physicalStock.required' => 'Stok fisik hasil hitung wajib diisi.',
            'physicalStock.min' => 'Stok fisik tidak boleh kurang dari 0.',
        ]);

        $item = $this->selectedItemForOpname;
        $systemStock = $item->stock;
        $physicalStock = (int) $this->physicalStock;
        $difference = $physicalStock - $systemStock;

        if ($difference === 0) {
            session()->flash('info', "Stok fisik '{$item->name}' sudah sama persis dengan sistem ({$systemStock} {$item->unit_of_measure}). Tidak ada perubahan.");
            $this->closeOpnameModal();

            return;
        }

        DB::transaction(function () use ($item, $systemStock, $physicalStock, $difference) {
            $item->update(['stock' => $physicalStock]);

            $diffText = ($difference > 0 ? "+{$difference}" : "{$difference}");
            $ref = "Stock Opname: {$this->opnameReasonCategory} (Sistem: {$systemStock} -> Fisik: {$physicalStock}, Selisih: {$diffText})";
            if ($this->opnameNotes) {
                $ref .= " - {$this->opnameNotes}";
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

        session()->flash('success', "Penyesuaian fisik untuk '{$item->name}' berhasil disimpan. Stok fisik kini menjadi {$physicalStock} {$item->unit_of_measure}.");
        $this->closeOpnameModal();
    }

    private function parseDateValue(?string $value): ?string
    {
        $trimmed = trim((string) $value);

        if ($trimmed === '') {
            return null;
        }

        try {
            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $trimmed) === 1) {
                return Carbon::createFromFormat('d/m/Y', $trimmed)->format('Y-m-d');
            }

            return Carbon::parse($trimmed)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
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
