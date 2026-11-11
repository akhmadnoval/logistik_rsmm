<?php

namespace App\Livewire\Gudang;

use App\Models\Item;
use App\Models\Request as RequestModel;
use App\Models\RequestStatusLog;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class LiveQueue extends Component
{
    use WithPagination;

    public string $statusFilter = 'aktif'; // 'aktif', 'diajukan', 'diproses', 'siap_diambil', 'selesai', 'cito', 'sla_exceeded', 'semua'

    public string $search = '';

    public ?int $selectedRequestId = null;

    public bool $showDetailModal = false;

    // Fulfillment quantities per request_item id [item_id => qty]
    public array $fulfillmentQuantities = [];

    public int $lastKnownMaxId = 0;

    public bool $hasNewTicketAlert = false;

    public function mount(): void
    {
        $this->lastKnownMaxId = (int) (RequestModel::max('id') ?? 0);
    }

    // Reset pagination when filter or search changes
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function dismissNewTicketAlert(): void
    {
        $this->hasNewTicketAlert = false;
    }

    public function openDetail(int $requestId): void
    {
        $this->selectedRequestId = $requestId;
        $this->showDetailModal = true;

        $req = RequestModel::with('items.item')->find($requestId);
        if ($req) {
            $this->fulfillmentQuantities = [];
            foreach ($req->items as $row) {
                $this->fulfillmentQuantities[$row->id] = $row->qty_fulfilled ?? $row->qty;
            }
        }
    }

    public function closeDetail(): void
    {
        $this->showDetailModal = false;
        $this->selectedRequestId = null;
        $this->fulfillmentQuantities = [];
    }

    /**
     * Mark ticket as "Diproses" (Preparing items)
     */
    public function processRequest(int $requestId): void
    {
        $request = RequestModel::findOrFail($requestId);

        if ($request->status !== 'diajukan') {
            session()->flash('error', 'Status tiket tidak valid untuk diproses.');

            return;
        }

        $request->update([
            'status' => 'diproses',
            'handled_by' => auth()->id(),
        ]);

        RequestStatusLog::create([
            'request_id' => $request->id,
            'status' => 'diproses',
            'changed_by' => auth()->id(),
        ]);

        session()->flash('success', "Tiket {$request->ticket_no} sedang disiapkan.");
    }

    /**
     * Mark ticket as "Siap Diambil"
     */
    public function markReady(int $requestId): void
    {
        $request = RequestModel::with('unit')->findOrFail($requestId);

        if (! in_array($request->status, ['diajukan', 'diproses'])) {
            session()->flash('error', 'Status tiket tidak valid untuk disiapkan.');

            return;
        }

        $request->update([
            'status' => 'siap_diambil',
            'ready_at' => now(),
            'handled_by' => auth()->id(),
        ]);

        RequestStatusLog::create([
            'request_id' => $request->id,
            'status' => 'siap_diambil',
            'changed_by' => auth()->id(),
        ]);

        if ($request->whatsapp_link) {
            $this->dispatch('open-wa-window', url: $request->whatsapp_link);
            session()->flash('success', "Tiket {$request->ticket_no} selesai disiapkan. WhatsApp siap dikirim.");
        } else {
            session()->flash('success', "Tiket {$request->ticket_no} siap diambil.");
        }
    }

    /**
     * Complete request and handover goods (Deduct stock and write movements)
     * Enforces Negative Stock Prevention and Supports Partial Fulfillment
     */
    public function completeHandover(int $requestId): void
    {
        $request = RequestModel::with('items.item', 'unit')->findOrFail($requestId);

        if ($request->status === 'selesai') {
            session()->flash('error', 'Tiket ini sudah diselesaikan sebelumnya.');

            return;
        }

        // 1. Negative Stock Prevention Validation
        foreach ($request->items as $reqItem) {
            if ($reqItem->item) {
                $qtyToGive = isset($this->fulfillmentQuantities[$reqItem->id])
                    ? max(0, (int) $this->fulfillmentQuantities[$reqItem->id])
                    : $reqItem->qty;

                if ($qtyToGive > $reqItem->item->stock) {
                    session()->flash('error', "Gagal Serah Terima: Stok '{$reqItem->item->name}' tidak mencukupi! Tersedia hanya {$reqItem->item->stock} {$reqItem->item->unit_of_measure}, sedangkan yang ingin diserahkan adalah {$qtyToGive}. Silakan sesuaikan jumlah barang yang diserahkan.");

                    return;
                }
            }
        }

        DB::transaction(function () use ($request) {
            $request->update([
                'status' => 'selesai',
                'handed_over_at' => now(),
                'handled_by' => auth()->id(),
            ]);

            RequestStatusLog::create([
                'request_id' => $request->id,
                'status' => 'selesai',
                'changed_by' => auth()->id(),
            ]);

            // Deduct stock for each line item based on actual fulfillment
            foreach ($request->items as $reqItem) {
                if ($reqItem->item) {
                    $item = $reqItem->item;
                    $qtyToGive = isset($this->fulfillmentQuantities[$reqItem->id])
                        ? max(0, (int) $this->fulfillmentQuantities[$reqItem->id])
                        : $reqItem->qty;

                    // Update fulfilled quantity
                    $reqItem->update(['qty_fulfilled' => $qtyToGive]);

                    if ($qtyToGive > 0) {
                        $item->decrement('stock', $qtyToGive);

                        $refNote = "Serah Terima Tiket {$request->ticket_no}";
                        if ($qtyToGive < $reqItem->qty) {
                            $refNote .= " (Realisasi Sebagian: {$qtyToGive}/{$reqItem->qty} {$item->unit_of_measure})";
                        }

                        StockMovement::create([
                            'item_id' => $item->id,
                            'type' => 'out',
                            'qty' => $qtyToGive,
                            'unit_id' => $request->unit_id,
                            'request_id' => $request->id,
                            'reference' => $refNote,
                            'created_by' => auth()->id(),
                            'created_at' => now(),
                        ]);
                    }
                }
            }
        });

        session()->flash('success', "Serah terima tiket {$request->ticket_no} berhasil! Stok barang telah dipotong sesuai jumlah realisasi fisik.");
        $this->closeDetail();
    }

    public function render()
    {
        // Detect new tickets during polling
        $currentMaxId = (int) (RequestModel::max('id') ?? 0);
        if ($this->lastKnownMaxId > 0 && $currentMaxId > $this->lastKnownMaxId) {
            $this->hasNewTicketAlert = true;
            $this->dispatch('play-ticket-sound');
        }
        $this->lastKnownMaxId = $currentMaxId;

        $query = RequestModel::with(['unit', 'items.item', 'handler'])
            ->latest('submitted_at');

        if ($this->statusFilter === 'aktif') {
            $query->whereIn('status', ['diajukan', 'diproses', 'siap_diambil']);
        } elseif ($this->statusFilter === 'cito') {
            $query->where('is_cito', true);
        } elseif ($this->statusFilter === 'sla_exceeded') {
            $query->whereIn('status', ['diajukan', 'diproses'])
                ->where('sla_due_at', '<', now());
        } elseif ($this->statusFilter !== 'semua') {
            $query->where('status', $this->statusFilter);
        }

        if (! empty($this->search)) {
            $term = '%'.trim($this->search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('ticket_no', 'like', $term)
                    ->orWhere('requester_name', 'like', $term)
                    ->orWhere('requester_phone', 'like', $term)
                    ->orWhereHas('unit', function ($uq) use ($term) {
                        $uq->where('name', 'like', $term);
                    });
            });
        }

        $requests = $query->paginate(12);

        $selectedRequest = $this->selectedRequestId
            ? RequestModel::with(['unit', 'items.item', 'statusLogs.changer', 'handler'])->find($this->selectedRequestId)
            : null;

        $counts = [
            'aktif' => RequestModel::whereIn('status', ['diajukan', 'diproses', 'siap_diambil'])->count(),
            'diajukan' => RequestModel::where('status', 'diajukan')->count(),
            'diproses' => RequestModel::where('status', 'diproses')->count(),
            'siap_diambil' => RequestModel::where('status', 'siap_diambil')->count(),
            'selesai' => RequestModel::where('status', 'selesai')->count(),
            'cito' => RequestModel::where('is_cito', true)->count(),
            'sla_exceeded' => RequestModel::whereIn('status', ['diajukan', 'diproses'])->where('sla_due_at', '<', now())->count(),
        ];

        return view('livewire.gudang.live-queue', [
            'requests' => $requests,
            'selectedRequest' => $selectedRequest,
            'counts' => $counts,
        ])->layout('layouts.app', ['title' => 'Live Queue Gudang']);
    }
}
