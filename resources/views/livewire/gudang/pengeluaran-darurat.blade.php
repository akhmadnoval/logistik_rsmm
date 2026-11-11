<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <span class="w-3.5 h-3.5 rounded-full bg-amber-500 shadow-xs shadow-amber-500/50"></span>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pengeluaran Barang Darurat (Walk-In / CITO)</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Pencatatan langsung pengeluaran barang mendesak di loket gudang tanpa tiket awal.</p>
        </div>
    </div>

    <!-- Main Grid: Form (Left) & Recent Table (Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Emergency Dispatch Form (5 Columns) -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-7 space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-base font-bold text-slate-900">Form Pengeluaran Kilat</h2>
                <p class="text-xs text-slate-500 mt-0.5">Stok barang akan otomatis terpotong dan mutasi langsung tercatat ke kartu stok.</p>
            </div>

            <form wire:submit="submit" class="space-y-5">
                <!-- Unit Ruangan (Searchable Dropdown) -->
                <div class="relative" 
                    x-data="{
                        open: false,
                        search: '',
                        units: {{ Js::from($units->map(fn($u) => [
                            'id' => $u->id,
                            'name' => $u->name,
                            'group' => ucfirst($u->group),
                        ])) }},
                        get selectedUnit() {
                            let currentId = $wire.unit_id;
                            if (!currentId) return null;
                            return this.units.find(u => u.id == currentId) || null;
                        },
                        get filteredUnits() {
                            if (!this.search.trim()) return this.units;
                            let q = this.search.toLowerCase();
                            return this.units.filter(u => 
                                u.name.toLowerCase().includes(q) || 
                                u.group.toLowerCase().includes(q)
                            );
                        },
                        selectUnit(id) {
                            $wire.set('unit_id', id);
                            this.open = false;
                            this.search = '';
                        }
                    }" 
                    @click.outside="open = false"
                    @keydown.escape.window="open = false">
                    
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Unit Ruangan Peminta <span class="text-rose-500">*</span>
                    </label>

                    <button type="button" 
                        @click="open = !open; if(open) { $nextTick(() => $refs.unitSearchInput.focus()); }"
                        class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 bg-white text-left text-sm font-medium flex items-center justify-between focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition shadow-xs hover:border-slate-400 cursor-pointer">
                        <span class="truncate" :class="selectedUnit ? 'text-slate-900 font-bold' : 'text-slate-400'"
                              x-text="selectedUnit ? `${selectedUnit.name} (${selectedUnit.group})` : '-- Pilih Unit Ruangan (Ketik untuk Cari) --'">
                        </span>
                        <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 shrink-0 ml-2" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    @error('unit_id') <span class="text-xs text-rose-500 mt-1.5 block font-semibold">{{ $message }}</span> @enderror

                    <!-- Dropdown Menu -->
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         style="display: none;"
                         class="absolute top-full left-0 right-0 mt-1.5 z-50 bg-white rounded-xl border border-slate-200 shadow-2xl overflow-hidden">
                        
                        <div class="p-2.5 border-b border-slate-100 bg-slate-50 sticky top-0 z-10">
                            <div class="relative">
                                <input type="text" 
                                    x-ref="unitSearchInput"
                                    x-model="search" 
                                    placeholder="Cari nama ruangan..." 
                                    @click.stop
                                    class="w-full pl-9 pr-4 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-hidden font-medium">
                                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>

                        <div class="max-h-56 overflow-y-auto divide-y divide-slate-100 text-sm">
                            <template x-for="unit in filteredUnits" :key="unit.id">
                                <button type="button" 
                                    @click="selectUnit(unit.id)"
                                    class="w-full px-4 py-2.5 text-left flex items-center justify-between hover:bg-emerald-50/80 transition-colors cursor-pointer"
                                    :class="{'font-bold bg-emerald-50 text-emerald-900': $wire.unit_id == unit.id, 'text-slate-800': $wire.unit_id != unit.id}">
                                    <div>
                                        <span x-text="unit.name"></span>
                                        <span class="text-xs text-slate-400 ml-1.5" x-text="`(${unit.group})`"></span>
                                    </div>
                                    <span x-show="$wire.unit_id == unit.id" class="text-emerald-600 font-bold">✓</span>
                                </button>
                            </template>
                            <div x-show="filteredUnits.length === 0" class="p-4 text-xs text-slate-400 text-center">
                                Ruangan tidak ditemukan
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Barang (Searchable Dropdown) -->
                <div class="relative" 
                    x-data="{
                        open: false,
                        search: '',
                        items: {{ Js::from($items->map(fn($it) => [
                            'id' => $it->id,
                            'name' => $it->name,
                            'stock' => $it->stock,
                            'unit' => $it->unit_of_measure ?? 'pcs',
                        ])) }},
                        get selectedItem() {
                            let currentId = $wire.item_id;
                            if (!currentId) return null;
                            return this.items.find(i => i.id == currentId) || null;
                        },
                        get filteredItems() {
                            if (!this.search.trim()) return this.items;
                            let q = this.search.toLowerCase();
                            return this.items.filter(i => i.name.toLowerCase().includes(q));
                        },
                        selectItem(id) {
                            $wire.set('item_id', id);
                            this.open = false;
                            this.search = '';
                        }
                    }" 
                    @click.outside="open = false"
                    @keydown.escape.window="open = false">
                    
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Pilih Barang Logistik <span class="text-rose-500">*</span>
                    </label>

                    <button type="button" 
                        @click="open = !open; if(open) { $nextTick(() => $refs.itemSearchInput.focus()); }"
                        class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 bg-white text-left text-sm font-medium flex items-center justify-between focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition shadow-xs hover:border-slate-400 cursor-pointer">
                        <span class="truncate" :class="selectedItem ? 'text-slate-900 font-bold' : 'text-slate-400'"
                              x-text="selectedItem ? `${selectedItem.name} (Stok: ${selectedItem.stock} ${selectedItem.unit})` : '-- Pilih Barang (Ketik untuk Cari) --'">
                        </span>
                        <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 shrink-0 ml-2" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    @error('item_id') <span class="text-xs text-rose-500 mt-1.5 block font-semibold">{{ $message }}</span> @enderror

                    <!-- Dropdown Menu -->
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         style="display: none;"
                         class="absolute top-full left-0 right-0 mt-1.5 z-50 bg-white rounded-xl border border-slate-200 shadow-2xl overflow-hidden">
                        
                        <div class="p-2.5 border-b border-slate-100 bg-slate-50 sticky top-0 z-10">
                            <div class="relative">
                                <input type="text" 
                                    x-ref="itemSearchInput"
                                    x-model="search" 
                                    placeholder="Ketik nama barang..." 
                                    @click.stop
                                    class="w-full pl-9 pr-4 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-hidden font-medium">
                                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>

                        <div class="max-h-56 overflow-y-auto divide-y divide-slate-100 text-sm">
                            <template x-for="item in filteredItems" :key="item.id">
                                <button type="button" 
                                    @click="selectItem(item.id)"
                                    class="w-full px-4 py-2.5 text-left flex items-center justify-between hover:bg-emerald-50/80 transition-colors cursor-pointer"
                                    :class="{'font-bold bg-emerald-50 text-emerald-900': $wire.item_id == item.id, 'text-slate-800': $wire.item_id != item.id}">
                                    <div>
                                        <span x-text="item.name"></span>
                                        <span class="text-xs text-slate-400 ml-1.5" x-text="`(Stok: ${item.stock} ${item.unit})`"></span>
                                    </div>
                                    <span x-show="$wire.item_id == item.id" class="text-emerald-600 font-bold">✓</span>
                                </button>
                            </template>
                            <div x-show="filteredItems.length === 0" class="p-4 text-xs text-slate-400 text-center">
                                Barang tidak ditemukan
                            </div>
                        </div>
                    </div>

                    <!-- Current stock indicator -->
                    @if($selectedItem)
                        <div class="mt-2.5 p-3.5 rounded-xl bg-slate-50 border border-slate-200/90 flex items-center justify-between text-sm">
                            <span class="text-slate-600 font-medium">Sisa Stok di Gudang:</span>
                            <span class="font-black {{ $selectedItem->stock <= $selectedItem->min_stock ? 'text-rose-600' : 'text-emerald-700' }}">
                                {{ $selectedItem->stock }} {{ $selectedItem->unit_of_measure }}
                            </span>
                        </div>
                    @endif
                </div>

                <!-- Jumlah -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Jumlah Pengeluaran <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" min="1" wire:model="qty"
                        class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition"
                        placeholder="Contoh: 1">
                    @error('qty') <span class="text-xs text-rose-500 mt-1.5 block font-semibold">{{ $message }}</span> @enderror
                </div>

                <!-- Nama Pengambil -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Nama Staf Pengambil <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" wire:model="taker_name"
                        class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition"
                        placeholder="Nama perawat / staf yang datang ke gudang">
                    @error('taker_name') <span class="text-xs text-rose-500 mt-1.5 block font-semibold">{{ $message }}</span> @enderror
                </div>

                <!-- Alasan Keperluan Darurat -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Alasan Keperluan Darurat / CITO <span class="text-rose-500">*</span>
                    </label>
                    <textarea wire:model="reason" rows="2"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition"
                        placeholder="Contoh: Pasien darurat di IGD memerlukan stok tambahan kasa steril"></textarea>
                    @error('reason') <span class="text-xs text-rose-500 mt-1.5 block font-semibold">{{ $message }}</span> @enderror
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-3.5 px-6 min-h-[50px] bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-white text-sm font-bold rounded-xl shadow-md shadow-amber-500/20 transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span>Keluarkan Barang Sekarang</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Recent Emergency Dispatches Table (7 Columns) -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-7 space-y-5 flex flex-col">
            <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Riwayat Pengeluaran Darurat (Walk-In)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar transaksi darurat yang langsung dipotong dari stok</p>
                </div>
            </div>

            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-slate-600 bg-slate-50 border-b border-slate-200 uppercase text-xs font-bold tracking-wider">
                            <th class="py-3 px-3.5">Waktu</th>
                            <th class="py-3 px-3.5">Unit Ruangan</th>
                            <th class="py-3 px-3.5">Barang</th>
                            <th class="py-3 px-3.5 text-right">Jumlah</th>
                            <th class="py-3 px-3.5">Keterangan / Pengambil</th>
                            <th class="py-3 px-3.5">Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentMovements as $movement)
                            <tr class="text-slate-700 hover:bg-slate-50/60">
                                <td class="py-4 px-3.5 whitespace-nowrap text-xs text-slate-500 font-mono">{{ $movement->created_at->format('d/m H:i') }}</td>
                                <td class="py-4 px-3.5 font-bold text-slate-900">{{ $movement->unit->name ?? '-' }}</td>
                                <td class="py-4 px-3.5 font-medium text-slate-800">{{ $movement->item->name ?? '-' }}</td>
                                <td class="py-4 px-3.5 text-right font-black text-rose-600">
                                    -{{ $movement->qty }} {{ $movement->item->unit_of_measure ?? 'pcs' }}
                                </td>
                                <td class="py-4 px-3.5 text-slate-600 max-w-[200px] truncate text-xs" title="{{ $movement->reference }}">
                                    {{ $movement->reference }}
                                </td>
                                <td class="py-4 px-3.5 text-slate-600 whitespace-nowrap text-xs">{{ $movement->createdBy->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-16 text-center text-sm text-slate-400">
                                    Belum ada catatan pengeluaran darurat walk-in.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-2">
                {{ $recentMovements->links() }}
            </div>
        </div>
    </div>
</div>
