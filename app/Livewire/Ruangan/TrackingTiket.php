<?php

namespace App\Livewire\Ruangan;

use App\Models\Request as RequestModel;
use App\Models\Unit;
use Livewire\Component;

class TrackingTiket extends Component
{
    public string $token = '';

    public string $ticketNo = '';

    public ?Unit $unit = null;

    public function mount(string $token, string $ticketNo): void
    {
        $this->token = $token;
        $this->ticketNo = $ticketNo;
        $this->unit = Unit::where('qr_token', $token)->where('is_active', true)->firstOrFail();
    }

    public function render()
    {
        $request = RequestModel::with(['items.item', 'statusLogs', 'unit'])
            ->where('ticket_no', $this->ticketNo)
            ->where('unit_id', $this->unit->id)
            ->firstOrFail();

        return view('livewire.ruangan.tracking-tiket', [
            'request' => $request,
        ])->layout('layouts.ruangan', ['unit' => $this->unit]);
    }
}
