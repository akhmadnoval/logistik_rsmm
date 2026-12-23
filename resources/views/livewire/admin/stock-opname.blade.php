<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200/70">
        <div>
            <div class="flex items-center gap-3">
                <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-blue-100 text-blue-800 border border-blue-300 uppercase tracking-wide">
                    AUDIT FISIK & INVENTARIS
                </span>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">Stock Opname & Penyesuaian Fisik</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Sinkronisasi stok fisik rak gudang dengan sistem komputer untuk berita acara selisih stok.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.laporan') }}" 
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-sm font-bold shadow-sm transition min-h-[46px] cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Lihat Laporan Mutasi</span>
            </a>
        </div>
    </div>

    <!-- Flash Notifications -->
    @if(session()->has('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-sm font-semibold flex items-center gap-2">
            <span>✓</span> {{ session('success') }}
        </div>
    @endif
    @if(session()->has('info'))
        <div class="p-4 rounded-xl bg-blue-50 border border-blue-300 text-blue-800 text-sm font-semibold flex items-center gap-2">
            <span>ℹ️</span> {{ session('info') }}
        </div>
    @endif

    <!-- Main Card: Daftar Barang Siap Diopname -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md p-6 lg:p-7 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">Katalog Barang Logistik</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pilih barang untuk mencatat hasil perhitungan fisik rak gudang</p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <select wire:model.live="categoryFilter"
                    class="px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-sm bg-white font-medium focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>

                <div class="relative w-full sm:w-72">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama barang..."
                        class="w-full pl-10 pr-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 uppercase text-xs font-bold tracking-wider whitespace-nowrap">
                    <tr>
                        <th class="py-3.5 px-4 font-bold">Nama Barang</th>
                        <th class="py-3.5 px-4 font-bold">Kategori</th>
                        <th class="py-3.5 px-4 font-bold text-right">Stok Sistem</th>
                        <th class="py-3.5 px-4 font-bold">Batch & Expired</th>
                        <th class="py-3.5 px-4 font-bold text-right">Aksi Opname</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $item)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-4 px-4 font-bold text-slate-900 text-base">
                                {{ $item->name }}
                            </td>
                            <td class="py-4 px-4 text-slate-600 font-medium">
                                <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-xs font-semibold">
                                    {{ $item->category->name ?? '-' }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-right">
                                <span class="inline-flex px-3 py-1 rounded-lg text-sm font-black {{ $item->stock <= 0 ? 'bg-rose-100 text-rose-700' : ($item->stock <= $item->min_stock ? 'bg-amber-100 text-amber-800' : 'bg-emerald-50 text-emerald-800 border border-emerald-200') }}">
                                    {{ $item->stock }} {{ $item->unit_of_measure }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-xs">
                                @if($item->batch_no || $item->expired_at)
                                    <div class="space-y-0.5">
                                        @if($item->batch_no)
                                            <span class="block font-mono text-slate-600">Lot: {{ $item->batch_no }}</span>
                                        @endif
                                        @if($item->expired_at)
                                            <span class="font-semibold {{ $item->isExpired() ? 'text-rose-600' : ($item->isNearExpiry() ? 'text-amber-700' : 'text-slate-500') }}">
                                                Exp: {{ $item->expired_at->format('d/m/Y') }}
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right">
                                <button type="button" wire:click="selectItem({{ $item->id }})"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 min-h-[40px] bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-xs transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    <span>Sesuaikan Fisik</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-sm text-slate-400">
                                Tidak ada data barang yang cocok dengan filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $items->links() }}
        </div>
    </div>

    <!-- Riwayat Stock Opname Terkini -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md p-6 lg:p-7 space-y-4">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-bold text-slate-900">Riwayat Penyesuaian Opname Terkini</h2>
                <p class="text-xs text-slate-500 mt-0.5">Log audit selisih stok fisik yang telah dicatat ke mutasi</p>
            </div>
            <span class="px-2.5 py-1 text-xs font-bold rounded-lg bg-slate-100 text-slate-600">
                15 Transaksi Terakhir
            </span>
        </div>

        <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 text-xs uppercase font-bold tracking-wider whitespace-nowrap">
                    <tr>
                        <th class="py-3 px-4 font-bold">Waktu</th>
                        <th class="py-3 px-4 font-bold">Nama Barang</th>
                        <th class="py-3 px-4 font-bold">Tipe Audit</th>
                        <th class="py-3 px-4 font-bold text-right">Selisih Fisik</th>
                        <th class="py-3 px-4 font-bold">Keterangan / Berita Acara</th>
                        <th class="py-3 px-4 font-bold">Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($opnameHistories as $hist)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-3.5 px-4 font-mono text-xs text-slate-500 whitespace-nowrap">{{ $hist->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">{{ $hist->item->name ?? '-' }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-md bg-slate-100 text-slate-700 border border-slate-200">
                                    Opname
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right font-black text-slate-900 whitespace-nowrap">
                                {{ $hist->qty }} {{ $hist->item->unit_of_measure ?? 'pcs' }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-600 max-w-md truncate" title="{{ $hist->reference }}">
                                {{ $hist->reference }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-500 whitespace-nowrap">{{ $hist->createdBy->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-slate-400">
                                Belum ada riwayat penyesuaian stock opname.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Dialog Penyesuaian Fisik -->
    @if($showModal && $selectedItem)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-lg w-full p-6 sm:p-8 space-y-5 my-6">
                <!-- Modal Header -->
                <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-blue-700 bg-blue-50 px-2.5 py-1 rounded-md border border-blue-200">
                            Penyesuaian Fisik (Opname)
                        </span>
                        <h3 class="text-lg font-black text-slate-900 mt-2">{{ $selectedItem->name }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Kategori: {{ $selectedItem->category->name ?? '-' }} &bull; Satuan: {{ $selectedItem->unit_of_measure }}</p>
                    </div>
                    <button type="button" wire:click="closeModal" class="text-slate-400 hover:text-slate-700 text-2xl p-1 rounded-lg">
                        ✕
                    </button>
                </div>

                <form wire:submit="submitOpname" class="space-y-4">
                    <!-- Stock Comparison Grid -->
                    <div class="grid grid-cols-2 gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block">Stok Sistem Saat Ini</span>
                            <span class="text-2xl font-black text-slate-900 block mt-1">
                                {{ $selectedItem->stock }} <span class="text-xs font-normal text-slate-500">{{ $selectedItem->unit_of_measure }}</span>
                            </span>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-blue-700 block">Stok Fisik Riil Rak *</span>
                            <input type="number" min="0" wire:model.live="physicalStock"
                                class="w-full mt-1 px-3 py-2 text-xl font-black rounded-lg border border-blue-300 bg-white text-blue-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20 outline-hidden">
                            @error('physicalStock') <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Live Difference Indicator -->
                    @php
                        $calcDiff = ((int) $physicalStock) - $selectedItem->stock;
                    @endphp
                    <div class="p-3 rounded-xl border flex items-center justify-between {{ $calcDiff === 0 ? 'bg-slate-50 border-slate-200 text-slate-700' : ($calcDiff > 0 ? 'bg-emerald-50 border-emerald-300 text-emerald-800' : 'bg-rose-50 border-rose-300 text-rose-800') }}">
                        <span class="text-xs font-bold uppercase tracking-wider">Hasil Selisih Stok:</span>
                        <span class="text-base font-black">
                            @if($calcDiff > 0)
                                +{{ $calcDiff }} {{ $selectedItem->unit_of_measure }} (Surplus Fisik)
                            @elseif($calcDiff < 0)
                                {{ $calcDiff }} {{ $selectedItem->unit_of_measure }} (Defisit / Kurang Fisik)
                            @else
                                0 {{ $selectedItem->unit_of_measure }} (Cocok / Sesuai)
                            @endif
                        </span>
                    </div>

                    <!-- Reason Category Selection -->
                    <div>
                        <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                            Kategori Alasan Penyesuaian *
                        </label>
                        <select wire:model="reasonCategory"
                            class="w-full px-4 py-2.5 min-h-[46px] rounded-xl border border-slate-300 text-sm bg-white font-medium focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            <option value="Opname Fisik Rutin Akhir Bulan">Opname Fisik Rutin Akhir Bulan</option>
                            <option value="Barang Rusak / Cacat Kemasan">Barang Rusak / Cacat Kemasan</option>
                            <option value="Barang Pecah / Bocor">Barang Pecah / Bocor</option>
                            <option value="Kedaluwarsa / Expired">Kedaluwarsa / Expired</option>
                            <option value="Selisih Hitung Saat Penerimaan">Selisih Hitung Saat Penerimaan</option>
                            <option value="Penyesuaian Koreksi Sistem">Penyesuaian Koreksi Sistem</option>
                        </select>
                    </div>

                    <!-- Notes / Reference -->
                    <div>
                        <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                            Catatan / No. Berita Acara (Opsional)
                        </label>
                        <textarea wire:model="notes" rows="2" placeholder="Nomor BA Opname atau keterangan tambahan petugas..."
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden"></textarea>
                    </div>

                    <!-- Modal Actions -->
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" wire:click="closeModal"
                            class="py-2.5 px-5 min-h-[46px] rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition text-sm">
                            Batal
                        </button>
                        <button type="submit"
                            class="py-2.5 px-6 min-h-[46px] bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-600/20 transition flex items-center justify-center gap-2 text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Simpan Penyesuaian</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

