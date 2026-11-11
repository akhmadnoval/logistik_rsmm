<?php

namespace App\Livewire\Ruangan;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\ItemQuota;
use App\Models\Request as RequestModel;
use App\Models\RequestItem;
use App\Models\RequestStatusLog;
use App\Models\Setting;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class FormPengajuan extends Component
{
    public string $token = '';

    public ?Unit $unit = null;

    public string $requester_name = '';

    public string $requester_phone = '';

    public string $notes = '';

    // CITO / Darurat fields
    public bool $is_cito = false;

    public string $cito_reason = '';

    public string $approved_by_karu = '';

    public array $cart = []; // [['item_id' => null, 'quantity' => 1, 'item_name' => '', 'unit_of_measure' => '']]

    public bool $showItemPickerModal = false;

    public string $itemSearch = '';

    public string $selectedCategory = '';

    public int $pickerQuantity = 1;

    public ?int $pickerItemId = null;

    public function mount(string $token): void
    {
        $this->token = $token;
        $this->unit = Unit::where('qr_token', $token)->where('is_active', true)->firstOrFail();
    }

    /**
     * Determine if current day is an official routine submission day (Senin & Kamis)
     */
    public function isRoutineScheduleDay(): bool
    {
        // 1 = Senin, 4 = Kamis
        return in_array(now()->dayOfWeekIso, [1, 4], true);
    }

    public function toggleCito(): void
    {
        $this->is_cito = ! $this->is_cito;
        $this->resetValidation();
    }

    public function openItemPicker(): void
    {
        $this->itemSearch = '';
        $this->selectedCategory = '';
        $this->pickerQuantity = 1;
        $this->pickerItemId = null;
        $this->showItemPickerModal = true;
    }

    public function closeItemPicker(): void
    {
        $this->showItemPickerModal = false;
        $this->pickerItemId = null;
    }

    public function selectItem(int $itemId): void
    {
        $this->pickerItemId = $itemId;
    }

    /**
     * Check quota for item
     */
    private function checkQuota(Item $item, int $qty): ?string
    {
        if ($this->is_cito) {
            return null; // Bypass quota on CITO
        }

        $quota = ItemQuota::where('item_id', $item->id)
            ->where(function ($q) {
                $q->where('unit_id', $this->unit->id)->orWhereNull('unit_id');
            })
            ->orderByRaw('unit_id IS NULL ASC')
            ->first();

        if ($quota && $qty > $quota->max_qty) {
            $periodText = $quota->period === 'per_week' ? 'per minggu' : 'per pengajuan';

            return "Batas kuota {$item->name} untuk {$this->unit->name} adalah {$quota->max_qty} {$item->unit_of_measure} ({$periodText}). Gunakan jalur Darurat (CITO) jika kebutuhan mendesak.";
        }

        return null;
    }

    public function addSelectedItem(): void
    {
        if (! $this->pickerItemId) {
            $this->addError('picker', 'Silakan pilih barang terlebih dahulu.');

            return;
        }

        $item = Item::find($this->pickerItemId);
        if (! $item) {
            return;
        }

        $qtyToAdd = max(1, $this->pickerQuantity);

        // Check if item already exists in cart, calculate total
        $existingIndex = null;
        $currentCartQty = 0;
        foreach ($this->cart as $index => $row) {
            if ($row['item_id'] == $item->id) {
                $existingIndex = $index;
                $currentCartQty = $row['quantity'];
                break;
            }
        }

        $newTotalQty = $currentCartQty + $qtyToAdd;
        $quotaError = $this->checkQuota($item, $newTotalQty);
        if ($quotaError) {
            $this->addError('picker', $quotaError);

            return;
        }

        if ($existingIndex !== null) {
            $this->cart[$existingIndex]['quantity'] = $newTotalQty;
        } else {
            $this->cart[] = [
                'item_id' => $item->id,
                'item_name' => $item->name,
                'category_name' => $item->category->name ?? 'Umum',
                'unit_of_measure' => $item->unit_of_measure,
                'quantity' => $qtyToAdd,
            ];
        }

        $this->closeItemPicker();
    }

    public function updateQuantity(int $index, int $qty): void
    {
        if (isset($this->cart[$index])) {
            $newQty = max(1, $qty);
            $item = Item::find($this->cart[$index]['item_id']);
            if ($item) {
                $quotaError = $this->checkQuota($item, $newQty);
                if ($quotaError) {
                    $this->addError('cart', $quotaError);

                    return;
                }
            }
            $this->cart[$index]['quantity'] = $newQty;
        }
    }

    public function removeItem(int $index): void
    {
        unset($this->cart[$index]);
        $this->cart = array_values($this->cart);
    }

    public function submit()
    {
        // 1. Business rule check for routine schedule
        if (! $this->is_cito && ! $this->isRoutineScheduleDay()) {
            $this->addError('cart', 'Pengajuan rutin hanya dibuka pada hari Senin dan Kamis. Hari ini di luar jadwal, silakan aktifkan opsi "Pengajuan Darurat (CITO)" di bawah jika kebutuhan mendesak.');

            return;
        }

        $rules = [
            'requester_name' => 'required|string|max:100',
            'requester_phone' => 'nullable|string|max:20',
            'notes' => 'nullable|string|max:500',
            'cart' => 'required|array|min:1',
            'cart.*.item_id' => 'required|exists:items,id',
            'cart.*.quantity' => 'required|integer|min:1',
        ];

        $messages = [
            'requester_name.required' => 'Nama pemohon wajib diisi.',
            'cart.min' => 'Tambahkan minimal 1 barang ke daftar pengajuan.',
            'cart.required' => 'Tambahkan minimal 1 barang ke daftar pengajuan.',
        ];

        // 2. Validate CITO requirements
        if ($this->is_cito) {
            $rules['cito_reason'] = 'required|string|min:5|max:500';
            $rules['approved_by_karu'] = 'required|string|min:3|max:100';

            $messages['cito_reason.required'] = 'Alasan keperluan darurat/CITO wajib diisi.';
            $messages['approved_by_karu.required'] = 'Nama Kepala Ruangan (Karu) yang menyetujui wajib diisi.';
        }

        $this->validate($rules, $messages);

        // 3. Final Quota verification
        if (! $this->is_cito) {
            foreach ($this->cart as $row) {
                $item = Item::find($row['item_id']);
                if ($item) {
                    $quotaErr = $this->checkQuota($item, $row['quantity']);
                    if ($quotaErr) {
                        $this->addError('cart', $quotaErr);

                        return;
                    }
                }
            }
        }

        $ticketNo = DB::transaction(function () {
            $ticketNo = RequestModel::generateTicketNo();
            $slaMinutes = $this->is_cito
                ? 10
                : (int) Setting::getValue('default_sla_minutes', 10);

            $request = RequestModel::create([
                'ticket_no' => $ticketNo,
                'unit_id' => $this->unit->id,
                'requester_name' => $this->requester_name,
                'requester_phone' => $this->requester_phone ?: '',
                'is_cito' => $this->is_cito,
                'is_off_schedule' => ! $this->isRoutineScheduleDay(),
                'cito_reason' => $this->is_cito ? $this->cito_reason : null,
                'approved_by_karu' => $this->is_cito ? $this->approved_by_karu : null,
                'status' => 'diajukan',
                'submitted_at' => now(),
                'sla_due_at' => now()->addMinutes($slaMinutes),
            ]);

            foreach ($this->cart as $row) {
                RequestItem::create([
                    'request_id' => $request->id,
                    'item_id' => $row['item_id'],
                    'qty' => $row['quantity'],
                ]);
            }

            RequestStatusLog::create([
                'request_id' => $request->id,
                'status' => 'diajukan',
                'changed_by' => null,
            ]);

            return $ticketNo;
        });

        return redirect()->route('ruangan.tracking', [
            'token' => $this->token,
            'ticketNo' => $ticketNo,
        ]);
    }

    public function render()
    {
        $categories = ItemCategory::orderBy('name')->get();

        $itemQuery = Item::with('category')->where('is_active', true);

        // Filter based on available_days for routine orders (e.g. Tisu only on Monday)
        if (! $this->is_cito) {
            $currentDay = now()->dayOfWeekIso; // 1 = Monday .. 7 = Sunday
            $itemQuery->where(function ($q) use ($currentDay) {
                $q->whereNull('available_days')
                    ->orWhereJsonContains('available_days', $currentDay);
            });
        }

        if (! empty($this->selectedCategory)) {
            $itemQuery->where('category_id', $this->selectedCategory);
        }

        if (! empty($this->itemSearch)) {
            $term = '%'.trim($this->itemSearch).'%';
            $itemQuery->where('name', 'like', $term);
        }

        $pickerItems = $itemQuery->orderBy('name')->take(50)->get();

        return view('livewire.ruangan.form-pengajuan', [
            'categories' => $categories,
            'pickerItems' => $pickerItems,
            'isRoutineDay' => $this->isRoutineScheduleDay(),
        ])->layout('layouts.ruangan', ['unit' => $this->unit]);
    }
}
