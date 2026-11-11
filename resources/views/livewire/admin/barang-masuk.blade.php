<div class="space-y-6">
    <!-- Header Section & Action Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Input & Pencatatan Barang Masuk</h1>
            <p class="text-sm text-slate-500 mt-1">
                Pengelolaan dan riwayat penerimaan barang logistik: 
                <strong class="text-slate-800">Barang Habis Pakai (BMHP & ATK)</strong> serta 
                <strong class="text-slate-800">Barang Inventaris (Aset ASPAK)</strong>.
            </p>
        </div>

        <!-- Tombol Tambah Barang Masuk (Memicu Modal Popup) -->
        <div>
            @if($activeTab === 'habis_pakai')
                <button type="button" wire:click="openModal"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 min-h-[46px] rounded-xl text-sm font-bold bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white shadow-md shadow-emerald-600/20 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>+ Catat Barang Masuk</span>
                </button>
            @else
                <button type="button" wire:click="openModal"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 min-h-[46px] rounded-xl text-sm font-bold bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white shadow-md shadow-blue-600/20 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>+ Registrasi Aset ASPAK</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Alert Notifikasi Berhasil -->
    @if(session()->has('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <!-- Dual Tab Selector: Habis Pakai vs Inventaris -->
    <div class="flex items-center gap-2 p-1.5 bg-slate-200/70 rounded-2xl w-full sm:w-fit">
        <button type="button" wire:click="setTab('habis_pakai')"
            class="flex-1 sm:flex-initial flex items-center justify-center gap-2 px-6 py-2.5 min-h-[46px] rounded-xl text-sm font-bold transition {{ $activeTab === 'habis_pakai' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            <span>1. Barang Habis Pakai (BMHP & ATK)</span>
        </button>

        <button type="button" wire:click="setTab('inventaris')"
            class="flex-1 sm:flex-initial flex items-center justify-center gap-2 px-6 py-2.5 min-h-[46px] rounded-xl text-sm font-bold transition {{ $activeTab === 'inventaris' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span>2. Barang Inventaris (Aset Standar ASPAK)</span>
        </button>
    </div>

    @if($activeTab === 'habis_pakai')
        <!-- ═══════════════════════════════════════════════════════════════ -->
        <!-- TAB 1: TABEL PENUH BARANG HABIS PAKAI (BMHP & ATK)              -->
        <!-- ═══════════════════════════════════════════════════════════════ -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 space-y-5">
            <!-- Toolbar Tabel: Judul, Filter Kategori, & Kolom Pencarian -->
            <div class="border-b border-slate-100 pb-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Riwayat Penerimaan Barang Habis Pakai</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Seluruh catatan penerimaan stok masuk BMHP & ATK dari rekanan/supplier</p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <!-- Filter Kategori -->
                    <select wire:model.live="categoryFilter"
                        class="px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-sm bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>

                    <!-- Kolom Pencarian -->
                    <div class="relative w-full sm:w-72">
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama barang / supplier..."
                            class="w-full pl-10 pr-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
            </div>

            <!-- Tabel Riwayat (Lebar Penuh) -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-slate-600 bg-slate-50 border-b border-slate-200 uppercase text-xs font-bold tracking-wider whitespace-nowrap">
                            <th class="py-3.5 px-4">Tgl Terima</th>
                            <th class="py-3.5 px-4">Nama Barang</th>
                            <th class="py-3.5 px-4">Kategori</th>
                            <th class="py-3.5 px-4 text-right">Jumlah Masuk</th>
                            <th class="py-3.5 px-4">No. Surat Jalan</th>
                            <th class="py-3.5 px-4">Supplier / Rekanan</th>
                            <th class="py-3.5 px-4">Petugas Penerima</th>
                            <th class="py-3.5 px-4">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($receipts as $receipt)
                            <tr class="text-slate-700 hover:bg-slate-50/60 transition">
                                <td class="py-4 px-4 whitespace-nowrap text-slate-600 font-mono text-xs">
                                    {{ $receipt->received_date->format('d/m/Y') }}
                                </td>
                                <td class="py-4 px-4 font-bold text-slate-900 whitespace-nowrap text-base">
                                    {{ $receipt->item->name ?? '-' }}
                                    @if($receipt->batch_no || $receipt->expired_at)
                                        <div class="flex items-center gap-2 mt-0.5">
                                            @if($receipt->batch_no)
                                                <span class="text-[11px] font-mono text-slate-500 font-medium">Batch: {{ $receipt->batch_no }}</span>
                                            @endif
                                            @if($receipt->expired_at)
                                                <span class="text-[11px] font-semibold {{ $receipt->expired_at->isPast() ? 'text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded' : ($receipt->expired_at->diffInDays(now()) <= 90 ? 'text-amber-700 bg-amber-50 px-1.5 py-0.5 rounded' : 'text-slate-500') }}">
                                                    Exp: {{ $receipt->expired_at->format('d/m/Y') }}
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">
                                        {{ $receipt->item->category->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-right font-black text-emerald-600 whitespace-nowrap text-base">
                                    +{{ number_format($receipt->qty) }} {{ $receipt->item->unit_of_measure ?? 'pcs' }}
                                </td>
                                <td class="py-4 px-4 font-mono text-xs text-slate-600 whitespace-nowrap">
                                    @php
                                        // Cari no dokumen dari stock movement terkait jika ada
                                        preg_match('/No\. Dok:\s*([^\s\(\)]+)/i', $receipt->item->stockMovements()->where('created_at', '>=', $receipt->created_at->subSeconds(5))->first()?->reference ?? '', $matches);
                                        $docNo = $matches[1] ?? '-';
                                    @endphp
                                    {{ $docNo !== '-' ? $docNo : '-' }}
                                </td>
                                <td class="py-4 px-4 text-slate-800 font-medium whitespace-nowrap">
                                    {{ $receipt->supplier ?: '-' }}
                                </td>
                                <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                                    {{ $receipt->createdBy->name ?? '-' }}
                                </td>
                                <td class="py-4 px-4 text-slate-500 text-xs max-w-xs truncate">
                                    {{ $receipt->notes ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-16 text-center text-sm text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                        <span>Belum ada catatan penerimaan barang habis pakai yang cocok.</span>
                                        <button type="button" wire:click="openModal" class="mt-1 text-emerald-600 font-bold hover:underline cursor-pointer">
                                            + Catat Barang Masuk Sekarang
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-4 border-t border-slate-100">
                {{ $receipts->links() }}
            </div>
        </div>
    @else
        <!-- ═══════════════════════════════════════════════════════════════ -->
        <!-- TAB 2: TABEL PENUH BARANG INVENTARIS (ASPAK 9 PARAMETER)       -->
        <!-- ═══════════════════════════════════════════════════════════════ -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 space-y-5">
            <!-- Toolbar Tabel Inventaris -->
            <div class="border-b border-slate-100 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="w-3 h-3 rounded-full bg-blue-500"></span>
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Daftar Barang Inventaris Tercatat (Standar ASPAK)</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Aset alat medis dan sarana prasarana yang teregistrasi sesuai 9 parameter Kemenkes</p>
                    </div>
                </div>

                <div class="relative w-full sm:w-72">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama alat, no inv, SN, merk..."
                        class="w-full pl-10 pr-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-hidden">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            <!-- Tabel Aset Inventaris (Lebar Penuh) -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-slate-600 bg-slate-50 border-b border-slate-200 uppercase text-xs font-bold tracking-wider whitespace-nowrap">
                            <th class="py-3.5 px-4 text-center w-14">No Urut</th>
                            <th class="py-3.5 px-4">Nama Alat / Aset</th>
                            <th class="py-3.5 px-4">No. Inventaris RS</th>
                            <th class="py-3.5 px-4">No. Seri (SN)</th>
                            <th class="py-3.5 px-4">Merk / Model</th>
                            <th class="py-3.5 px-4 text-center">Tahun</th>
                            <th class="py-3.5 px-4">Distributor Rekanan</th>
                            <th class="py-3.5 px-4">Izin Edar Kemenkes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($assets as $asset)
                            <tr class="text-slate-700 hover:bg-slate-50/60 transition">
                                <td class="py-4 px-4 text-center font-bold text-slate-400">{{ $asset->seq_no }}</td>
                                <td class="py-4 px-4 font-bold text-slate-900 whitespace-nowrap text-base">{{ $asset->name }}</td>
                                <td class="py-4 px-4 font-mono text-slate-700 whitespace-nowrap text-xs font-semibold">{{ $asset->inventory_no }}</td>
                                <td class="py-4 px-4 font-mono text-xs text-slate-500 whitespace-nowrap">{{ $asset->serial_no ?: '-' }}</td>
                                <td class="py-4 px-4 text-slate-800 whitespace-nowrap font-medium">
                                    {{ $asset->brand ?: '-' }}
                                    @if($asset->model)
                                        <span class="text-slate-400 text-xs block font-normal">{{ $asset->model }}</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-center text-slate-700 whitespace-nowrap font-semibold">{{ $asset->procurement_year ?: '-' }}</td>
                                <td class="py-4 px-4 text-slate-800 whitespace-nowrap">{{ $asset->vendor ?: '-' }}</td>
                                <td class="py-4 px-4 font-mono text-xs text-emerald-700 font-bold whitespace-nowrap">{{ $asset->kemenkes_permit_no ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-16 text-center text-sm text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>Belum ada aset inventaris ASPAK yang tersimpan.</span>
                                        <button type="button" wire:click="openModal" class="mt-1 text-blue-600 font-bold hover:underline cursor-pointer">
                                            + Registrasi Aset Inventaris Sekarang
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-4 border-t border-slate-100">
                {{ $assets->links() }}
            </div>
        </div>
    @endif

    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- MODAL POPUP: FORM INPUT BARANG HABIS PAKAI (BMHP & ATK)          -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    @if($showModal && $activeTab === 'habis_pakai')
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-3xl w-full p-6 sm:p-8 space-y-6 my-8">
                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 shrink-0 shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-base sm:text-lg font-bold text-slate-900">Form Penerimaan Barang Habis Pakai</h3>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">BMHP & ATK</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">Pilih dari katalog yang ada atau langsung daftarkan barang baru</p>
                        </div>
                    </div>
                    <button type="button" wire:click="closeModal" class="p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Mode Switcher: Barang Sudah Ada vs Barang Baru -->
                <div class="p-1.5 bg-slate-100 rounded-xl flex items-center gap-1.5 text-sm">
                    <button type="button" wire:click="toggleItemMode(false)"
                        class="flex-1 py-2.5 px-4 rounded-lg font-bold text-center transition cursor-pointer min-h-[42px] {{ !$is_new_item ? 'bg-white text-emerald-800 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        📦 Pilih dari Katalog
                    </button>
                    <button type="button" wire:click="toggleItemMode(true)"
                        class="flex-1 py-2.5 px-4 rounded-lg font-bold text-center transition cursor-pointer min-h-[42px] {{ $is_new_item ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        ✨ + Barang Baru (Belum Terdaftar)
                    </button>
                </div>

                <!-- Form Content -->
                <form wire:submit="submitHabisPakai" class="space-y-5 text-sm">
                    @if(!$is_new_item)
                        <!-- MODE A: PILIH DARI KATALOG YANG SUDAH ADA (SEARCHABLE DROPDOWN) -->
                        <div class="relative" 
                            x-data="{
                                open: false,
                                search: '',
                                items: {{ Js::from($items->map(fn($it) => [
                                    'id' => $it->id,
                                    'name' => $it->name,
                                    'category' => $it->category->name ?? 'Logistik',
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
                                    return this.items.filter(i => 
                                        i.name.toLowerCase().includes(q) || 
                                        i.category.toLowerCase().includes(q)
                                    );
                                },
                                selectItem(id) {
                                    $wire.set('item_id', id);
                                    this.open = false;
                                    this.search = '';
                                }
                            }" 
                            @click.outside="open = false"
                            @keydown.escape.window="open = false">
                            
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider">
                                    Pilih Barang di Katalog <span class="text-rose-500">*</span>
                                </label>
                                <button type="button" wire:click="toggleItemMode(true)" class="text-xs text-emerald-700 font-bold hover:underline cursor-pointer">
                                    + Barang belum terdaftar?
                                </button>
                            </div>

                            <!-- Dropdown Trigger Button -->
                            <button type="button" 
                                @click="open = !open; if(open) { $nextTick(() => $refs.itemSearchInput.focus()); }"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 bg-white text-left text-sm font-medium flex items-center justify-between focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition shadow-xs hover:border-slate-400 cursor-pointer">
                                <span class="truncate" :class="selectedItem ? 'text-slate-900 font-bold' : 'text-slate-400'"
                                      x-text="selectedItem ? `${selectedItem.name} (${selectedItem.category}) - Sisa: ${selectedItem.stock} ${selectedItem.unit}` : '-- Pilih Barang Habis Pakai (Ketik untuk Cari) --'">
                                </span>
                                <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 shrink-0 ml-2" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            @error('item_id') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror

                            <!-- Dropdown Menu with Search Field (Strictly Forced Downward) -->
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 translate-y-1"
                                 style="display: none;"
                                 class="absolute top-full left-0 right-0 mt-1.5 z-50 bg-white rounded-xl border border-slate-200 shadow-2xl overflow-hidden">
                                
                                <!-- Search Input Inside Dropdown -->
                                <div class="p-2.5 border-b border-slate-100 bg-slate-50 sticky top-0 z-10">
                                    <div class="relative">
                                        <input type="text" 
                                            x-ref="itemSearchInput"
                                            x-model="search" 
                                            placeholder="Ketik nama atau kategori barang..." 
                                            @click.stop
                                            class="w-full pl-9 pr-4 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-hidden font-medium">
                                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                        </svg>
                                    </div>
                                    <div class="flex items-center justify-between text-[11px] text-slate-400 mt-1 px-1">
                                        <span>Menampilkan <strong class="text-slate-700" x-text="filteredItems.length"></strong> dari <span x-text="items.length"></span> barang</span>
                                        <span x-show="search" @click="search = ''" class="text-emerald-600 font-semibold cursor-pointer hover:underline">Reset cari</span>
                                    </div>
                                </div>

                                <!-- Scrollable List of Items -->
                                <div class="max-h-60 overflow-y-auto divide-y divide-slate-100 text-sm">
                                    <template x-for="item in filteredItems" :key="item.id">
                                        <button type="button" 
                                            @click="selectItem(item.id)"
                                            class="w-full px-4 py-3 text-left flex items-center justify-between hover:bg-emerald-50/80 transition-colors cursor-pointer group"
                                            :class="{'font-bold bg-emerald-50/90 text-emerald-900': $wire.item_id == item.id, 'text-slate-800': $wire.item_id != item.id}">
                                            <div class="min-w-0 pr-3">
                                                <p class="font-bold text-sm truncate" x-text="item.name"></p>
                                                <p class="text-xs text-slate-500 flex items-center gap-2 mt-0.5">
                                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-semibold border border-slate-200" x-text="item.category"></span>
                                                    <span>Sisa: <strong class="text-slate-700" x-text="`${item.stock} ${item.unit}`"></strong></span>
                                                </p>
                                            </div>
                                            <span x-show="$wire.item_id == item.id" class="text-emerald-600 font-bold shrink-0 text-base">✓</span>
                                        </button>
                                    </template>
                                    
                                    <!-- Empty State if no search match -->
                                    <div x-show="filteredItems.length === 0" class="p-5 text-center space-y-2">
                                        <p class="text-xs text-slate-500">Barang "<span class="font-bold text-slate-800" x-text="search"></span>" tidak ditemukan di katalog.</p>
                                        <button type="button" wire:click="toggleItemMode(true)"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-800 hover:bg-emerald-100 border border-emerald-300 text-xs font-bold transition cursor-pointer">
                                            <span>+ Daftarkan Sebagai Barang Baru</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            @if($selectedItem)
                                <div class="mt-3 p-3.5 rounded-xl bg-emerald-50/80 border border-emerald-200 flex items-center justify-between text-sm">
                                    <span class="text-slate-700">Stok Saat Ini: <strong>{{ $selectedItem->stock }} {{ $selectedItem->unit_of_measure }}</strong></span>
                                    <span class="text-emerald-800 font-black">Setelah Masuk: {{ $selectedItem->stock + (int) $qty }} {{ $selectedItem->unit_of_measure }}</span>
                                </div>
                            @endif
                        </div>
                    @else
                        <!-- MODE B: INPUT BARANG BARU (BELUM ADA DI DATA) -->
                        <div class="p-4 rounded-xl bg-emerald-50/50 border border-emerald-200/90 space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">Pendaftaran Data Barang Baru</span>
                                <span class="text-xs bg-emerald-100 text-emerald-800 px-2.5 py-0.5 rounded-md font-semibold">Otomatis masuk katalog</span>
                            </div>

                            <div>
                                <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                                    Nama Barang Baru <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" wire:model="new_name" placeholder="Contoh: Alkohol 70% 1 Liter / Masker KN95"
                                    class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                                @error('new_name') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                                        Kategori Barang <span class="text-rose-500">*</span>
                                    </label>
                                    <select wire:model="new_category_id"
                                        class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('new_category_id') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                                        Satuan <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" wire:model="new_unit_of_measure" placeholder="Pcs, Box, Botol, Rim"
                                        class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                                    @error('new_unit_of_measure') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div>
                                <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                                    Batas Minimum Stok Peringatan <span class="text-rose-500">*</span>
                                </label>
                                <input type="number" min="0" wire:model="new_min_stock"
                                    class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                                <p class="text-xs text-slate-500 mt-1">Sistem akan memberi alert saat stok &le; angka ini</p>
                                @error('new_min_stock') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    @endif

                    <!-- RINCIAN PENERIMAAN / SURAT JALAN -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                                Jumlah Masuk <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" min="1" wire:model.live="qty"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            @error('qty') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                                Tanggal Penerimaan <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" wire:model="received_date"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            @error('received_date') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                                Supplier / Rekanan
                            </label>
                            <input type="text" wire:model="supplier" placeholder="Contoh: PT. Medika Sejahtera"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            @error('supplier') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                                No. Surat Jalan / Faktur
                            </label>
                            <input type="text" wire:model="document_no" placeholder="Contoh: SJ-2026-0045"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            @error('document_no') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Parameter Khusus BMHP / Medis (Batch & Expired Date) -->
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Parameter BMHP / Farmasi (Opsional)</span>
                            <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">Standar Medis</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-medium text-xs text-slate-600 mb-1">Nomor Batch (Lot)</label>
                                <input type="text" wire:model="batch_no" placeholder="Contoh: BTC-2026-X1"
                                    class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-sm bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                                @error('batch_no') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block font-medium text-xs text-slate-600 mb-1">Tanggal Kedaluwarsa (Exp)</label>
                                <input type="date" wire:model="expired_at"
                                    class="w-full px-3.5 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-sm bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                                @error('expired_at') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                            Catatan Penerimaan
                        </label>
                        <textarea wire:model="notes" rows="2" placeholder="Catatan tambahan kondisi kemasan, nomor surat jalan lain..."
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden"></textarea>
                        @error('notes') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Modal Actions -->
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" wire:click="closeModal"
                            class="py-2.5 px-6 min-h-[46px] rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition cursor-pointer text-sm">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled"
                            class="py-2.5 px-7 min-h-[46px] bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-bold rounded-xl shadow-md shadow-emerald-600/20 transition flex items-center justify-center gap-2 cursor-pointer text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>{{ $is_new_item ? 'Daftarkan & Simpan Stok' : 'Simpan & Tambah Stok' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- MODAL POPUP: FORM INPUT ASET INVENTARIS (ASPAK 9 PARAMETER)     -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    @if($showModal && $activeTab === 'inventaris')
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-3xl w-full p-6 sm:p-8 space-y-6 my-8">
                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 shrink-0 shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-base sm:text-lg font-bold text-slate-900">Form Masuk Aset Inventaris</h3>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">9 Parameter ASPAK</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">Pencatatan aset medis & sarana prasarana sesuai standar ASPAK Kemenkes RI</p>
                        </div>
                    </div>
                    <button type="button" wire:click="closeModal" class="p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Form Content ASPAK -->
                <form wire:submit="submitInventaris" class="space-y-5 text-sm">
                    <!-- Section 1: Identitas & Kode Aset -->
                    <div class="p-4 rounded-xl bg-slate-50/70 border border-slate-200/80 space-y-4">
                        <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                            <span>Identitas Utama & Kode Registrasi Alat</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3.5">
                            <!-- 1. No Urut -->
                            <div class="sm:col-span-3">
                                <label class="block font-bold text-xs text-slate-700 mb-1.5 flex items-center">
                                    <span class="w-5 h-5 rounded-md bg-blue-100 text-blue-700 text-xs font-bold inline-flex items-center justify-center mr-1.5 shrink-0">1</span>
                                    <span>No. Urut <span class="text-rose-500">*</span></span>
                                </label>
                                <input type="number" min="1" wire:model="seq_no"
                                    class="w-full px-3.5 py-2.5 min-h-[46px] rounded-xl border border-slate-300 bg-white text-sm font-semibold focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-hidden transition shadow-2xs">
                                @error('seq_no') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                            </div>

                            <!-- 2. Nama Alat / Aset -->
                            <div class="sm:col-span-9">
                                <label class="block font-bold text-xs text-slate-700 mb-1.5 flex items-center">
                                    <span class="w-5 h-5 rounded-md bg-blue-100 text-blue-700 text-xs font-bold inline-flex items-center justify-center mr-1.5 shrink-0">2</span>
                                    <span>Nama Alat / Aset Medis <span class="text-rose-500">*</span></span>
                                </label>
                                <input type="text" wire:model="asset_name" placeholder="Contoh: USG Mindray DC-30 / Defibrillator"
                                    class="w-full px-3.5 py-2.5 min-h-[46px] rounded-xl border border-slate-300 bg-white text-sm font-medium focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-hidden transition shadow-2xs">
                                @error('asset_name') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <!-- 3. No. Inventaris RS -->
                            <div>
                                <label class="block font-bold text-xs text-slate-700 mb-1.5 flex items-center">
                                    <span class="w-5 h-5 rounded-md bg-blue-100 text-blue-700 text-xs font-bold inline-flex items-center justify-center mr-1.5 shrink-0">3</span>
                                    <span>No. Inventaris RS <span class="text-rose-500">*</span></span>
                                </label>
                                <input type="text" wire:model="inventory_no" placeholder="INV-ASPAK-2026-..."
                                    class="w-full px-3.5 py-2.5 min-h-[46px] rounded-xl border border-slate-300 bg-white text-sm font-mono focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-hidden transition shadow-2xs">
                                @error('inventory_no') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                            </div>

                            <!-- 4. No. Seri (SN Pabrik) -->
                            <div>
                                <label class="block font-bold text-xs text-slate-700 mb-1.5 flex items-center">
                                    <span class="w-5 h-5 rounded-md bg-blue-100 text-blue-700 text-xs font-bold inline-flex items-center justify-center mr-1.5 shrink-0">4</span>
                                    <span>No. Seri (SN Pabrik)</span>
                                </label>
                                <input type="text" wire:model="serial_no" placeholder="Contoh: SN-MD-883921"
                                    class="w-full px-3.5 py-2.5 min-h-[46px] rounded-xl border border-slate-300 bg-white text-sm font-mono focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-hidden transition shadow-2xs">
                                @error('serial_no') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Spesifikasi & Tahun Pengadaan -->
                    <div class="p-4 rounded-xl bg-slate-50/70 border border-slate-200/80 space-y-4">
                        <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                            <span>Spesifikasi Alat & Tahun Perolehan</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                            <!-- 5. Merk -->
                            <div>
                                <label class="block font-bold text-xs text-slate-700 mb-1.5 flex items-center">
                                    <span class="w-5 h-5 rounded-md bg-blue-100 text-blue-700 text-xs font-bold inline-flex items-center justify-center mr-1.5 shrink-0">5</span>
                                    <span>Merk Pabrikan</span>
                                </label>
                                <input type="text" wire:model="brand" placeholder="Contoh: Mindray / GE"
                                    class="w-full px-3.5 py-2.5 min-h-[46px] rounded-xl border border-slate-300 bg-white text-sm font-medium focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-hidden transition shadow-2xs">
                            </div>

                            <!-- 6. Tipe / Model -->
                            <div>
                                <label class="block font-bold text-xs text-slate-700 mb-1.5 flex items-center">
                                    <span class="w-5 h-5 rounded-md bg-blue-100 text-blue-700 text-xs font-bold inline-flex items-center justify-center mr-1.5 shrink-0">6</span>
                                    <span>Tipe / Model</span>
                                </label>
                                <input type="text" wire:model="model" placeholder="Contoh: DC-30 Pro"
                                    class="w-full px-3.5 py-2.5 min-h-[46px] rounded-xl border border-slate-300 bg-white text-sm font-medium focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-hidden transition shadow-2xs">
                            </div>

                            <!-- 7. Tahun Pengadaan -->
                            <div>
                                <label class="block font-bold text-xs text-slate-700 mb-1.5 flex items-center">
                                    <span class="w-5 h-5 rounded-md bg-blue-100 text-blue-700 text-xs font-bold inline-flex items-center justify-center mr-1.5 shrink-0">7</span>
                                    <span>Tahun Pengadaan</span>
                                </label>
                                <input type="number" min="1990" max="2099" wire:model="procurement_year"
                                    class="w-full px-3.5 py-2.5 min-h-[46px] rounded-xl border border-slate-300 bg-white text-sm font-medium focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-hidden transition shadow-2xs">
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Legalitas & Distributor Rekanan -->
                    <div class="p-4 rounded-xl bg-slate-50/70 border border-slate-200/80 space-y-4">
                        <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                            <span>Legalitas Kemenkes & Rekanan Pengadaan</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <!-- 8. Rekanan Distributor -->
                            <div>
                                <label class="block font-bold text-xs text-slate-700 mb-1.5 flex items-center">
                                    <span class="w-5 h-5 rounded-md bg-blue-100 text-blue-700 text-xs font-bold inline-flex items-center justify-center mr-1.5 shrink-0">8</span>
                                    <span>Rekanan Distributor</span>
                                </label>
                                <input type="text" wire:model="vendor" placeholder="Contoh: PT. Medika Rekanan Utama"
                                    class="w-full px-3.5 py-2.5 min-h-[46px] rounded-xl border border-slate-300 bg-white text-sm font-medium focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-hidden transition shadow-2xs">
                            </div>

                            <!-- 9. Izin Edar Kemenkes -->
                            <div>
                                <label class="block font-bold text-xs text-slate-700 mb-1.5 flex items-center">
                                    <span class="w-5 h-5 rounded-md bg-blue-100 text-blue-700 text-xs font-bold inline-flex items-center justify-center mr-1.5 shrink-0">9</span>
                                    <span>Izin Edar Kemenkes (AKL/AKD)</span>
                                </label>
                                <input type="text" wire:model="kemenkes_permit_no" placeholder="Contoh: KEMENKES RI AKL 2110291..."
                                    class="w-full px-3.5 py-2.5 min-h-[46px] rounded-xl border border-slate-300 bg-white text-sm font-mono focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-hidden transition shadow-2xs">
                            </div>
                        </div>
                    </div>

                    <!-- Modal Actions -->
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" wire:click="closeModal"
                            class="py-2.5 px-6 min-h-[46px] rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-100 transition cursor-pointer text-sm">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled"
                            class="py-2.5 px-7 min-h-[46px] bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold rounded-xl shadow-md shadow-blue-600/25 transition flex items-center justify-center gap-2 cursor-pointer text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Simpan Aset Inventaris (ASPAK)</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
