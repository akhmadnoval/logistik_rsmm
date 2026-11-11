<?php

namespace App\Livewire\Admin;

use App\Models\Asset;
use Livewire\Component;
use Livewire\WithPagination;

class AsetAspak extends Component
{
    use WithPagination;

    public string $search = '';

    public string $yearFilter = '';

    // Modal state
    public bool $showFormModal = false;

    public ?int $editingAssetId = null;

    // 9 ASPAK Parameters
    public ?int $seq_no = null;

    public string $name = '';

    public string $inventory_no = '';

    public string $serial_no = '';

    public string $brand = '';

    public string $model = '';

    public ?int $procurement_year = null;

    public string $vendor = '';

    public string $kemenkes_permit_no = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingYearFilter(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetValidation();
        $this->editingAssetId = null;
        $maxSeq = Asset::max('seq_no') ?? 0;
        $this->seq_no = $maxSeq + 1;
        $this->name = '';
        $this->inventory_no = 'INV-ASPAK-'.date('Y').'-'.str_pad((string) ($maxSeq + 1), 4, '0', STR_PAD_LEFT);
        $this->serial_no = '';
        $this->brand = '';
        $this->model = '';
        $this->procurement_year = (int) date('Y');
        $this->vendor = '';
        $this->kemenkes_permit_no = '';
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $this->resetValidation();
        $asset = Asset::findOrFail($id);
        $this->editingAssetId = $asset->id;
        $this->seq_no = $asset->seq_no;
        $this->name = $asset->name;
        $this->inventory_no = $asset->inventory_no;
        $this->serial_no = $asset->serial_no ?? '';
        $this->brand = $asset->brand ?? '';
        $this->model = $asset->model ?? '';
        $this->procurement_year = $asset->procurement_year;
        $this->vendor = $asset->vendor ?? '';
        $this->kemenkes_permit_no = $asset->kemenkes_permit_no ?? '';
        $this->showFormModal = true;
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->editingAssetId = null;
    }

    public function save(): void
    {
        $this->validate([
            'seq_no' => 'required|integer|min:1',
            'name' => 'required|string|max:150',
            'inventory_no' => 'required|string|max:100|unique:assets,inventory_no,'.$this->editingAssetId,
            'serial_no' => 'nullable|string|max:100|unique:assets,serial_no,'.$this->editingAssetId,
            'brand' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'procurement_year' => 'nullable|integer|digits:4',
            'vendor' => 'nullable|string|max:150',
            'kemenkes_permit_no' => 'nullable|string|max:100',
        ], [
            'name.required' => 'Nama alat/aset wajib diisi.',
            'inventory_no.required' => 'Nomor inventaris RS wajib diisi.',
            'inventory_no.unique' => 'Nomor inventaris sudah pernah digunakan.',
            'serial_no.unique' => 'Nomor seri pabrik sudah pernah digunakan.',
        ]);

        $data = [
            'seq_no' => $this->seq_no,
            'name' => $this->name,
            'inventory_no' => $this->inventory_no,
            'serial_no' => $this->serial_no ?: null,
            'brand' => $this->brand ?: null,
            'model' => $this->model ?: null,
            'procurement_year' => $this->procurement_year,
            'vendor' => $this->vendor ?: null,
            'kemenkes_permit_no' => $this->kemenkes_permit_no ?: null,
        ];

        if ($this->editingAssetId) {
            $asset = Asset::findOrFail($this->editingAssetId);
            $asset->update($data);
            session()->flash('success', "Aset ASPAK {$asset->name} berhasil diperbarui.");
        } else {
            $asset = Asset::create($data);
            session()->flash('success', "Aset ASPAK {$asset->name} berhasil dicatat.");
        }

        $this->closeFormModal();
    }

    public function deleteAsset(int $id): void
    {
        $asset = Asset::findOrFail($id);
        $asset->delete();
        session()->flash('success', "Aset {$asset->name} berhasil dihapus.");
    }

    public function render()
    {
        $query = Asset::orderBy('seq_no');

        if (! empty($this->yearFilter)) {
            $query->where('procurement_year', $this->yearFilter);
        }

        if (! empty($this->search)) {
            $term = '%'.trim($this->search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('inventory_no', 'like', $term)
                    ->orWhere('serial_no', 'like', $term)
                    ->orWhere('brand', 'like', $term)
                    ->orWhere('model', 'like', $term)
                    ->orWhere('vendor', 'like', $term)
                    ->orWhere('kemenkes_permit_no', 'like', $term);
            });
        }

        $assets = $query->paginate(15);
        $years = Asset::whereNotNull('procurement_year')
            ->distinct()
            ->orderByDesc('procurement_year')
            ->pluck('procurement_year');

        return view('livewire.admin.aset-aspak', [
            'assets' => $assets,
            'years' => $years,
        ])->layout('layouts.app', ['title' => 'Inventaris Aset Standar ASPAK']);
    }
}
