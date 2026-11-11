<div class="space-y-6">
    <!-- Header Section (Screen Only) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 print:hidden">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Laporan Mutasi Stok (Harian & Bulanan)</h1>
            <p class="text-sm text-slate-500 mt-1">Rekapitulasi pergerakan barang masuk, pengeluaran rutin ruangan, dan pengeluaran darurat CITO.</p>
        </div>

        <div class="flex items-center gap-3">
            <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[46px] border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold shadow-xs transition cursor-pointer">
                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak / PDF</span>
            </button>

            <button type="button" wire:click="exportCsv"
                class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[46px] bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-bold shadow-md shadow-emerald-600/20 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Ekspor Excel (.csv)</span>
            </button>
        </div>
    </div>

    <!-- Summary KPI Cards (Screen Only) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 print:hidden">
        <!-- Total Masuk -->
        <div class="bg-white p-6 rounded-2xl border border-emerald-200/90 shadow-md bg-emerald-50/20 min-h-[140px] flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold text-emerald-800 uppercase tracking-wider">Total Barang Masuk</p>
                <span class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-700 text-lg font-black">
                    &darr;
                </span>
            </div>
            <div>
                <p class="text-3xl xl:text-4xl font-black text-emerald-700 mt-2">+{{ number_format($totalIn) }} <span class="text-sm font-semibold text-slate-500">item</span></p>
                <p class="text-xs text-slate-500 mt-1 font-medium">Penerimaan dari distributor/supplier</p>
            </div>
        </div>

        <!-- Total Keluar Rutin -->
        <div class="bg-white p-6 rounded-2xl border border-blue-200/90 shadow-md bg-blue-50/20 min-h-[140px] flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold text-blue-800 uppercase tracking-wider">Keluar (Permintaan Rutin)</p>
                <span class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center text-blue-700 text-lg font-black">
                    &uarr;
                </span>
            </div>
            <div>
                <p class="text-3xl xl:text-4xl font-black text-blue-700 mt-2">-{{ number_format($totalOut) }} <span class="text-sm font-semibold text-slate-500">item</span></p>
                <p class="text-xs text-slate-500 mt-1 font-medium">Diserahterimakan via tiket ruangan</p>
            </div>
        </div>

        <!-- Total Keluar Darurat -->
        <div class="bg-white p-6 rounded-2xl border border-amber-200/90 shadow-md bg-amber-50/20 min-h-[140px] flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold text-amber-800 uppercase tracking-wider">Keluar (CITO / Walk-In)</p>
                <span class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center text-amber-700 text-lg font-black">
                    ⚡
                </span>
            </div>
            <div>
                <p class="text-3xl xl:text-4xl font-black text-amber-700 mt-2">-{{ number_format($totalWalkIn) }} <span class="text-sm font-semibold text-slate-500">item</span></p>
                <p class="text-xs text-slate-500 mt-1 font-medium">Pengeluaran kilat di loket gudang</p>
            </div>
        </div>
    </div>

    <!-- Filter Bar: Mode Switcher + Inputs (Screen Only) -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm space-y-5 print:hidden">
        <!-- Period Mode Switcher -->
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
            <div class="flex items-center gap-2">
                <button type="button" wire:click="setPeriodMode('harian')"
                    class="px-4 py-2.5 min-h-[44px] rounded-xl text-sm font-bold transition cursor-pointer {{ $periodMode === 'harian' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    📅 Laporan Harian (Per Hari)
                </button>
                <button type="button" wire:click="setPeriodMode('bulanan')"
                    class="px-4 py-2.5 min-h-[44px] rounded-xl text-sm font-bold transition cursor-pointer {{ $periodMode === 'bulanan' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    🗓️ Laporan Bulanan (Per Bulan)
                </button>
                <button type="button" wire:click="setPeriodMode('kustom')"
                    class="px-4 py-2.5 min-h-[44px] rounded-xl text-sm font-bold transition cursor-pointer {{ $periodMode === 'kustom' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    ⚙️ Rentang Tanggal Bebas
                </button>
            </div>

            <span class="text-sm font-semibold text-slate-500">
                Mode aktif: <strong class="text-slate-900 capitalize">{{ $periodMode }}</strong>
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 text-sm">
            @if($periodMode === 'harian')
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Pilih Hari/Tanggal:</label>
                    <input type="date" wire:model.live="specificDate"
                        class="w-full px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                </div>
            @elseif($periodMode === 'bulanan')
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Pilih Bulan & Tahun:</label>
                    <input type="month" wire:model.live="selectedMonth"
                        class="w-full px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                </div>
            @else
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Dari Tanggal:</label>
                    <input type="date" wire:model.live="startDate"
                        class="w-full px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Sampai Tanggal:</label>
                    <input type="date" wire:model.live="endDate"
                        class="w-full px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                </div>
            @endif

            <!-- Tipe Mutasi -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tipe Mutasi:</label>
                <select wire:model.live="typeFilter"
                    class="w-full px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                    <option value="">Semua Tipe Mutasi</option>
                    <option value="in">Barang Masuk (In)</option>
                    <option value="out">Keluar Permintaan (Out)</option>
                    <option value="walk_in">Keluar CITO / Darurat (Walk-In)</option>
                    <option value="opname">Stock Opname / Audit Fisik</option>
                    <option value="retur">Retur Barang Ruangan</option>
                </select>
            </div>

            <!-- Kategori -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kategori Barang:</label>
                <select wire:model.live="categoryFilter"
                    class="w-full px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Unit Ruangan (Custom Dropdown - Always Opens Downward) -->
            <div class="relative" 
                x-data="{
                    open: false,
                    search: '',
                    units: {{ Js::from($units->map(fn($u) => ['id' => (string)$u->id, 'name' => $u->name])) }},
                    get selectedName() {
                        let current = $wire.unitFilter;
                        if (!current) return 'Semua Unit (31 Unit)';
                        let found = this.units.find(u => u.id == current);
                        return found ? found.name : 'Semua Unit (31 Unit)';
                    },
                    get filteredUnits() {
                        if (!this.search.trim()) return this.units;
                        let q = this.search.toLowerCase();
                        return this.units.filter(u => u.name.toLowerCase().includes(q));
                    },
                    selectUnit(id) {
                        $wire.set('unitFilter', id);
                        this.open = false;
                        this.search = '';
                    }
                }" 
                @click.outside="open = false"
                @keydown.escape.window="open = false">
                
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Unit Ruangan:</label>
                
                <button type="button" 
                    @click="open = !open"
                    class="w-full px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 bg-white text-left text-sm font-medium flex items-center justify-between focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition shadow-xs hover:border-slate-400 cursor-pointer">
                    <span class="truncate text-slate-800" x-text="selectedName"></span>
                    <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 shrink-0 ml-2" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <!-- Custom Dropdown Menu: Forced Strictly Downward -->
                <div x-show="open" 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-1"
                     style="display: none;"
                     class="absolute top-full left-0 right-0 mt-1.5 z-50 bg-white rounded-xl border border-slate-200 shadow-xl overflow-hidden min-w-[260px]">
                    
                    <!-- Search bar inside dropdown -->
                    <div class="p-2 border-b border-slate-100 bg-slate-50 sticky top-0 z-10">
                        <div class="relative">
                            <input type="text" 
                                x-model="search" 
                                placeholder="Cari ruangan..." 
                                @click.stop
                                class="w-full pl-8 pr-3 py-1.5 text-xs rounded-lg border border-slate-300 bg-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-hidden">
                            <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Options List -->
                    <div class="max-h-60 overflow-y-auto divide-y divide-slate-100 text-sm">
                        <button type="button" 
                            @click="selectUnit('')"
                            class="w-full px-4 py-2.5 text-left flex items-center justify-between hover:bg-emerald-50 transition-colors cursor-pointer"
                            :class="{'font-bold text-emerald-700 bg-emerald-50/70': !$wire.unitFilter, 'text-slate-700': $wire.unitFilter}">
                            <span>Semua Unit (31 Unit)</span>
                            <span x-show="!$wire.unitFilter" class="text-emerald-600 font-bold">✓</span>
                        </button>
                        
                        <template x-for="unit in filteredUnits" :key="unit.id">
                            <button type="button" 
                                @click="selectUnit(unit.id)"
                                class="w-full px-4 py-2.5 text-left flex items-center justify-between hover:bg-emerald-50 transition-colors cursor-pointer"
                                :class="{'font-bold text-emerald-700 bg-emerald-50/70': $wire.unitFilter == unit.id, 'text-slate-700': $wire.unitFilter != unit.id}">
                                <span x-text="unit.name"></span>
                                <span x-show="$wire.unitFilter == unit.id" class="text-emerald-600 font-bold">✓</span>
                            </button>
                        </template>
                        
                        <div x-show="filteredUnits.length === 0" class="px-4 py-3 text-xs text-slate-400 text-center">
                            Ruangan tidak ditemukan
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
            <div class="relative w-full sm:w-80">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama barang / referensi..."
                    class="w-full pl-10 pr-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <p class="text-xs text-slate-400 hidden sm:block font-medium">Hasil data mutasi terupdate otomatis</p>
        </div>
    </div>

    <!-- Movements Table (Screen Only) -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden print:hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 uppercase text-xs font-bold tracking-wider whitespace-nowrap">
                    <tr>
                        <th class="py-3.5 px-4">Waktu Mutasi</th>
                        <th class="py-3.5 px-4">Nama Barang</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Tipe</th>
                        <th class="py-3.5 px-4 text-right">Jumlah</th>
                        <th class="py-3.5 px-4">Unit / Tujuan</th>
                        <th class="py-3.5 px-4">Referensi / Keterangan</th>
                        <th class="py-3.5 px-4">Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($movements as $m)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-4 px-4 text-slate-600 whitespace-nowrap text-xs font-mono">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-4 px-4 font-bold text-slate-900 text-base">{{ $m->item->name ?? '-' }}</td>
                            <td class="py-4 px-4 text-slate-600 font-medium">{{ $m->item->category->name ?? '-' }}</td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if($m->type === 'in')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        &darr; MASUK
                                    </span>
                                @elseif($m->type === 'out')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-300">
                                        &uarr; KELUAR
                                    </span>
                                @elseif($m->type === 'walk_in')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                        ⚡ CITO
                                    </span>
                                @elseif($m->type === 'opname')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800 border border-purple-300">
                                        ⚙️ OPNAME
                                    </span>
                                @elseif($m->type === 'retur')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-teal-100 text-teal-800 border border-teal-300">
                                        ↩ RETUR
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right font-black whitespace-nowrap text-base {{ in_array($m->type, ['in', 'retur']) ? 'text-emerald-600' : 'text-slate-800' }}">
                                {{ in_array($m->type, ['in', 'retur']) ? '+' : '-' }}{{ number_format($m->qty) }} {{ $m->item->unit_of_measure ?? 'pcs' }}
                            </td>
                            <td class="py-4 px-4 text-slate-800 font-bold">{{ $m->unit->name ?? 'Gudang Logistik' }}</td>
                            <td class="py-4 px-4 text-slate-600 max-w-xs truncate text-xs" title="{{ $m->reference }}">
                                {{ $m->reference ?: '-' }}
                            </td>
                            <td class="py-4 px-4 text-slate-600 whitespace-nowrap text-xs">{{ $m->createdBy->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-16 text-center text-sm text-slate-400">
                                Tidak ada data mutasi stok pada periode filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-slate-100">
            {{ $movements->links() }}
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- DOKUMEN CETAK RESMI: KOP SURAT, LAPORAN MUTASI & TANDA TANGAN  -->
    <!-- (Hanya Tampil Saat Dicetak / Save to PDF)                      -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    <div class="hidden print:block text-slate-900 w-full">
        <!-- 1. KOP SURAT RESMI RS MUHAMMADIYAH MARDHATILLAH -->
        <div class="pb-3 mb-4">
            <div class="flex items-center justify-between gap-4">
                <div class="w-16 h-16 shrink-0 flex items-center justify-center">
                    <div class="w-14 h-14 rounded-xl bg-emerald-700 flex items-center justify-center text-white font-black text-2xl border-2 border-emerald-800">
                        M
                    </div>
                </div>
                <div class="flex-1 text-center">
                    <h3 class="text-[11px] font-bold uppercase tracking-widest text-slate-700 leading-tight">Pimpinan Cabang Muhammadiyah Randudongkal</h3>
                    <h4 class="text-[11px] font-bold uppercase tracking-wider text-slate-700 leading-tight">Majelis Pembina Kesehatan Umum (MPKU)</h4>
                    <h1 class="text-xl font-extrabold text-slate-950 uppercase tracking-tight mt-0.5">RS MUHAMMADIYAH MARDHATILLAH</h1>
                    <p class="text-[10px] text-slate-600 mt-1 leading-snug">
                        Jl. Jenderal Sudirman No. 42, Randudongkal, Kab. Pemalang, Jawa Tengah 52353<br>
                        Telp: (0284) 584 111 / 584 222 &bull; Email: rsm.mardhatillah@gmail.com
                    </p>
                </div>
                <div class="w-16 shrink-0 text-right">
                    <span class="inline-block px-2 py-1 border border-slate-700 text-[9px] font-bold uppercase text-slate-800 rounded">
                        LOGISTIK
                    </span>
                </div>
            </div>
            <!-- Garis Double Tebal-Tipis Kop Surat Resmi -->
            <div class="border-b-4 border-double border-slate-900 mt-2"></div>
        </div>

        <!-- 2. JUDUL DOKUMEN & INFORMASI PENANGGALAN -->
        <div class="mb-4">
            <div class="text-center mb-3">
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-950">LAPORAN REKAPITULASI MUTASI STOK GUDANG LOGISTIK</h2>
                <p class="text-[11px] text-slate-600">Laporan Resmi Pergerakan Stok Barang Masuk, Permintaan Rutin, dan Pengeluaran CITO</p>
            </div>

            <div class="p-2.5 bg-slate-50 border border-slate-400 rounded-lg text-[10px] space-y-1">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="flex">
                            <span class="font-bold text-slate-700 w-28">Periode Laporan</span>
                            <span class="text-slate-900 font-semibold">: 
                                @if($periodMode === 'harian')
                                    Harian ({{ \Carbon\Carbon::parse($specificDate ?: now())->isoFormat('dddd, D MMMM Y') }})
                                @elseif($periodMode === 'bulanan')
                                    Bulanan ({{ \Carbon\Carbon::parse(($selectedMonth ?: now()->format('Y-m')) . '-01')->isoFormat('MMMM Y') }})
                                @else
                                    Rentang ({{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s.d. {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }})
                                @endif
                            </span>
                        </div>
                        <div class="flex mt-0.5">
                            <span class="font-bold text-slate-700 w-28">Filter Tipe Mutasi</span>
                            <span class="text-slate-900">: 
                                @if($typeFilter === 'in')
                                    Barang Masuk (In)
                                @elseif($typeFilter === 'out')
                                    Keluar Permintaan (Out)
                                @elseif($typeFilter === 'walk_in')
                                    Keluar Darurat CITO (Walk-In)
                                @else
                                    Semua Tipe Mutasi
                                @endif
                            </span>
                        </div>
                        <div class="flex mt-0.5">
                            <span class="font-bold text-slate-700 w-28">Filter Ruangan</span>
                            <span class="text-slate-900">: 
                                @if($unitFilter)
                                    {{ $units->firstWhere('id', $unitFilter)?->name ?? 'Unit Tertentu' }}
                                @else
                                    Semua Unit Ruangan (31 Ruangan)
                                @endif
                            </span>
                        </div>
                    </div>
                    <div>
                        <div class="flex">
                            <span class="font-bold text-slate-700 w-28">Waktu Cetak</span>
                            <span class="text-slate-900">: {{ now()->isoFormat('D MMMM Y, HH:mm') }} WIB</span>
                        </div>
                        <div class="flex mt-0.5">
                            <span class="font-bold text-slate-700 w-28">Petugas Cetak</span>
                            <span class="text-slate-900 font-semibold">: {{ auth()->user()->name ?? 'Petugas Logistik' }}</span>
                        </div>
                        <div class="flex mt-0.5">
                            <span class="font-bold text-slate-700 w-28">Ringkasan Mutasi</span>
                            <span class="font-bold text-slate-900">: 
                                <span class="text-emerald-700">+{{ number_format($totalIn) }} Masuk</span> | 
                                <span class="text-blue-700">-{{ number_format($totalOut) }} Rutin</span> | 
                                <span class="text-amber-700">-{{ number_format($totalWalkIn) }} CITO</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. TABEL DATA CETAK RESMI (SEMUA DATA MUTASI PERIODE TERPILIH) -->
        <table class="w-full border-collapse border border-slate-700 text-[10px]">
            <thead>
                <tr class="bg-slate-100 border-b border-slate-700 text-slate-900 font-bold uppercase">
                    <th class="border border-slate-700 px-1.5 py-1.5 text-center w-7">No</th>
                    <th class="border border-slate-700 px-1.5 py-1.5 text-center w-24">Waktu Mutasi</th>
                    <th class="border border-slate-700 px-1.5 py-1.5 text-left">Nama Barang</th>
                    <th class="border border-slate-700 px-1.5 py-1.5 text-left w-24">Kategori</th>
                    <th class="border border-slate-700 px-1.5 py-1.5 text-center w-20">Tipe</th>
                    <th class="border border-slate-700 px-1.5 py-1.5 text-right w-20">Jumlah</th>
                    <th class="border border-slate-700 px-1.5 py-1.5 text-left w-28">Unit / Tujuan</th>
                    <th class="border border-slate-700 px-1.5 py-1.5 text-left w-32">Referensi / Keterangan</th>
                    <th class="border border-slate-700 px-1.5 py-1.5 text-left w-24">Petugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($allMovements as $index => $m)
                    <tr class="border-b border-slate-600">
                        <td class="border border-slate-600 px-1.5 py-1 text-center font-bold">{{ $index + 1 }}</td>
                        <td class="border border-slate-600 px-1.5 py-1 text-center font-mono text-[9px]">
                            {{ $m->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="border border-slate-600 px-1.5 py-1 font-bold text-slate-950">{{ $m->item->name ?? '-' }}</td>
                        <td class="border border-slate-600 px-1.5 py-1 text-slate-700">{{ $m->item->category->name ?? '-' }}</td>
                        <td class="border border-slate-600 px-1.5 py-1 text-center font-bold text-[9px]">
                            @if($m->type === 'in')
                                <span class="text-emerald-700">MASUK</span>
                            @elseif($m->type === 'out')
                                <span class="text-blue-700">KELUAR</span>
                            @elseif($m->type === 'walk_in')
                                <span class="text-amber-700">CITO</span>
                            @elseif($m->type === 'opname')
                                <span class="text-purple-700">OPNAME</span>
                            @elseif($m->type === 'retur')
                                <span class="text-teal-700">RETUR</span>
                            @endif
                        </td>
                        <td class="border border-slate-600 px-1.5 py-1 text-right font-black font-mono">
                            {{ in_array($m->type, ['in', 'retur']) ? '+' : '-' }}{{ number_format($m->qty) }} {{ $m->item->unit_of_measure ?? 'pcs' }}
                        </td>
                        <td class="border border-slate-600 px-1.5 py-1 font-semibold">{{ $m->unit->name ?? 'Gudang Logistik' }}</td>
                        <td class="border border-slate-600 px-1.5 py-1 text-slate-600 font-mono text-[9px]">{{ $m->reference ?: '-' }}</td>
                        <td class="border border-slate-600 px-1.5 py-1 text-slate-700">{{ $m->createdBy->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="border border-slate-600 px-3 py-6 text-center text-slate-500 italic">
                            Tidak ada data mutasi stok pada periode filter yang dipilih.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- 4. LEMBAR TANDA TANGAN / PENGESAHAN FORMAL (KANAN-KIRI) -->
        <div class="print:break-inside-avoid mt-6 text-xs">
            <div class="flex items-start justify-between">
                <!-- Kolom Kiri: Petugas Pengelola Gudang -->
                <div class="w-56 text-center">
                    <p class="font-semibold text-slate-700">Petugas Gudang Logistik,</p>
                    <div class="h-16"></div>
                    <p class="font-bold underline text-slate-950">{{ auth()->user()->name ?? 'Petugas Logistik' }}</p>
                    <p class="text-[10px] text-slate-600">NIP / NBM: .......................................</p>
                    <p class="text-[9px] text-slate-500 mt-0.5">Pengelola Stok Logistik RSMM</p>
                </div>

                <!-- Kolom Kanan: Mengetahui Ka. Urusan Logistik & Farmasi -->
                <div class="w-64 text-center">
                    <p class="font-semibold text-slate-700">Randudongkal, {{ now()->isoFormat('D MMMM Y') }}</p>
                    <p class="font-semibold text-slate-700 mt-0.5">Mengetahui,<br><strong>Kepala Urusan Logistik & Farmasi</strong></p>
                    <div class="h-14"></div>
                    <p class="font-bold underline text-slate-950">apt. [Nama Kepala Urusan], S.Farm.</p>
                    <p class="text-[10px] text-slate-600">NIP / NBM: .......................................</p>
                    <p class="text-[9px] text-slate-500 mt-0.5">RS Muhammadiyah Mardhatillah</p>
                </div>
            </div>

            <!-- Footer Dokumen -->
            <div class="mt-6 pt-2 border-t border-slate-300 text-[9px] text-slate-500 flex justify-between items-center">
                <span>Dokumen dicetak dari Sistem Informasi Logistik Terpadu RSMM Mardhatillah</span>
                <span>Laporan Mutasi Stok Terverifikasi &bull; Rahasia Rumah Sakit</span>
            </div>
        </div>
    </div>
</div>
