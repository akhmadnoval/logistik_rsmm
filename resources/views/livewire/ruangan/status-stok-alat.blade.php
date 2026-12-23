<div class="space-y-6">
    <!-- Header Card -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-slate-900 tracking-tight">Tracking Status Stok, Peminjaman &amp; Kondisi</h2>
                <p class="text-sm text-slate-500 mt-0.5">Pantau ketersediaan barang habis pakai, status pinjam alat medis, serta kondisi layak/rusak secara real-time.</p>
            </div>
            <a href="{{ route('ruangan.form', ['token' => $token]) }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 min-h-[44px] bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-xs transition shrink-0">
                <span>+ Buat Permintaan Barang</span>
            </a>
        </div>

        <!-- Tabs -->
        <div class="grid grid-cols-3 gap-2 p-1.5 rounded-xl bg-slate-100 border border-slate-200/80">
            <button type="button" wire:click="setTab('habis_pakai')"
                class="py-2.5 px-3 min-h-[44px] rounded-lg text-xs sm:text-sm font-bold transition cursor-pointer {{ $activeTab === 'habis_pakai' ? 'bg-white text-emerald-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                Stok Barang Habis Pakai
            </button>
            <button type="button" wire:click="setTab('alat')"
                class="py-2.5 px-3 min-h-[44px] rounded-lg text-xs sm:text-sm font-bold transition cursor-pointer {{ $activeTab === 'alat' ? 'bg-white text-emerald-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                Alat &amp; Inventaris
            </button>
            <button type="button" wire:click="setTab('pinjaman_saya')"
                class="py-2.5 px-3 min-h-[44px] rounded-lg text-xs sm:text-sm font-bold transition cursor-pointer {{ $activeTab === 'pinjaman_saya' ? 'bg-white text-emerald-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                Pinjaman Alat Saya
            </button>
        </div>

        <!-- Search & Filter Bar (for items & assets) -->
        @if($activeTab !== 'pinjaman_saya')
            <div class="flex flex-col sm:flex-row gap-3 pt-1">
                <div class="relative flex-1">
                    <input type="text" wire:model.live.debounce.300ms="search"
                        placeholder="{{ $activeTab === 'habis_pakai' ? 'Cari nama barang habis pakai...' : 'Cari nama alat, no. inventaris, merk...' }}"
                        class="w-full pl-10 pr-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-base focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-hidden">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                @if($activeTab === 'habis_pakai')
                    <select wire:model.live="categoryFilter"
                        class="px-3.5 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm bg-white font-semibold focus:border-emerald-600 outline-hidden">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                @endif

                <select wire:model.live="statusFilter"
                    class="px-3.5 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm bg-white font-semibold focus:border-emerald-600 outline-hidden">
                    <option value="semua">Semua Status</option>
                    <option value="tersedia">Tersedia &amp; Baik</option>
                    @if($activeTab === 'habis_pakai')
                        <option value="habis">Stok Habis (0)</option>
                    @else
                        <option value="dipinjam">Sedang Dipinjam</option>
                    @endif
                    <option value="rusak">Rusak / Perbaikan</option>
                </select>
            </div>
        @endif
    </div>

    <!-- Flash Alerts -->
    @if(session()->has('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-sm font-semibold">
            ✓ {{ session('success') }}
        </div>
    @endif
    @if(session()->has('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-300 text-rose-800 text-sm font-semibold">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    <!-- TAB 1: BARANG HABIS PAKAI -->
    @if($activeTab === 'habis_pakai')
        <div class="space-y-3">
            @forelse($items as $item)
                @php
                    $cond = $item->condition ?? 'baik';
                    $isLow = $item->stock > 0 && $item->stock <= $item->min_stock;
                @endphp
                <div class="bg-white rounded-2xl border {{ $item->isDamaged() ? 'border-rose-300 bg-rose-50/20' : 'border-slate-200/90' }} p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-base font-bold text-slate-900">{{ $item->name }}</h3>
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-600">
                                {{ $item->category->name ?? 'Umum' }}
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            @if($cond === 'baik')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold">
                                    ✓ Kondisi: Baik
                                </span>
                            @elseif($cond === 'perbaikan')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-800 border border-amber-300 font-bold">
                                    🛠️ Dalam Perbaikan
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-100 text-rose-800 border border-rose-300 font-bold">
                                    ✕ Kondisi: Rusak (Tidak Layak Pakai)
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center justify-between sm:justify-end gap-3 shrink-0 border-t sm:border-t-0 pt-3 sm:pt-0 border-slate-100">
                        <div class="text-left sm:text-right">
                            <span class="block text-[11px] uppercase font-bold text-slate-400">Sisa Stok Gudang</span>
                            <span class="text-lg font-black {{ $item->stock <= 0 ? 'text-rose-600' : ($isLow ? 'text-amber-600' : 'text-emerald-700') }}">
                                {{ $item->stock }} {{ $item->unit_of_measure }}
                            </span>
                        </div>
                        @if($item->stock <= 0)
                            <span class="px-3 py-1.5 rounded-xl text-xs font-black bg-rose-100 text-rose-700 border border-rose-200">
                                HABIS
                            </span>
                        @elseif($isLow)
                            <span class="px-3 py-1.5 rounded-xl text-xs font-black bg-amber-100 text-amber-800 border border-amber-200">
                                MENIPIS
                            </span>
                        @else
                            <span class="px-3 py-1.5 rounded-xl text-xs font-black bg-emerald-100 text-emerald-800 border border-emerald-200">
                                TERSEDIA
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-400">
                    Tidak ada barang yang cocok dengan filter pencarian.
                </div>
            @endforelse

            <div class="pt-2">
                {{ $items->links() }}
            </div>
        </div>

    <!-- TAB 2: ALAT & INVENTARIS -->
    @elseif($activeTab === 'alat')
        <div class="space-y-3">
            @forelse($assets as $asset)
                @php
                    $cond = $asset->condition ?? 'baik';
                    $loanStatus = $asset->loan_status ?? 'tersedia';
                @endphp
                <div class="bg-white rounded-2xl border {{ $cond !== 'baik' ? 'border-rose-300' : ($loanStatus === 'dipinjam' ? 'border-amber-300' : 'border-slate-200/90') }} p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1.5 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-base font-bold text-slate-900">{{ $asset->name }}</h3>
                            <span class="font-mono text-xs px-2 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200">
                                {{ $asset->inventory_no }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">
                            Merk/Tipe: <strong class="text-slate-700">{{ $asset->brand ?: '-' }} {{ $asset->model ? '('.$asset->model.')' : '' }}</strong>
                            @if($asset->serial_no)
                                &bull; SN: <span class="font-mono">{{ $asset->serial_no }}</span>
                            @endif
                        </p>

                        <div class="flex flex-wrap items-center gap-2 pt-1 text-xs">
                            <!-- Status Peminjaman -->
                            @if($loanStatus === 'dipinjam')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-100 text-amber-900 border border-amber-300 font-bold">
                                    🔒 Sedang Dipinjam: {{ $asset->borrowedByUnit->name ?? 'Unit Lain' }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold">
                                    ✓ Belum Dipinjam (Tersedia)
                                </span>
                            @endif

                            <!-- Status Kondisi -->
                            @if($cond === 'baik')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-50 text-blue-800 border border-blue-200 font-bold">
                                    Kondisi: Baik
                                </span>
                            @elseif($cond === 'perbaikan')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-800 border border-amber-300 font-bold">
                                    🛠️ Dalam Perbaikan
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-100 text-rose-800 border border-rose-300 font-bold">
                                    ✕ Kondisi: Rusak
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="shrink-0">
                        @if($asset->isAvailableForLoan())
                            <a href="{{ route('ruangan.form', ['token' => $unit->qr_token, 'mode' => 'pinjam_alat', 'asset_id' => $asset->id]) }}"
                                class="inline-flex items-center justify-center w-full sm:w-auto px-4 py-2.5 min-h-[44px] bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold shadow-xs transition cursor-pointer">
                                Ajukan Pinjam Alat
                            </a>
                        @elseif($loanStatus === 'dipinjam')
                            <span class="inline-block px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                Tidak Tersedia
                            </span>
                        @else
                            <span class="inline-block px-3.5 py-2 rounded-xl text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200">
                                Tidak Layak Pinjam
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-400">
                    Tidak ada alat inventaris yang sesuai dengan filter pencarian.
                </div>
            @endforelse

            <div class="pt-2">
                {{ $assets->links() }}
            </div>
        </div>

    <!-- TAB 3: PINJAMAN ALAT SAYA -->
    @else
        <div class="space-y-3">
            @forelse($myLoans as $loan)
                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="font-mono text-xs font-bold text-slate-500">{{ $loan->loan_no }}</span>
                            <h3 class="text-base font-bold text-slate-900">{{ $loan->asset->name ?? '-' }}</h3>
                        </div>
                        @if($loan->status === 'diajukan')
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">Menunggu Persetujuan Gudang</span>
                        @elseif($loan->status === 'dipinjam')
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-300">Sedang Dipinjam Unit</span>
                        @elseif($loan->status === 'dikembalikan')
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">Sudah Dikembalikan</span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-300">Ditolak</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-600">
                        Peminjam: <strong>{{ $loan->borrower_name }}</strong> &bull;
                        Keperluan: {{ $loan->purpose }}
                    </p>
                    <p class="text-xs text-slate-500">
                        Diajukan: {{ $loan->requested_at->format('d/m/Y H:i') }}
                        @if($loan->due_return_at)
                            &bull; Target Kembali: <strong>{{ $loan->due_return_at->format('d/m/Y') }}</strong>
                        @endif
                        @if($loan->returned_at)
                            &bull; Dikembalikan: {{ $loan->returned_at->format('d/m/Y H:i') }} (Kondisi: {{ ucfirst($loan->condition_on_return ?? 'baik') }})
                        @endif
                    </p>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-400">
                    Unit {{ $unit->name }} belum memiliki riwayat peminjaman alat.
                </div>
            @endforelse

            <div class="pt-2">
                {{ $myLoans->links() }}
            </div>
        </div>
    @endif
</div>
