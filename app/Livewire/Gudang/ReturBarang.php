<?php

namespace App\Livewire\Gudang;

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ReturBarang extends Component
{
    use WithPagination;

    public ?int $unit_id = null;

    public ?int $item_id = null;

    public int $qty = 1;

    public string $condition = 'bagus'; // 'bagus' (kembali ke stok) atau 'rusak' (afkir)

    public string $reason = 'Kelebihan Permintaan Ruangan';

    public string $returner_name = '';

    public string $notes = '';

    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function mount(): void
    {
        $this->unit_id = Unit::where('is_active', true)->first()?->id;
        $this->item_id = Item::where('is_active', true)->first()?->id;
    }

    public function submitRetur(): void
    {
        $this->validate([
            'unit_id' => 'required|exists:units,id',
            'item_id' => 'required|exists:items,id',
            'qty' => 'required|integer|min:1',
            'condition' => 'required|in:bagus,rusak',
            'reason' => 'required|string|max:150',
            'returner_name' => 'required|string|max:100',
            'notes' => 'nullable|string|max:255',
        ], [
            'unit_id.required' => 'Unit ruangan pengembali wajib dipilih.',
            'item_id.required' => 'Barang yang diretur wajib dipilih.',
            'qty.min' => 'Jumlah barang retur minimal 1.',
            'returner_name.required' => 'Nama staf/perawat yang menyerahkan retur wajib diisi.',
        ]);

        $item = Item::findOrFail($this->item_id);
        $unit = Unit::findOrFail($this->unit_id);

        DB::transaction(function () use ($item, $unit) {
            if ($this->condition === 'bagus') {
                $item->increment('stock', $this->qty);
            }

            $kondisiText = $this->condition === 'bagus' ? 'Kondisi Bagus (Masuk Stok)' : 'Kondisi Rusak/Afkir (Tidak Masuk Stok)';
            $ref = "Retur dari {$unit->name}: {$this->reason} [{$kondisiText}] - Diserahkan: {$this->returner_name}";
            if ($this->notes) {
                $ref .= " - {$this->notes}";
            }

            StockMovement::create([
                'item_id' => $item->id,
                'type' => 'retur',
                'qty' => $this->qty,
                'unit_id' => $unit->id,
                'request_id' => null,
                'reference' => $ref,
                'created_by' => auth()->id(),
                'created_at' => now(),
            ]);
        });

        $stockMsg = $this->condition === 'bagus'
            ? "Stok barang bertambah +{$this->qty} {$item->unit_of_measure} ke rak gudang."
            : 'Barang dicatat sebagai retur rusak/afkir (stok tidak ditambah).';

        session()->flash('success', "Retur barang '{$item->name}' dari unit {$unit->name} berhasil diproses! {$stockMsg}");

        $this->reset(['qty', 'notes', 'returner_name']);
        $this->qty = 1;
        $this->condition = 'bagus';
    }

    public function render()
    {
        $units = Unit::where('is_active', true)->orderBy('name')->get();
        $items = Item::where('is_active', true)->orderBy('name')->get();

        $query = StockMovement::with(['item', 'unit', 'createdBy'])
            ->where('type', 'retur')
            ->latest('id');

        if (! empty($this->search)) {
            $term = '%'.trim($this->search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('reference', 'like', $term)
                    ->orWhereHas('item', fn ($iq) => $iq->where('name', 'like', $term))
                    ->orWhereHas('unit', fn ($uq) => $uq->where('name', 'like', $term));
            });
        }

        $returns = $query->paginate(10);

        return view('livewire.gudang.retur-barang', [
            'units' => $units,
            'items' => $items,
            'returns' => $returns,
        ])->layout('layouts.app', ['title' => 'Retur Barang Ruangan']);
    }
}
