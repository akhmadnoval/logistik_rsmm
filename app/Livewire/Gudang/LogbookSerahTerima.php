<?php

namespace App\Livewire\Gudang;

use App\Models\Request as RequestModel;
use App\Models\Unit;
use Livewire\Component;
use Livewire\WithPagination;

class LogbookSerahTerima extends Component
{
    use WithPagination;

    // Filter controls
    public string $periodMode = 'hari_ini'; // 'hari_ini', 'bulan_ini', 'kustom'

    public string $specificDate = '';

    public string $selectedMonth = '';

    public string $startDate = '';

    public string $endDate = '';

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

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingUnitFilter(): void
    {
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

    public function render()
    {
        $query = RequestModel::with(['unit', 'items.item', 'handler'])
            ->where('status', 'selesai')
            ->orderByDesc('handed_over_at');

        if ($this->periodMode === 'hari_ini') {
            $query->whereDate('handed_over_at', $this->specificDate ?: now()->toDateString());
        } elseif ($this->periodMode === 'bulan_ini') {
            $month = $this->selectedMonth ?: now()->format('Y-m');
            [$year, $m] = explode('-', $month);
            $query->whereYear('handed_over_at', $year)
                ->whereMonth('handed_over_at', $m);
        } elseif ($this->periodMode === 'kustom') {
            if (! empty($this->startDate)) {
                $query->whereDate('handed_over_at', '>=', $this->startDate);
            }
            if (! empty($this->endDate)) {
                $query->whereDate('handed_over_at', '<=', $this->endDate);
            }
        }

        if (! empty($this->unitFilter)) {
            $query->where('unit_id', $this->unitFilter);
        }

        if (! empty($this->search)) {
            $term = '%'.trim($this->search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('ticket_no', 'like', $term)
                    ->orWhere('requester_name', 'like', $term)
                    ->orWhereHas('unit', function ($uq) use ($term) {
                        $uq->where('name', 'like', $term);
                    });
            });
        }

        $handoverLogs = $query->paginate(15);
        $totalHandoverCount = (clone $query)->count();
        $allLogs = (clone $query)->get();
        $units = Unit::where('is_active', true)->orderBy('name')->get();

        return view('livewire.gudang.logbook-serah-terima', [
            'handoverLogs' => $handoverLogs,
            'allLogs' => $allLogs,
            'totalHandoverCount' => $totalHandoverCount,
            'units' => $units,
        ])->layout('layouts.app', ['title' => 'Logbook Serah Terima Barang']);
    }
}
