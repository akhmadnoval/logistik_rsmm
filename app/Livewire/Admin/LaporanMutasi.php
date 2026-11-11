<?php

namespace App\Livewire\Admin;

use App\Models\ItemCategory;
use App\Models\StockMovement;
use App\Models\Unit;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanMutasi extends Component
{
    use WithPagination;

    // Period Mode: 'harian', 'bulanan', 'kustom'
    public string $periodMode = 'harian';

    public string $specificDate = '';

    public string $selectedMonth = '';

    public string $startDate = '';

    public string $endDate = '';

    // Other filters
    public string $typeFilter = ''; // 'in', 'out', 'walk_in', or ''

    public string $categoryFilter = '';

    public string $unitFilter = '';

    public string $search = '';

    public function mount(): void
    {
        $this->specificDate = now()->toDateString();
        $this->selectedMonth = now()->format('Y-m');
        $this->startDate = now()->startOfMonth()->toDateString();
        $this->endDate = now()->toDateString();
    }

    public function setPeriodMode(string $mode): void
    {
        $this->periodMode = $mode;
        $this->resetPage();
    }

    public function updatingSpecificDate(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedMonth(): void
    {
        $this->resetPage();
    }

    public function updatingStartDate(): void
    {
        $this->resetPage();
    }

    public function updatingEndDate(): void
    {
        $this->resetPage();
    }

    public function updatingTypeFilter(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatingUnitFilter(): void
    {
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Export movements to CSV file directly
     */
    public function exportCsv(): StreamedResponse
    {
        $movements = $this->buildQuery()->get();
        $filename = 'Laporan_Mutasi_'.ucfirst($this->periodMode).'_RSMM_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($movements) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF"); // UTF-8 BOM

            fputcsv($handle, [
                'No',
                'Tanggal & Waktu',
                'Nama Barang',
                'Kategori',
                'Tipe Mutasi',
                'Jumlah',
                'Satuan',
                'Unit Ruangan',
                'Referensi / Dokumen',
                'Petugas Penanggung Jawab',
            ]);

            $no = 1;
            foreach ($movements as $m) {
                $typeLabel = match ($m->type) {
                    'in' => 'Barang Masuk',
                    'out' => 'Pengeluaran Permintaan',
                    'walk_in' => 'Pengeluaran CITO/Walk-In',
                    default => $m->type,
                };

                fputcsv($handle, [
                    $no++,
                    $m->created_at->format('d/m/Y H:i:s'),
                    $m->item->name ?? '-',
                    $m->item->category->name ?? '-',
                    $typeLabel,
                    ($m->type === 'in' ? '+' : '-').$m->qty,
                    $m->item->unit_of_measure ?? 'pcs',
                    $m->unit->name ?? 'Gudang Logistik',
                    $m->reference ?? '-',
                    $m->createdBy->name ?? 'Sistem',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function buildQuery()
    {
        $query = StockMovement::with(['item.category', 'unit', 'createdBy'])
            ->latest('id');

        if ($this->periodMode === 'harian') {
            $query->whereDate('created_at', $this->specificDate ?: now()->toDateString());
        } elseif ($this->periodMode === 'bulanan') {
            $month = $this->selectedMonth ?: now()->format('Y-m');
            [$year, $m] = explode('-', $month);
            $query->whereYear('created_at', $year)->whereMonth('created_at', $m);
        } elseif ($this->periodMode === 'kustom') {
            if (! empty($this->startDate)) {
                $query->whereDate('created_at', '>=', $this->startDate);
            }
            if (! empty($this->endDate)) {
                $query->whereDate('created_at', '<=', $this->endDate);
            }
        }

        if (! empty($this->typeFilter)) {
            $query->where('type', $this->typeFilter);
        }

        if (! empty($this->categoryFilter)) {
            $query->whereHas('item', fn ($q) => $q->where('category_id', $this->categoryFilter));
        }

        if (! empty($this->unitFilter)) {
            $query->where('unit_id', $this->unitFilter);
        }

        if (! empty($this->search)) {
            $term = '%'.trim($this->search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('reference', 'like', $term)
                    ->orWhereHas('item', fn ($iq) => $iq->where('name', 'like', $term));
            });
        }

        return $query;
    }

    public function render()
    {
        $movements = $this->buildQuery()->paginate(20);

        // Summary counters
        $summaryQuery = $this->buildQuery();
        $totalIn = (clone $summaryQuery)->where('type', 'in')->sum('qty');
        $totalOut = (clone $summaryQuery)->where('type', 'out')->sum('qty');
        $totalWalkIn = (clone $summaryQuery)->where('type', 'walk_in')->sum('qty');

        $categories = ItemCategory::orderBy('name')->get();
        $units = Unit::where('is_active', true)->orderBy('name')->get();
        $allMovements = (clone $this->buildQuery())->get();

        return view('livewire.admin.laporan-mutasi', [
            'movements' => $movements,
            'allMovements' => $allMovements,
            'totalIn' => $totalIn,
            'totalOut' => $totalOut,
            'totalWalkIn' => $totalWalkIn,
            'categories' => $categories,
            'units' => $units,
        ])->layout('layouts.app', ['title' => 'Laporan Mutasi Stok']);
    }
}
