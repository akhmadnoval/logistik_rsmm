<?php

namespace App\Livewire\Ruangan;

use App\Models\Request as RequestModel;
use App\Models\Unit;
use Livewire\Component;
use Livewire\WithPagination;

class RiwayatTiket extends Component
{
    use WithPagination;

    public string $token = '';

    public ?Unit $unit = null;

    public string $search = '';

    public string $statusFilter = '';

    public function mount(string $token): void
    {
        $this->token = $token;
        $this->unit = Unit::where('qr_token', $token)->where('is_active', true)->firstOrFail();
    }

    public function render()
    {
        $requests = RequestModel::with(['items.item'])
            ->where('unit_id', $this->unit->id)
            ->when($this->search, function ($q) {
                $q->where('ticket_no', 'like', '%'.$this->search.'%')
                    ->orWhere('requester_name', 'like', '%'.$this->search.'%');
            })
            ->when($this->statusFilter, function ($q) {
                $q->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.ruangan.riwayat-tiket', [
            'requests' => $requests,
        ])->layout('layouts.ruangan', ['unit' => $this->unit]);
    }
}
