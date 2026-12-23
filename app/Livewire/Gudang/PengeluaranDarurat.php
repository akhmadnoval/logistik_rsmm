<?php

namespace App\Livewire\Gudang;

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class PengeluaranDarurat extends Component
{
    use WithPagination;

    public ?int $unit_id = null;

    public ?int $item_id = null;

    public int $qty = 1;

    public string $taker_name = '';

    public string $reason = '';

    public function submit(): void
    {
        $this->validate([
            'unit_id' => 'required|exists:units,id',
            'item_id' => 'required|exists:items,id',
            'qty' => 'required|integer|min:1',
            'taker_name' => 'required|string|max:100',
            'reason' => 'required|string|max:255',
        ], [
            'unit_id.required' => 'Unit ruangan tujuan wajib dipilih.',
            'item_id.required' => 'Barang wajib dipilih.',
            'qty.min' => 'Jumlah minimal 1.',
            'taker_name.required' => 'Nama pengambil barang wajib diisi.',
            'reason.required' => 'Alasan keperluan barang darurat wajib diisi.',
        ]);

        $item = Item::findOrFail($this->item_id);

        if ($item->stock < $this->qty) {
            $this->addError('qty', "Stok tidak mencukupi! Sisa stok saat ini: {$item->stock} {$item->unit_of_measure}.");

            return;
        }

        DB::transaction(function () use ($item) {
            // Decrement item stock
            $item->decrement('stock', $this->qty);

            // Record stock movement
            StockMovement::create([
                'item_id' => $item->id,
                'type' => 'walk_in',
                'qty' => $this->qty,
                'unit_id' => $this->unit_id,
                'request_id' => null,
                'reference' => "Barang Darurat: {$this->reason} (Pengambil: {$this->taker_name})",
                'created_by' => auth()->id(),
                'created_at' => now(),
            ]);
        });

        // Reset inputs
        $this->reset(['item_id', 'qty', 'taker_name', 'reason']);
        $this->qty = 1;

        session()->flash('success', "Pengeluaran darurat berhasil dicatat! Stok {$item->name} telah dipotong.");
    }

    public function render()
    {
        $units = Unit::where('is_active', true)->orderBy('name')->get();
        $items = Item::where('is_active', true)->orderBy('name')->get();

        $selectedItem = $this->item_id ? Item::find($this->item_id) : null;

        // Recent emergency movements
        $recentMovements = StockMovement::with(['item', 'unit', 'createdBy'])
            ->where('type', 'walk_in')
            ->latest('id')
            ->paginate(10);

        return view('livewire.gudang.pengeluaran-darurat', [
            'units' => $units,
            'items' => $items,
            'selectedItem' => $selectedItem,
            'recentMovements' => $recentMovements,
        ])->layout('layouts.app', ['title' => 'Pengeluaran Barang Darurat']);
    }
}
