<?php

namespace App\Livewire\Ruangan;

use App\Models\Asset;
use App\Models\AssetLoan;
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

    // Mode: 'barang' (Permintaan Barang) | 'pinjam_alat' (Peminjaman Alat)
    public string $requestMode = 'barang';

    public string $requester_name = '';

    public string $requester_phone = '';

    public string $notes = '';

    // CITO / Darurat fields
    public bool $is_cito = false;

    public string $cito_reason = '';

    public string $approved_by_karu = '';

    public array $cart = []; // [['item_id' => int|null, 'is_custom' => bool, 'quantity' => 1, 'item_name' => '', 'unit_of_measure' => '', 'custom_notes' => '']]

    public bool $showItemPickerModal = false;

    // Picker mode: 'catalog' | 'custom'
    public string $pickerMode = 'catalog';

    public string $itemSearch = '';

    public string $selectedCategory = '';

    public int $pickerQuantity = 1;

    public ?int $pickerItemId = null;

    /** @var array<int, bool> */
    public array $selectedItems = [];

    /** @var array<int, int> */
    public array $selectedQuantities = [];

    // Custom / non-catalog item fields
    public string $custom_item_name = '';

    public string $custom_unit = 'Pcs';

    public string $custom_notes = '';

    // Asset loan fields (when requestMode === 'pinjam_alat')
    public ?int $loan_asset_id = null;

    public string $loan_due_return_at = '';

    public string $loan_purpose = '';

    public function mount(string $token): void
    {
        $this->token = $token;
        $this->unit = Unit::where('qr_token', $token)->where('is_active', true)->firstOrFail();
        $this->loan_due_return_at = now()->addDays(3)->toDateString();

        $lastPhone = RequestModel::where('unit_id', $this->unit->id)
            ->whereNotNull('requester_phone')
            ->where('requester_phone', '!=', '')
            ->latest('id')
            ->value('requester_phone');

        if ($lastPhone) {
            $this->requester_phone = $lastPhone;
        }

        if (request()->query('mode') === 'pinjam_alat') {
            $this->requestMode = 'pinjam_alat';
            $assetId = (int) request()->query('asset_id');
            if ($assetId > 0) {
                $asset = Asset::find($assetId);
                if ($asset && $asset->isAvailableForLoan()) {
                    $this->loan_asset_id = $asset->id;
                }
            }
        }
    }

    public function setRequestMode(string $mode): void
    {
        if (in_array($mode, ['barang', 'pinjam_alat'], true)) {
            $this->requestMode = $mode;
            $this->resetValidation();
        }
    }

    /**
     * Determine if current day is an official routine submission day for this unit.
     */
    public function isRoutineScheduleDay(): bool
    {
        return $this->unit->isRoutineDayToday();
    }

    public function toggleCito(): void
    {
        $this->is_cito = ! $this->is_cito;
        $this->resetValidation();
    }

    public function openItemPicker(string $mode = 'catalog'): void
    {
        $this->resetValidation();
        $this->pickerMode = in_array($mode, ['catalog', 'custom'], true) ? $mode : 'catalog';
        $this->itemSearch = '';
        $this->selectedCategory = '';
        $this->pickerQuantity = 1;
        $this->pickerItemId = null;
        $this->selectedItems = [];
        $this->selectedQuantities = [];
        $this->custom_item_name = '';
        $this->custom_unit = 'Pcs';
        $this->custom_notes = '';
        $this->showItemPickerModal = true;
    }

    public function setPickerMode(string $mode): void
    {
        $this->resetValidation();
        $this->pickerMode = in_array($mode, ['catalog', 'custom'], true) ? $mode : 'catalog';
    }

    public function closeItemPicker(): void
    {
        $this->showItemPickerModal = false;
        $this->pickerItemId = null;
        $this->selectedItems = [];
        $this->selectedQuantities = [];
    }

    public function toggleSelectItem(int $itemId): void
    {
        if (! empty($this->selectedItems[$itemId])) {
            unset($this->selectedItems[$itemId], $this->selectedQuantities[$itemId]);
        } else {
            $this->selectedItems[$itemId] = true;
            $this->selectedQuantities[$itemId] = max(1, (int) ($this->selectedQuantities[$itemId] ?? 1));
        }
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

        if ($quota && $quota->max_qty > 0) {
            $totalPeriodQty = $qty;
            if ($quota->period === 'per_week') {
                $alreadyRequestedThisWeek = (int) RequestItem::where('item_id', $item->id)
                    ->whereHas('request', function ($rq) {
                        $rq->where('unit_id', $this->unit->id)
                            ->where('is_cito', false)
                            ->whereBetween('submitted_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    })
                    ->sum('qty');
                $totalPeriodQty += $alreadyRequestedThisWeek;
            }

            if ($totalPeriodQty > $quota->max_qty) {
                $periodText = $quota->period === 'per_week' ? 'per minggu' : 'per pengajuan';

                return "Batas kuota {$item->name} untuk {$this->unit->name} adalah {$quota->max_qty} {$item->unit_of_measure} ({$periodText}). Jika membutuhkan tambahan mendesak, silakan langsung ke Gudang Logistik.";
            }
        }

        return null;
    }

    public function addSelectedItem(): void
    {
        if ($this->pickerMode === 'custom') {
            $this->validate([
                'custom_item_name' => 'required|string|min:2|max:150',
                'custom_unit' => 'required|string|max:50',
                'pickerQuantity' => 'required|integer|min:1',
                'custom_notes' => 'nullable|string|max:255',
            ], [
                'custom_item_name.required' => 'Nama barang yang diminta wajib diisi.',
                'custom_unit.required' => 'Satuan barang wajib diisi.',
                'pickerQuantity.min' => 'Jumlah minimal 1.',
            ]);

            $itemName = trim($this->custom_item_name);
            $unitLabel = trim($this->custom_unit);
            $notes = trim($this->custom_notes);
            $qtyToAdd = max(1, $this->pickerQuantity);

            // Merge if identical custom item is already in cart
            foreach ($this->cart as $index => $row) {
                if (! empty($row['is_custom']) && strcasecmp($row['item_name'], $itemName) === 0) {
                    $this->cart[$index]['quantity'] += $qtyToAdd;
                    $this->closeItemPicker();

                    return;
                }
            }

            $this->cart[] = [
                'item_id' => null,
                'is_custom' => true,
                'item_name' => $itemName,
                'category_name' => 'Non-Katalog / Usulan Baru',
                'unit_of_measure' => $unitLabel,
                'custom_notes' => $notes,
                'quantity' => $qtyToAdd,
            ];

            $this->closeItemPicker();

            return;
        }

        $chosenIds = array_keys(array_filter($this->selectedItems));
        $itemsToProcess = [];

        if (count($chosenIds) > 0) {
            foreach ($chosenIds as $id) {
                $itemsToProcess[(int) $id] = max(1, (int) ($this->selectedQuantities[$id] ?? 1));
            }
        } elseif ($this->pickerItemId) {
            $itemsToProcess[(int) $this->pickerItemId] = max(1, $this->pickerQuantity);
        } else {
            $this->addError('picker', 'Silakan pilih minimal 1 barang terlebih dahulu.');

            return;
        }

        $validatedRows = [];

        foreach ($itemsToProcess as $itemId => $qtyToAdd) {
            $item = Item::find($itemId);
            if (! $item) {
                continue;
            }

            if ($item->isDamaged()) {
                $statusLabel = $item->condition === 'perbaikan' ? 'dalam perbaikan' : 'rusak';
                $this->addError('picker', "Barang {$item->name} sedang berstatus {$statusLabel} dan tidak dapat diajukan.");

                return;
            }

            if ($item->stock <= 0) {
                $this->addError('picker', "Stok barang {$item->name} saat ini habis (0 {$item->unit_of_measure}).");

                return;
            }

            $existingIndex = null;
            $currentCartQty = 0;
            foreach ($this->cart as $index => $row) {
                if (($row['item_id'] ?? null) == $item->id) {
                    $existingIndex = $index;
                    $currentCartQty = $row['quantity'];
                    break;
                }
            }

            $newTotalQty = $currentCartQty + $qtyToAdd;
            if ($newTotalQty > $item->stock) {
                $this->addError('picker', "Jumlah diminta ({$newTotalQty}) melebihi sisa stok gudang untuk {$item->name} ({$item->stock} {$item->unit_of_measure}).");

                return;
            }

            $quotaError = $this->checkQuota($item, $newTotalQty);
            if ($quotaError) {
                $this->addError('picker', $quotaError);

                return;
            }

            $validatedRows[] = [
                'item' => $item,
                'existingIndex' => $existingIndex,
                'newTotalQty' => $newTotalQty,
            ];
        }

        foreach ($validatedRows as $entry) {
            $item = $entry['item'];
            if ($entry['existingIndex'] !== null) {
                $this->cart[$entry['existingIndex']]['quantity'] = $entry['newTotalQty'];
            } else {
                $this->cart[] = [
                    'item_id' => $item->id,
                    'is_custom' => false,
                    'item_name' => $item->name,
                    'category_name' => $item->category->name ?? 'Umum',
                    'unit_of_measure' => $item->unit_of_measure,
                    'custom_notes' => '',
                    'quantity' => $entry['newTotalQty'],
                ];
            }
        }

        $this->closeItemPicker();
    }

    public function incrementQuantity(int $index): void
    {
        if (! isset($this->cart[$index])) {
            return;
        }

        $this->updateQuantity($index, (int) $this->cart[$index]['quantity'] + 1);
    }

    public function decrementQuantity(int $index): void
    {
        if (! isset($this->cart[$index])) {
            return;
        }

        $this->updateQuantity($index, (int) $this->cart[$index]['quantity'] - 1);
    }

    public function updateQuantity(int $index, int $qty): void
    {
        $this->resetErrorBag('cart');

        if (isset($this->cart[$index])) {
            $newQty = max(1, $qty);
            $itemId = $this->cart[$index]['item_id'] ?? null;

            if ($itemId) {
                $item = Item::find($itemId);
                if ($item) {
                    if ($item->isDamaged() || $item->stock <= 0) {
                        $this->addError('cart', "Barang {$item->name} tidak tersedia (stok habis atau kondisi rusak).");

                        return;
                    }
                    if ($newQty > $item->stock) {
                        $this->addError('cart', "Jumlah {$item->name} melebihi stok gudang ({$item->stock} {$item->unit_of_measure}).");

                        return;
                    }
                    $quotaError = $this->checkQuota($item, $newQty);
                    if ($quotaError) {
                        $this->addError('cart', $quotaError);

                        return;
                    }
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
        // 1. Business rule check for unit's assigned routine schedule
        if (! $this->isRoutineScheduleDay()) {
            $this->addError('cart', "Hari ini di luar jadwal rutin unit {$this->unit->name} ({$this->unit->formattedScheduleDays()}). Jika membutuhkan barang mendesak, silakan langsung datang ke Gudang Logistik.");

            return;
        }

        $rules = [
            'requester_name' => 'required|string|max:100',
            'requester_phone' => 'required|string|min:8|max:20',
            'notes' => 'nullable|string|max:500',
            'cart' => 'required|array|min:1',
            'cart.*.item_id' => 'nullable|exists:items,id',
            'cart.*.quantity' => 'required|integer|min:1',
        ];

        $messages = [
            'requester_name.required' => 'Nama pemohon wajib diisi.',
            'requester_phone.required' => 'No. WhatsApp pemohon wajib diisi agar gudang bisa mengabari saat barang siap diambil.',
            'requester_phone.min' => 'Nomor WhatsApp minimal 8 digit.',
            'cart.min' => 'Tambahkan minimal 1 barang ke daftar pengajuan.',
            'cart.required' => 'Tambahkan minimal 1 barang ke daftar pengajuan.',
        ];

        $this->validate($rules, $messages);

        // 3. Final Stock, Condition & Quota verification for catalog items
        foreach ($this->cart as $row) {
            if (! empty($row['item_id'])) {
                $item = Item::find($row['item_id']);
                if ($item) {
                    if ($item->isDamaged()) {
                        $this->addError('cart', "Barang {$item->name} berstatus rusak/perbaikan dan tidak dapat diajukan.");

                        return;
                    }
                    if ($item->stock <= 0 || $row['quantity'] > $item->stock) {
                        $this->addError('cart', "Stok {$item->name} tidak mencukupi (tersedia {$item->stock} {$item->unit_of_measure}).");

                        return;
                    }
                    if (! $this->is_cito) {
                        $quotaErr = $this->checkQuota($item, $row['quantity']);
                        if ($quotaErr) {
                            $this->addError('cart', $quotaErr);

                            return;
                        }
                    }
                }
            } elseif (empty($row['item_name'])) {
                $this->addError('cart', 'Terdapat baris barang yang belum lengkap.');

                return;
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
                $isCustom = empty($row['item_id']);
                RequestItem::create([
                    'request_id' => $request->id,
                    'item_id' => $isCustom ? null : $row['item_id'],
                    'custom_item_name' => $isCustom ? $row['item_name'] : null,
                    'custom_unit' => $isCustom ? ($row['unit_of_measure'] ?? 'Pcs') : null,
                    'custom_notes' => $isCustom ? ($row['custom_notes'] ?? null) : null,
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

    public function submitLoan(): void
    {
        $this->validate([
            'requester_name' => 'required|string|max:100',
            'requester_phone' => 'nullable|string|max:20',
            'loan_asset_id' => 'required|exists:assets,id',
            'loan_due_return_at' => 'required|date|after_or_equal:today',
            'loan_purpose' => 'required|string|min:5|max:255',
        ], [
            'requester_name.required' => 'Nama peminjam wajib diisi.',
            'loan_asset_id.required' => 'Silakan pilih alat yang ingin dipinjam.',
            'loan_due_return_at.required' => 'Rencana tanggal pengembalian wajib diisi.',
            'loan_due_return_at.after_or_equal' => 'Tanggal pengembalian tidak boleh di masa lalu.',
            'loan_purpose.required' => 'Keperluan peminjaman wajib diisi.',
            'loan_purpose.min' => 'Keperluan peminjaman minimal 5 karakter.',
        ]);

        $asset = Asset::findOrFail($this->loan_asset_id);

        if (! $asset->isAvailableForLoan()) {
            $this->addError('loan_asset_id', "Alat {$asset->name} sedang dipinjam unit lain atau berstatus rusak/perbaikan.");

            return;
        }

        $hasPending = AssetLoan::where('asset_id', $asset->id)
            ->where('unit_id', $this->unit->id)
            ->whereIn('status', ['diajukan', 'dipinjam'])
            ->exists();

        if ($hasPending) {
            $this->addError('loan_asset_id', 'Unit Anda sudah memiliki pengajuan pinjaman aktif untuk alat ini.');

            return;
        }

        $loan = AssetLoan::create([
            'loan_no' => AssetLoan::generateLoanNo(),
            'asset_id' => $asset->id,
            'unit_id' => $this->unit->id,
            'borrower_name' => $this->requester_name,
            'borrower_phone' => $this->requester_phone ?: null,
            'purpose' => $this->loan_purpose,
            'status' => 'diajukan',
            'requested_at' => now(),
            'due_return_at' => $this->loan_due_return_at,
        ]);

        session()->flash('loan_success', "Pengajuan peminjaman alat {$asset->name} ({$loan->loan_no}) berhasil dikirim ke Gudang Logistik!");
        $this->reset(['loan_asset_id', 'loan_purpose']);
        $this->loan_due_return_at = now()->addDays(3)->toDateString();
    }

    public function render()
    {
        $categories = ItemCategory::orderBy('name')->get();

        $itemQuery = Item::with('category')->where('is_active', true);

        if (! empty($this->selectedCategory)) {
            $itemQuery->where('category_id', $this->selectedCategory);
        }

        if (! empty($this->itemSearch)) {
            $term = '%'.trim($this->itemSearch).'%';
            $itemQuery->where('name', 'like', $term);
        }

        $pickerItems = $itemQuery->orderBy('name')->take(50)->get();
        $assets = Asset::with('borrowedByUnit')->orderBy('seq_no')->get();

        $pickerItemIds = $pickerItems->pluck('id')->all();
        $quotas = ItemQuota::whereIn('item_id', $pickerItemIds)
            ->where(function ($q): void {
                $q->where('unit_id', $this->unit->id)->orWhereNull('unit_id');
            })
            ->orderByRaw('unit_id IS NULL ASC')
            ->get()
            ->unique('item_id')
            ->keyBy('item_id');

        $weeklyUsed = RequestItem::query()
            ->selectRaw('item_id, SUM(qty) as total_qty')
            ->whereIn('item_id', $pickerItemIds)
            ->whereHas('request', function ($rq): void {
                $rq->where('unit_id', $this->unit->id)
                    ->where('is_cito', false)
                    ->whereBetween('submitted_at', [now()->startOfWeek(), now()->endOfWeek()]);
            })
            ->groupBy('item_id')
            ->pluck('total_qty', 'item_id');

        $showQuotaGlobal = Setting::getValue('show_quota_to_unit', '1') === '1';
        $quotaMap = [];
        foreach ($quotas as $itemId => $quota) {
            $used = (int) ($weeklyUsed[$itemId] ?? 0);
            $quotaMap[$itemId] = [
                'max_qty' => $quota->max_qty,
                'period' => $quota->period,
                'remaining' => $quota->period === 'per_week' ? max(0, $quota->max_qty - $used) : $quota->max_qty,
                'show_to_unit' => $showQuotaGlobal && (bool) ($quota->show_to_unit ?? true),
            ];
        }

        $dayNames = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        return view('livewire.ruangan.form-pengajuan', [
            'categories' => $categories,
            'pickerItems' => $pickerItems,
            'quotaMap' => $quotaMap,
            'showQuotaToUnit' => Setting::getValue('show_quota_to_unit', '1') === '1',
            'assets' => $assets,
            'isRoutineDay' => $this->isRoutineScheduleDay(),
            'todayName' => $dayNames[now()->dayOfWeekIso] ?? now()->isoFormat('dddd'),
        ])->layout('layouts.ruangan', ['unit' => $this->unit]);
    }
}
