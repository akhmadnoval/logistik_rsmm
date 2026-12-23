<?php

namespace App\Livewire\Admin;

use App\Models\Asset;
use App\Services\CsvService;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AsetAspak extends Component
{
    use WithFileUploads;
    use WithPagination;

    public string $search = '';

    public string $yearFilter = '';

    // Modal state
    public bool $showFormModal = false;

    public bool $showImportModal = false;

    public mixed $csvFile = null;

    public bool $replaceExisting = false;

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

    public string $condition = 'baik'; // 'baik', 'rusak', 'perbaikan'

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
        $this->condition = 'baik';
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
        $this->condition = $asset->condition ?? 'baik';
        $this->showFormModal = true;
    }

    public function updateCondition(int $assetId, string $condition): void
    {
        if (! in_array($condition, ['baik', 'rusak', 'perbaikan'], true)) {
            return;
        }

        $asset = Asset::findOrFail($assetId);
        $asset->update(['condition' => $condition]);
        session()->flash('success', "Kondisi alat {$asset->name} diperbarui menjadi ".ucfirst($condition).'.');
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
            'condition' => 'required|in:baik,rusak,perbaikan',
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
            'condition' => $this->condition,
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

        if ($asset->loan_status === 'dipinjam') {
            session()->flash('error', "Aset {$asset->name} sedang dipinjam unit dan tidak dapat dihapus.");

            return;
        }

        $asset->delete();
        session()->flash('success', "Aset {$asset->name} berhasil dihapus.");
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
            'template-aset-aspak-rsmm.csv',
            ['no_urut', 'nama_alat', 'no_inventaris', 'no_seri', 'merk', 'model', 'tahun_pengadaan', 'distributor', 'izin_edar_kemenkes', 'kondisi'],
            [
                ['1', 'Syringe Pump', 'INV-ASPAK-RSMM-2026-0001', 'SN-MND-SP3-01', 'Mindray', 'BeneFusion SP3', '2024', 'PT. Mindray Medical Indonesia', 'KEMENKES RI AKL 20902914011', 'baik'],
                ['2', 'Infusion Pump', 'INV-ASPAK-RSMM-2026-0002', 'SN-TRM-LM7-02', 'Terumo', 'TE-LM700', '2024', 'PT. Terumo Indonesia', 'KEMENKES RI AKL 20902815420', 'baik'],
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
            $nextSeq = (int) (Asset::withTrashed()->max('seq_no') ?? 0) + 1;

            foreach ($rows as $row) {
                $name = trim((string) ($row['nama_alat'] ?? ''));
                $inventoryNo = trim((string) ($row['no_inventaris'] ?? ''));

                if ($name === '' || $inventoryNo === '') {
                    continue;
                }

                $seqRaw = trim((string) ($row['no_urut'] ?? ''));
                $seqNo = $seqRaw !== '' && is_numeric($seqRaw) ? (int) $seqRaw : $nextSeq++;
                $yearRaw = trim((string) ($row['tahun_pengadaan'] ?? ''));
                $procurementYear = $yearRaw !== '' && is_numeric($yearRaw) ? (int) $yearRaw : null;
                $condition = strtolower(trim((string) ($row['kondisi'] ?? 'baik')));

                if (! in_array($condition, ['baik', 'rusak', 'perbaikan'], true)) {
                    $condition = 'baik';
                }

                $payload = [
                    'seq_no' => $seqNo,
                    'name' => $name,
                    'inventory_no' => $inventoryNo,
                    'serial_no' => trim((string) ($row['no_seri'] ?? '')) ?: null,
                    'brand' => trim((string) ($row['merk'] ?? '')) ?: null,
                    'model' => trim((string) ($row['model'] ?? '')) ?: null,
                    'procurement_year' => $procurementYear,
                    'vendor' => trim((string) ($row['distributor'] ?? '')) ?: null,
                    'kemenkes_permit_no' => trim((string) ($row['izin_edar_kemenkes'] ?? '')) ?: null,
                    'condition' => $condition,
                ];

                $existing = Asset::withTrashed()->where('inventory_no', $inventoryNo)->first();

                if ($existing) {
                    if ($existing->trashed()) {
                        $existing->restore();
                    }

                    $existing->update($payload);
                    $importedIds[] = $existing->id;
                    $updated++;
                } else {
                    $asset = Asset::create(array_merge($payload, [
                        'loan_status' => 'tersedia',
                    ]));
                    $importedIds[] = $asset->id;
                    $created++;
                }
            }

            if ($this->replaceExisting && count($importedIds) > 0) {
                $removed = Asset::whereNotIn('id', $importedIds)
                    ->where('loan_status', '!=', 'dipinjam')
                    ->delete();
            }
        });

        $summary = "Import Aset ASPAK selesai: {$created} aset ditambahkan, {$updated} diperbarui";
        if ($removed > 0) {
            $summary .= ", {$removed} data lama dihapus";
        }

        session()->flash('success', $summary.'.');
        $this->closeImportModal();
    }

    public function render()
    {
        $query = Asset::with('borrowedByUnit')->orderBy('seq_no');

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
