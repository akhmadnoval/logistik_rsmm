<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Katalog Barang</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola katalog barang logistik, stok, dan batasan kuota per unit.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" wire:click="downloadTemplate"
                class="inline-flex items-center gap-2 px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-300 rounded-lg text-sm font-semibold transition cursor-pointer">
                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Template CSV</span>
            </button>

            <button type="button" wire:click="openImportModal"
                class="inline-flex items-center gap-2 px-3.5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                <span>Import CSV</span>
            </button>

            <button type="button" wire:click="openCreateModal"
                class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg text-sm font-semibold transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Barang</span>
            </button>
        </div>
    </div>

    <!-- Controls: Filter by Category, Low Stock Toggle, Search -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-xs flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
        <div class="flex items-center gap-3 flex-wrap">
            <select wire:model.live="categoryFilter"
                class="px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-sm bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>

            <button type="button" wire:click="$toggle('lowStockOnly')"
                class="px-4 py-2.5 min-h-[44px] rounded-xl text-sm font-bold transition flex items-center gap-2 cursor-pointer {{ $lowStockOnly ? 'bg-rose-100 text-rose-800 border border-rose-300 shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 border border-transparent' }}">
                <span class="w-2 h-2 rounded-full {{ $lowStockOnly ? 'bg-rose-600' : 'bg-slate-400' }}"></span>
                <span>Stok Menipis</span>
            </button>
        </div>

        <div class="relative w-full md:w-80">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama barang..."
                class="w-full pl-10 pr-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition">
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
    </div>

    <!-- Items Table -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 uppercase text-xs font-bold tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Nama Barang</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4 text-right">Stok Saat Ini</th>
                        <th class="py-3.5 px-4 text-right">Min. Stok</th>
                        <th class="py-3.5 px-4">Aturan Kuota</th>
                        <th class="py-3.5 px-4">Kondisi Fisik</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $item)
                        @php
                            $isLow = $item->stock <= $item->min_stock;
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-4 px-4 font-bold text-slate-900 text-base">
                                <div>{{ $item->name }}</div>
                                @if($item->batch_no || $item->expired_at)
                                    <div class="flex items-center gap-2 mt-0.5 text-xs font-normal">
                                        @if($item->batch_no)
                                            <span class="font-mono text-slate-500">Batch: {{ $item->batch_no }}</span>
                                        @endif
                                        @if($item->expired_at)
                                            <span class="inline-flex items-center gap-1 font-semibold {{ $item->isExpired() ? 'text-rose-700 bg-rose-50 px-1.5 py-0.5 rounded' : ($item->isNearExpiry() ? 'text-amber-700 bg-amber-50 px-1.5 py-0.5 rounded' : 'text-slate-500') }}">
                                                Exp: {{ $item->expired_at->format('d/m/Y') }}
                                                @if($item->isExpired())
                                                    (KEDALUWARSA)
                                                @elseif($item->isNearExpiry())
                                                    (&le; 90 hari)
                                                @endif
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-slate-600 font-medium">
                                {{ $item->category->name ?? '-' }}
                            </td>
                            <td class="py-4 px-4 text-right">
                                <span class="inline-flex px-3 py-1 rounded-lg text-sm font-black {{ $item->stock <= 0 ? 'bg-rose-100 text-rose-700' : ($isLow ? 'bg-amber-100 text-amber-800' : 'bg-emerald-50 text-emerald-800 border border-emerald-200') }}">
                                    {{ $item->stock }} {{ $item->unit_of_measure }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-right text-slate-500 font-medium">
                                {{ $item->min_stock }} {{ $item->unit_of_measure }}
                            </td>
                            <td class="py-4 px-4">
                                @if($item->quotas->isNotEmpty())
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                        {{ $item->quotas->count() }} aturan kuota
                                    </span>
                                @else
                                    <span class="text-slate-400">Bebas kuota</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <select wire:change="updateCondition({{ $item->id }}, $event.target.value)"
                                    class="px-2.5 py-1.5 rounded-lg text-xs font-bold border outline-hidden cursor-pointer {{ ($item->condition ?? 'baik') === 'rusak' ? 'bg-rose-50 text-rose-800 border-rose-300' : (($item->condition ?? 'baik') === 'perbaikan' ? 'bg-amber-50 text-amber-800 border-amber-300' : 'bg-emerald-50 text-emerald-800 border-emerald-200') }}">
                                    <option value="baik" {{ ($item->condition ?? 'baik') === 'baik' ? 'selected' : '' }}>Baik</option>
                                    <option value="perbaikan" {{ ($item->condition ?? 'baik') === 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                                    <option value="rusak" {{ ($item->condition ?? 'baik') === 'rusak' ? 'selected' : '' }}>Rusak</option>
                                </select>
                            </td>
                            <td class="py-4 px-4">
                                @if($item->is_active)
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-300">Aktif</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-600 border border-slate-300">Nonaktif</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button" wire:click="openOpnameModal({{ $item->id }})"
                                        class="px-3 py-1.5 min-h-[36px] text-xs font-bold rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition cursor-pointer" title="Sesuaikan Stok Fisik (Opname)">
                                        Sesuaikan Fisik
                                    </button>

                                    <button type="button" wire:click="openQuotaModal({{ $item->id }})"
                                        class="px-3 py-1.5 min-h-[36px] text-xs font-bold rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 transition cursor-pointer" title="Atur Kuota">
                                        Kuota
                                    </button>

                                    <button type="button" wire:click="openEditModal({{ $item->id }})"
                                        class="p-2 text-slate-500 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition cursor-pointer" title="Edit Barang">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>

                                    <button type="button" wire:click="deleteItem({{ $item->id }})"
                                        wire:confirm="Hapus atau nonaktifkan barang '{{ $item->name }}'? Data dengan riwayat transaksi akan dinonaktifkan agar audit log tetap aman."
                                        class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer" title="Hapus / Nonaktifkan Barang">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-16 text-center text-sm text-slate-400">
                                Tidak ada data barang yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-slate-100">
            {{ $items->links() }}
        </div>
    </div>

    <!-- Create / Edit Item Modal -->
    @if($showFormModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-xl w-full p-8 space-y-5">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <h3 class="text-lg font-bold text-slate-900">
                        {{ $editingItemId ? 'Edit Barang' : 'Tambah Barang Logistik' }}
                    </h3>
                    <button type="button" wire:click="closeFormModal" class="text-slate-400 hover:text-slate-700 text-2xl p-1 rounded-lg">✕</button>
                </div>

                <form wire:submit="saveItem" class="space-y-4 text-sm">
                    <div>
                        <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Nama Barang *</label>
                        <input type="text" wire:model="name" placeholder="Contoh: Kassa Steril 16x16"
                            class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                        @error('name') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Kategori *</label>
                            <select wire:model="category_id"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm bg-white focus:border-emerald-500 outline-hidden">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Satuan *</label>
                            <input type="text" wire:model="unit_of_measure" placeholder="Pcs, Box, Rim, Roll, Botol"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            @error('unit_of_measure') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Stok Saat Ini *</label>
                            <input type="number" min="0" wire:model="stock"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            @error('stock') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Batas Minimum Peringatan *</label>
                            <input type="number" min="0" wire:model="min_stock"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            @error('min_stock') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Parameter BMHP / Medis -->
                    <div class="grid grid-cols-2 gap-4 p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Nomor Batch (Lot)</label>
                            <input type="text" wire:model="batch_no" placeholder="Contoh: BTC-2026-X1"
                                class="w-full px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-sm bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            @error('batch_no') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Tanggal Kedaluwarsa (Exp)</label>
                            <input type="date" wire:model="expired_at"
                                class="w-full px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-sm bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            @error('expired_at') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Available Days (BR-02: e.g. Tisu only on Monday) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 items-center">
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" wire:model="is_active" class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                            <span class="text-slate-800 font-bold text-sm">Barang Aktif (dapat diajukan ruangan)</span>
                        </label>

                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1">Kondisi Fisik Barang</label>
                            <select wire:model="condition"
                                class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-sm bg-white font-semibold focus:border-emerald-500 outline-hidden">
                                <option value="baik">Baik (Layak Pakai)</option>
                                <option value="perbaikan">Dalam Perbaikan</option>
                                <option value="rusak">Rusak</option>
                            </select>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" wire:click="closeFormModal"
                            class="px-5 py-2.5 min-h-[48px] border border-slate-300 text-slate-700 rounded-xl hover:bg-slate-50 font-semibold text-sm transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-6 py-2.5 min-h-[48px] bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md shadow-emerald-600/20 text-sm transition">
                            Simpan Data Barang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Quota Management Modal -->
    @if($showQuotaModal && $selectedItemForQuota)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-xl w-full p-8 space-y-6">
                <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Aturan Kuota Permintaan</h3>
                        <p class="text-sm text-slate-500 mt-0.5">Barang: <strong class="text-slate-900">{{ $selectedItemForQuota->name }}</strong></p>
                    </div>
                    <button type="button" wire:click="closeQuotaModal" class="text-slate-400 hover:text-slate-700 text-2xl p-1 rounded-lg">✕</button>
                </div>

                <!-- Existing Quotas List -->
                <div>
                    <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">Daftar Aturan Kuota Aktif</h4>
                    <div class="border border-slate-200 rounded-xl divide-y divide-slate-100 text-sm">
                        @forelse($selectedItemForQuota->quotas as $quota)
                            <div class="p-3.5 flex items-center justify-between">
                                <div>
                                    <p class="font-bold text-slate-900">
                                        {{ $quota->unit ? $quota->unit->name : 'Semua Unit (Global)' }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Maksimal: <strong class="text-slate-800">{{ $quota->max_qty }} {{ $selectedItemForQuota->unit_of_measure }}</strong> &bull;
                                        Periode: {{ $quota->period === 'per_request' ? 'Per Pengajuan Tiket' : 'Per Minggu' }}
                                    </p>
                                </div>
                                <button type="button" wire:click="deleteQuota({{ $quota->id }})" wire:confirm="Hapus aturan kuota ini?"
                                    class="text-rose-600 hover:text-rose-800 text-xs font-bold p-1.5 rounded-lg hover:bg-rose-50 transition">
                                    Hapus
                                </button>
                            </div>
                        @empty
                            <div class="p-5 text-center text-slate-400 text-sm">
                                Belum ada aturan kuota untuk barang ini (tidak ada batasan jumlah).
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Add/Update Quota Form -->
                <div class="bg-slate-50 p-5 rounded-xl border border-slate-200 space-y-4">
                    <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Tambah Aturan Kuota</h4>

                    <div class="grid grid-cols-1 gap-3 text-sm">
                        <!-- Unit (Searchable Dropdown) -->
                        <div class="relative" 
                            x-data="{
                                open: false,
                                search: '',
                                units: {{ Js::from($units->map(fn($u) => [
                                    'id' => (string)$u->id,
                                    'name' => $u->name,
                                ])) }},
                                get selectedName() {
                                    let currentId = $wire.quota_unit_id;
                                    if (!currentId) return 'Semua Unit (Kuota Global)';
                                    let found = this.units.find(u => u.id == currentId);
                                    return found ? found.name : 'Semua Unit (Kuota Global)';
                                },
                                get filteredUnits() {
                                    if (!this.search.trim()) return this.units;
                                    let q = this.search.toLowerCase();
                                    return this.units.filter(u => u.name.toLowerCase().includes(q));
                                },
                                selectUnit(id) {
                                    $wire.set('quota_unit_id', id);
                                    this.open = false;
                                    this.search = '';
                                }
                            }" 
                            @click.outside="open = false"
                            @keydown.escape.window="open = false">
                            
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Berlaku untuk Unit:</label>
                            
                            <button type="button" 
                                @click="open = !open; if(open) { $nextTick(() => $refs.unitQuotaSearch.focus()); }"
                                class="w-full px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 bg-white text-left text-sm font-medium flex items-center justify-between focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition shadow-xs hover:border-slate-400 cursor-pointer">
                                <span class="truncate text-slate-800" x-text="selectedName"></span>
                                <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 shrink-0 ml-2" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 translate-y-1"
                                 style="display: none;"
                                 class="absolute top-full left-0 right-0 mt-1.5 z-50 bg-white rounded-xl border border-slate-200 shadow-xl overflow-hidden">
                                
                                <div class="p-2 border-b border-slate-100 bg-slate-50 sticky top-0 z-10">
                                    <input type="text" 
                                        x-ref="unitQuotaSearch"
                                        x-model="search" 
                                        placeholder="Cari ruangan..." 
                                        @click.stop
                                        class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-300 bg-white focus:border-emerald-500 outline-hidden">
                                </div>

                                <div class="max-h-48 overflow-y-auto divide-y divide-slate-100 text-xs">
                                    <button type="button" 
                                        @click="selectUnit('')"
                                        class="w-full px-3.5 py-2 text-left flex items-center justify-between hover:bg-emerald-50 transition-colors cursor-pointer"
                                        :class="{'font-bold text-emerald-700 bg-emerald-50': !$wire.quota_unit_id, 'text-slate-700': $wire.quota_unit_id}">
                                        <span>Semua Unit (Kuota Global)</span>
                                        <span x-show="!$wire.quota_unit_id" class="text-emerald-600 font-bold">✓</span>
                                    </button>
                                    <template x-for="u in filteredUnits" :key="u.id">
                                        <button type="button" 
                                            @click="selectUnit(u.id)"
                                            class="w-full px-3.5 py-2 text-left flex items-center justify-between hover:bg-emerald-50 transition-colors cursor-pointer"
                                            :class="{'font-bold text-emerald-700 bg-emerald-50': $wire.quota_unit_id == u.id, 'text-slate-700': $wire.quota_unit_id != u.id}">
                                            <span x-text="u.name"></span>
                                            <span x-show="$wire.quota_unit_id == u.id" class="text-emerald-600 font-bold">✓</span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Jumlah Maksimal:</label>
                                <input type="number" min="1" wire:model="quota_max_qty"
                                    class="w-full px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 bg-white">
                            </div>

                            <div>
                                <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Periode Kuota:</label>
                                <select wire:model="quota_period" class="w-full px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 bg-white">
                                    <option value="per_request">Per Pengajuan Tiket</option>
                                    <option value="per_week">Per Minggu</option>
                                </select>
                            </div>
                        </div>

                        <button type="button" wire:click="addQuota"
                            class="mt-2 w-full py-3 min-h-[46px] bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm shadow-md shadow-emerald-600/20 transition cursor-pointer">
                            + Terapkan Kuota
                        </button>
                    </div>
                </div>

                <div class="text-right pt-3 border-t border-slate-100">
                    <button type="button" wire:click="closeQuotaModal"
                        class="px-5 py-2.5 min-h-[46px] border border-slate-300 text-slate-700 rounded-xl hover:bg-slate-50 text-sm font-semibold transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Import CSV Data RS Modal -->
    @if($showImportModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg overflow-hidden">
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900 text-lg">Import CSV Katalog Barang RS</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Unggah data asli rumah sakit (.csv dengan pemisah koma atau titik koma)</p>
                    </div>
                    <button type="button" wire:click="closeImportModal" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="importCsv" class="p-6 space-y-5">
                    <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-xs text-blue-800 space-y-1.5">
                        <p class="font-bold">Format Kolom CSV:</p>
                        <p class="font-mono text-[11px] bg-white/80 px-2 py-1 rounded border border-blue-100">nama_barang, kategori, satuan, stok, min_stok, no_batch, expired_at, kondisi</p>
                        <p>Barang dengan nama yang sudah ada akan diperbarui stok & detailnya otomatis. Gunakan tombol <strong>Template CSV</strong> untuk contoh siap pakai di Excel.</p>
                    </div>

                    <div>
                        <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Pilih File CSV</label>
                        <input type="file" wire:model="csvFile" accept=".csv,.txt"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <div wire:loading wire:target="csvFile" class="text-xs text-blue-600 mt-1.5 font-semibold">Mengunggah file CSV...</div>
                        @error('csvFile') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                    </div>

                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-amber-200 bg-amber-50/70 cursor-pointer">
                        <input type="checkbox" wire:model="replaceExisting" class="mt-0.5 rounded border-amber-400 text-amber-600 focus:ring-amber-500">
                        <span class="text-xs text-amber-900">
                            <span class="font-bold block">Ganti seluruh data katalog sebelumnya</span>
                            Barang lama yang tidak ada di file CSV ini akan dihapus (jika belum ada transaksi) atau dinonaktifkan otomatis.
                        </span>
                    </label>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" wire:click="closeImportModal"
                            class="px-5 py-2.5 min-h-[46px] border border-slate-300 text-slate-700 rounded-xl hover:bg-slate-50 font-semibold text-sm transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="importCsv,csvFile"
                            class="px-6 py-2.5 min-h-[46px] bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white font-bold rounded-xl shadow-md shadow-blue-600/20 text-sm transition cursor-pointer">
                            Import Data Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Modal Dialog Penyesuaian Fisik (Opname) -->
    @if($showOpnameModal && $selectedItemForOpname)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-lg w-full p-6 sm:p-8 space-y-5 my-6">
                <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-200">
                            Penyesuaian Fisik (Opname)
                        </span>
                        <h3 class="text-lg font-black text-slate-900 mt-2">{{ $selectedItemForOpname->name }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Kategori: {{ $selectedItemForOpname->category->name ?? '-' }} &bull; Satuan: {{ $selectedItemForOpname->unit_of_measure }}</p>
                    </div>
                    <button type="button" wire:click="closeOpnameModal" class="text-slate-400 hover:text-slate-700 text-2xl p-1 rounded-lg cursor-pointer">
                        ✕
                    </button>
                </div>

                <form wire:submit="submitOpname" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block">Stok Sistem Saat Ini</span>
                            <span class="text-2xl font-black text-slate-900 block mt-1">
                                {{ $selectedItemForOpname->stock }} <span class="text-xs font-normal text-slate-500">{{ $selectedItemForOpname->unit_of_measure }}</span>
                            </span>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 block">Stok Fisik Riil Rak *</span>
                            <input type="number" min="0" wire:model.live="physicalStock"
                                class="w-full mt-1 px-3 py-2 text-xl font-black rounded-lg border border-emerald-300 bg-white text-emerald-950 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            @error('physicalStock') <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    @php
                        $calcDiff = ((int) $physicalStock) - $selectedItemForOpname->stock;
                    @endphp
                    <div class="p-3 rounded-xl border flex items-center justify-between {{ $calcDiff === 0 ? 'bg-slate-50 border-slate-200 text-slate-700' : ($calcDiff > 0 ? 'bg-emerald-50 border-emerald-300 text-emerald-800' : 'bg-rose-50 border-rose-300 text-rose-800') }}">
                        <span class="text-xs font-bold uppercase tracking-wider">Hasil Selisih Stok:</span>
                        <span class="text-base font-black">
                            @if($calcDiff > 0)
                                +{{ $calcDiff }} {{ $selectedItemForOpname->unit_of_measure }} (Surplus Fisik)
                            @elseif($calcDiff < 0)
                                {{ $calcDiff }} {{ $selectedItemForOpname->unit_of_measure }} (Defisit / Kurang Fisik)
                            @else
                                0 {{ $selectedItemForOpname->unit_of_measure }} (Cocok / Sesuai)
                            @endif
                        </span>
                    </div>

                    <div>
                        <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                            Kategori Alasan Penyesuaian *
                        </label>
                        <select wire:model="opnameReasonCategory"
                            class="w-full px-4 py-2.5 min-h-[46px] rounded-xl border border-slate-300 text-sm bg-white font-medium focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            <option value="Opname Fisik Rutin Akhir Bulan">Opname Fisik Rutin Akhir Bulan</option>
                            <option value="Barang Rusak / Cacat Kemasan">Barang Rusak / Cacat Kemasan</option>
                            <option value="Barang Pecah / Bocor">Barang Pecah / Bocor</option>
                            <option value="Kedaluwarsa / Expired">Kedaluwarsa / Expired</option>
                            <option value="Selisih Hitung Saat Penerimaan">Selisih Hitung Saat Penerimaan</option>
                            <option value="Penyesuaian Koreksi Sistem">Penyesuaian Koreksi Sistem</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                            Catatan / No. Berita Acara (Opsional)
                        </label>
                        <textarea wire:model="opnameNotes" rows="2" placeholder="Nomor BA Opname atau keterangan tambahan petugas..."
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden"></textarea>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" wire:click="closeOpnameModal"
                            class="py-2.5 px-5 min-h-[46px] rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition text-sm cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="py-2.5 px-6 min-h-[46px] bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md shadow-emerald-600/20 transition flex items-center justify-center gap-2 text-sm cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Simpan Penyesuaian</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>