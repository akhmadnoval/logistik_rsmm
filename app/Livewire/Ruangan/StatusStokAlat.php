<?php

namespace App\Livewire\Ruangan;

use App\Models\Asset;
use App\Models\AssetLoan;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\Unit;
use Livewire\Component;
use Livewire\WithPagination;

class StatusStokAlat extends Component
{
    use WithPagination;

    public string $token = '';

    public ?Unit $unit = null;

    // Tabs: 'habis_pakai', 'alat', 'pinjaman_saya'
    public string $activeTab = 'habis_pakai';

    public string $search = '';

    public string $categoryFilter = '';

    public string $statusFilter = 'semua';

    // Loan request modal
    public bool $showLoanModal = false;

    public ?int $selectedAssetId = null;

    public string $borrower_name = '';

    public string $borrower_phone = '';

    public string $due_return_at = '';

    public string $purpose = '';

    public function mount(string $token): void
    {
        $this->token = $token;
        $this->unit = Unit::where('qr_token', $token)->where('is_active', true)->firstOrFail();
        $this->due_return_at = now()->addDays(3)->toDateString();
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->statusFilter = 'semua';
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function openLoanModal(int $assetId): void
    {
        $asset = Asset::findOrFail($assetId);

        if (! $asset->isAvailableForLoan()) {
            session()->flash('error', "Alat {$asset->name} sedang tidak tersedia untuk dipinjam.");

            return;
        }

        $this->resetValidation();
        $this->selectedAssetId = $assetId;
        $this->borrower_name = '';
        $this->borrower_phone = '';
        $this->due_return_at = now()->addDays(3)->toDateString();
        $this->purpose = '';
        $this->showLoanModal = true;
    }

    public function closeLoanModal(): void
    {
        $this->showLoanModal = false;
        $this->selectedAssetId = null;
    }

    public function submitLoan(): void
    {
        $this->validate([
            'selectedAssetId' => 'required|exists:assets,id',
            'borrower_name' => 'required|string|max:100',
            'borrower_phone' => 'nullable|string|max:20',
            'due_return_at' => 'required|date|after_or_equal:today',
            'purpose' => 'required|string|min:5|max:255',
        ], [
            'borrower_name.required' => 'Nama peminjam wajib diisi.',
            'due_return_at.required' => 'Rencana tanggal pengembalian wajib diisi.',
            'due_return_at.after_or_equal' => 'Tanggal kembali tidak boleh di masa lalu.',
            'purpose.required' => 'Keperluan peminjaman wajib diisi.',
            'purpose.min' => 'Keperluan peminjaman minimal 5 karakter.',
        ]);

        $asset = Asset::findOrFail($this->selectedAssetId);

        if (! $asset->isAvailableForLoan()) {
            $this->addError('selectedAssetId', 'Alat ini baru saja dipinjam atau sedang dalam kondisi rusak/perbaikan.');

            return;
        }

        $hasPending = AssetLoan::where('asset_id', $asset->id)
            ->where('unit_id', $this->unit->id)
            ->whereIn('status', ['diajukan', 'dipinjam'])
            ->exists();

        if ($hasPending) {
            $this->addError('selectedAssetId', 'Unit Anda sudah memiliki pengajuan aktif untuk alat ini.');

            return;
        }

        $loan = AssetLoan::create([
            'loan_no' => AssetLoan::generateLoanNo(),
            'asset_id' => $asset->id,
            'unit_id' => $this->unit->id,
            'borrower_name' => $this->borrower_name,
            'borrower_phone' => $this->borrower_phone ?: null,
            'purpose' => $this->purpose,
            'status' => 'diajukan',
            'requested_at' => now(),
            'due_return_at' => $this->due_return_at,
        ]);

        session()->flash('success', "Pengajuan pinjam alat {$asset->name} ({$loan->loan_no}) berhasil dikirim ke Gudang Logistik.");
        $this->closeLoanModal();
        $this->activeTab = 'pinjaman_saya';
    }

    public function render()
    {
        $categories = ItemCategory::orderBy('name')->get();
        $items = collect();
        $assets = collect();
        $myLoans = collect();

        if ($this->activeTab === 'habis_pakai') {
            $itemQuery = Item::with('category')->where('is_active', true);

            if (! empty($this->categoryFilter)) {
                $itemQuery->where('category_id', $this->categoryFilter);
            }

            if ($this->statusFilter === 'tersedia') {
                $itemQuery->where('stock', '>', 0)->where('condition', 'baik');
            } elseif ($this->statusFilter === 'habis') {
                $itemQuery->where('stock', '<=', 0);
            } elseif ($this->statusFilter === 'rusak') {
                $itemQuery->whereIn('condition', ['rusak', 'perbaikan']);
            }

            if (! empty($this->search)) {
                $term = '%'.trim($this->search).'%';
                $itemQuery->where('name', 'like', $term);
            }

            $items = $itemQuery->orderBy('name')->paginate(12);
        } elseif ($this->activeTab === 'alat') {
            $assetQuery = Asset::with('borrowedByUnit');

            if ($this->statusFilter === 'tersedia') {
                $assetQuery->where('loan_status', 'tersedia')->where('condition', 'baik');
            } elseif ($this->statusFilter === 'dipinjam') {
                $assetQuery->where('loan_status', 'dipinjam');
            } elseif ($this->statusFilter === 'rusak') {
                $assetQuery->whereIn('condition', ['rusak', 'perbaikan']);
            }

            if (! empty($this->search)) {
                $term = '%'.trim($this->search).'%';
                $assetQuery->where(function ($q) use ($term) {
                    $q->where('name', 'like', $term)
                        ->orWhere('inventory_no', 'like', $term)
                        ->orWhere('brand', 'like', $term)
                        ->orWhere('model', 'like', $term);
                });
            }

            $assets = $assetQuery->orderBy('seq_no')->paginate(12);
        } else {
            $myLoans = AssetLoan::with(['asset', 'handler'])
                ->where('unit_id', $this->unit->id)
                ->latest('id')
                ->paginate(10);
        }

        $selectedAsset = $this->selectedAssetId ? Asset::find($this->selectedAssetId) : null;

        return view('livewire.ruangan.status-stok-alat', [
            'categories' => $categories,
            'items' => $items,
            'assets' => $assets,
            'myLoans' => $myLoans,
            'selectedAsset' => $selectedAsset,
        ])->layout('layouts.ruangan', ['unit' => $this->unit, 'title' => 'Status Stok & Alat']);
    }
}
