<?php

namespace App\Livewire\Admin;

use App\Models\AssetLoan;
use App\Models\ItemCategory;
use App\Models\StockMovement;
use App\Models\Unit;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanMutasi extends Component
{
    use WithPagination;

    // Active Report Tab: 'mutasi' or 'peminjaman'
    public string $reportTab = 'mutasi';

    // Period Mode: 'harian', 'bulanan', 'kustom'
    public string $periodMode = 'harian';

    public string $specificDate = '';

    public string $selectedMonth = '';

    public string $startDate = '';

    public string $endDate = '';

    // Other filters
    public string $typeFilter = ''; // 'in', 'out', 'walk_in', or ''

    public string $loanStatusFilter = ''; // 'diajukan', 'dipinjam', 'dikembalikan', 'ditolak', or ''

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

    public function setReportTab(string $tab): void
    {
        $this->reportTab = in_array($tab, ['mutasi', 'peminjaman'], true) ? $tab : 'mutasi';
        $this->resetPage();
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

    public function updatingLoanStatusFilter(): void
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
     * Export current report tab (mutasi or peminjaman) to CSV file directly.
     */
    public function exportCsv(): StreamedResponse
    {
        if ($this->reportTab === 'peminjaman') {
            return $this->exportLoansCsv();
        }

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
                    'walk_in' => 'Pengeluaran Barang Darurat',
                    'opname' => 'Stock Opname',
                    'retur' => 'Retur Barang',
                    default => $m->type,
                };

                fputcsv($handle, [
                    $no++,
                    $m->created_at->format('d/m/Y H:i:s'),
                    $m->item->name ?? '-',
                    $m->item->category->name ?? '-',
                    $typeLabel,
                    (in_array($m->type, ['in', 'retur']) ? '+' : '-').$m->qty,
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

    private function exportLoansCsv(): StreamedResponse
    {
        $loans = $this->buildLoanQuery()->get();
        $filename = 'Laporan_Peminjaman_Alat_'.ucfirst($this->periodMode).'_RSMM_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($loans) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'No. Peminjaman',
                'Tanggal Pengajuan',
                'Nama Alat',
                'No. Inventaris',
                'Unit Peminjam',
                'Peminjam',
                'Keperluan',
                'Status',
                'Tgl Dipinjam',
                'Tgl Kembali',
                'Kondisi Kembali',
                'Petugas Gudang',
            ]);

            $no = 1;
            foreach ($loans as $loan) {
                $statusLabel = match ($loan->status) {
                    'diajukan' => 'Menunggu Persetujuan',
                    'dipinjam' => 'Sedang Dipinjam',
                    'dikembalikan' => 'Dikembalikan',
                    'ditolak' => 'Ditolak',
                    default => $loan->status,
                };

                fputcsv($handle, [
                    $no++,
                    $loan->loan_no,
                    $loan->created_at->format('d/m/Y H:i:s'),
                    $loan->asset->name ?? '-',
                    $loan->asset->inventory_no ?? '-',
                    $loan->unit->name ?? '-',
                    $loan->borrower_name,
                    $loan->purpose ?: '-',
                    $statusLabel,
                    $loan->borrowed_at ? $loan->borrowed_at->format('d/m/Y H:i') : '-',
                    $loan->returned_at ? $loan->returned_at->format('d/m/Y H:i') : '-',
                    $loan->condition_on_return ?: '-',
                    $loan->handler->name ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function applyPeriodFilter($query)
    {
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

        return $query;
    }

    private function buildQuery()
    {
        $query = StockMovement::with(['item.category', 'unit', 'createdBy'])
            ->latest('id');

        $this->applyPeriodFilter($query);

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

    private function buildLoanQuery()
    {
        $query = AssetLoan::with(['asset', 'unit', 'handler'])
            ->latest('id');

        $this->applyPeriodFilter($query);

        if (! empty($this->loanStatusFilter)) {
            $query->where('status', $this->loanStatusFilter);
        }

        if (! empty($this->unitFilter)) {
            $query->where('unit_id', $this->unitFilter);
        }

        if (! empty($this->search)) {
            $term = '%'.trim($this->search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('loan_no', 'like', $term)
                    ->orWhere('borrower_name', 'like', $term)
                    ->orWhere('purpose', 'like', $term)
                    ->orWhereHas('asset', fn ($aq) => $aq->where('name', 'like', $term)->orWhere('inventory_no', 'like', $term));
            });
        }

        return $query;
    }

    public function render()
    {
        $categories = ItemCategory::orderBy('name')->get();
        $units = Unit::where('is_active', true)->orderBy('name')->get();

        $movements = $this->buildQuery()->paginate(20);
        $summaryQuery = $this->buildQuery();
        $totalIn = (clone $summaryQuery)->where('type', 'in')->sum('qty');
        $totalOut = (clone $summaryQuery)->where('type', 'out')->sum('qty');
        $totalWalkIn = (clone $summaryQuery)->where('type', 'walk_in')->sum('qty');
        $allMovements = $this->reportTab === 'mutasi' ? (clone $this->buildQuery())->get() : collect();

        $loans = $this->buildLoanQuery()->paginate(20);
        $loanSummaryQuery = $this->buildLoanQuery();
        $totalLoansRequested = (clone $loanSummaryQuery)->where('status', 'diajukan')->count();
        $totalLoansBorrowed = (clone $loanSummaryQuery)->where('status', 'dipinjam')->count();
        $totalLoansReturned = (clone $loanSummaryQuery)->where('status', 'dikembalikan')->count();
        $allLoans = $this->reportTab === 'peminjaman' ? (clone $this->buildLoanQuery())->get() : collect();

        return view('livewire.admin.laporan-mutasi', [
            'movements' => $movements,
            'allMovements' => $allMovements,
            'totalIn' => $totalIn,
            'totalOut' => $totalOut,
            'totalWalkIn' => $totalWalkIn,
            'loans' => $loans,
            'allLoans' => $allLoans,
            'totalLoansRequested' => $totalLoansRequested,
            'totalLoansBorrowed' => $totalLoansBorrowed,
            'totalLoansReturned' => $totalLoansReturned,
            'categories' => $categories,
            'units' => $units,
        ])->layout('layouts.app', ['title' => 'Laporan Mutasi & Peminjaman']);
    }
}
