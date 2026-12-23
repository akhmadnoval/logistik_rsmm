<?php

namespace App\Livewire\Gudang;

use App\Models\AssetLoan;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class PeminjamanAlat extends Component
{
    use WithPagination;

    public string $statusFilter = 'semua';

    public string $search = '';

    // Return modal state
    public bool $showReturnModal = false;

    public ?int $returningLoanId = null;

    public string $condition_on_return = 'baik';

    public string $return_notes = '';

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function approveLoan(int $loanId): void
    {
        $loan = AssetLoan::with(['asset', 'unit'])->findOrFail($loanId);

        if ($loan->status !== 'diajukan') {
            session()->flash('error', 'Pengajuan pinjaman ini sudah diproses sebelumnya.');

            return;
        }

        if (! $loan->asset || ! $loan->asset->isAvailableForLoan()) {
            session()->flash('error', "Gagal menyetujui: Alat '{$loan->asset?->name}' sedang dipinjam unit lain atau berstatus rusak/perbaikan.");

            return;
        }

        DB::transaction(function () use ($loan) {
            $now = now();

            $loan->update([
                'status' => 'dipinjam',
                'borrowed_at' => $now,
                'handled_by' => auth()->id(),
            ]);

            $loan->asset->update([
                'loan_status' => 'dipinjam',
                'borrowed_by_unit_id' => $loan->unit_id,
                'borrowed_at' => $now,
            ]);
        });

        session()->flash('success', "Peminjaman {$loan->loan_no} ({$loan->asset->name}) untuk {$loan->unit->name} disetujui. Status alat kini: Dipinjam.");
    }

    public function rejectLoan(int $loanId): void
    {
        $loan = AssetLoan::with('asset')->findOrFail($loanId);

        if ($loan->status !== 'diajukan') {
            session()->flash('error', 'Hanya pengajuan berstatus menunggu yang dapat ditolak.');

            return;
        }

        $loan->update([
            'status' => 'ditolak',
            'handled_by' => auth()->id(),
        ]);

        session()->flash('success', "Pengajuan pinjaman {$loan->loan_no} telah ditolak.");
    }

    public function openReturnModal(int $loanId): void
    {
        $loan = AssetLoan::with(['asset', 'unit'])->findOrFail($loanId);

        if ($loan->status !== 'dipinjam') {
            session()->flash('error', 'Alat ini tidak dalam status sedang dipinjam.');

            return;
        }

        $this->resetValidation();
        $this->returningLoanId = $loanId;
        $this->condition_on_return = 'baik';
        $this->return_notes = '';
        $this->showReturnModal = true;
    }

    public function closeReturnModal(): void
    {
        $this->showReturnModal = false;
        $this->returningLoanId = null;
    }

    public function completeReturn(): void
    {
        if (! $this->returningLoanId) {
            return;
        }

        $this->validate([
            'condition_on_return' => 'required|in:baik,rusak,perbaikan',
            'return_notes' => 'nullable|string|max:255',
        ]);

        $loan = AssetLoan::with(['asset', 'unit'])->findOrFail($this->returningLoanId);

        if ($loan->status !== 'dipinjam') {
            $this->closeReturnModal();

            return;
        }

        DB::transaction(function () use ($loan) {
            $loan->update([
                'status' => 'dikembalikan',
                'returned_at' => now(),
                'condition_on_return' => $this->condition_on_return,
                'return_notes' => $this->return_notes ?: null,
                'handled_by' => auth()->id(),
            ]);

            if ($loan->asset) {
                $loan->asset->update([
                    'loan_status' => 'tersedia',
                    'borrowed_by_unit_id' => null,
                    'borrowed_at' => null,
                    'condition' => $this->condition_on_return,
                ]);
            }
        });

        session()->flash('success', "Pengembalian {$loan->asset->name} ({$loan->loan_no}) dicatat dengan kondisi: ".ucfirst($this->condition_on_return).'.');
        $this->closeReturnModal();
    }

    public function render()
    {
        $query = AssetLoan::with(['asset', 'unit', 'handler'])->latest('id');

        if ($this->statusFilter !== 'semua') {
            $query->where('status', $this->statusFilter);
        }

        if (! empty($this->search)) {
            $term = '%'.trim($this->search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('loan_no', 'like', $term)
                    ->orWhere('borrower_name', 'like', $term)
                    ->orWhereHas('asset', fn ($aq) => $aq->where('name', 'like', $term)->orWhere('inventory_no', 'like', $term))
                    ->orWhereHas('unit', fn ($uq) => $uq->where('name', 'like', $term));
            });
        }

        $loans = $query->paginate(12);
        $returningLoan = $this->returningLoanId ? AssetLoan::with(['asset', 'unit'])->find($this->returningLoanId) : null;

        $counts = [
            'diajukan' => AssetLoan::where('status', 'diajukan')->count(),
            'dipinjam' => AssetLoan::where('status', 'dipinjam')->count(),
            'dikembalikan' => AssetLoan::where('status', 'dikembalikan')->count(),
        ];

        return view('livewire.gudang.peminjaman-alat', [
            'loans' => $loans,
            'returningLoan' => $returningLoan,
            'counts' => $counts,
        ])->layout('layouts.app', ['title' => 'Peminjaman & Pengembalian Alat']);
    }
}
