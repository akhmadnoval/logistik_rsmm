<div class="space-y-6">
    <!-- Header Section (Screen Only) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 print:hidden">
        <div>
            <div class="flex items-center gap-3">
                <span class="w-3.5 h-3.5 rounded-full bg-emerald-500 shadow-xs shadow-emerald-500/50"></span>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Logbook Serah Terima Barang (Buku Ekspedisi Digital)</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Catatan resmi serah terima barang logistik yang telah diselesaikan di loket gudang.</p>
        </div>

        <div class="flex items-center gap-3">
            <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[46px] border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold shadow-xs transition cursor-pointer">
                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak Logbook / Ekspedisi</span>
            </button>
        </div>
    </div>

    <!-- Filter Controls: Period (Harian, Bulanan, Kustom) (Screen Only) -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-xs space-y-5 print:hidden">
        <!-- Period Mode Switcher -->
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
            <div class="flex items-center gap-2">
                <button type="button" wire:click="setPeriodMode('hari_ini')"
                    class="px-4 py-2.5 min-h-[44px] rounded-xl text-sm font-bold transition {{ $periodMode === 'hari_ini' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Harian (Per Hari)
                </button>
                <button type="button" wire:click="setPeriodMode('bulan_ini')"
                    class="px-4 py-2.5 min-h-[44px] rounded-xl text-sm font-bold transition {{ $periodMode === 'bulan_ini' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Bulanan (Per Bulan)
                </button>
                <button type="button" wire:click="setPeriodMode('kustom')"
                    class="px-4 py-2.5 min-h-[44px] rounded-xl text-sm font-bold transition {{ $periodMode === 'kustom' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Kustom Rentang Tanggal
                </button>
            </div>

            <div class="text-sm font-semibold text-slate-500">
                Total Serah Terima: <strong class="text-slate-900 text-base font-black">{{ $totalHandoverCount }} transaksi</strong>
            </div>
        </div>

        <!-- Filter Inputs Based on Period Mode -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
            @if($periodMode === 'hari_ini')
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Pilih Tanggal:</label>
                    <input type="date" wire:model.live="specificDate"
                        class="w-full px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                </div>
            @elseif($periodMode === 'bulan_ini')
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

            <!-- Unit Filter (Custom Dropdown - Always Opens Downward) -->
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

            <!-- Search -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Cari Tiket / Penerima:</label>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="No. tiket atau nama..."
                    class="w-full px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
            </div>
        </div>
    </div>

    <!-- Handover Logbook Table (Screen Only) -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden print:hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 uppercase text-xs font-bold tracking-wider whitespace-nowrap">
                    <tr>
                        <th class="py-3.5 px-4 text-center w-14">No</th>
                        <th class="py-3.5 px-4">Waktu Serah Terima</th>
                        <th class="py-3.5 px-4">No. Tiket</th>
                        <th class="py-3.5 px-4">Unit Ruangan</th>
                        <th class="py-3.5 px-4">Penerima / Pemohon</th>
                        <th class="py-3.5 px-4">Rincian Barang yang Diserahkan</th>
                        <th class="py-3.5 px-4">Petugas Penyerah</th>
                        <th class="py-3.5 px-4 text-center">Status Bukti</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($handoverLogs as $index => $req)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-4 px-4 text-center font-bold text-slate-400">
                                {{ $handoverLogs->firstItem() + $index }}
                            </td>
                            <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                                <span class="font-bold text-slate-900 block">
                                    {{ $req->handed_over_at ? $req->handed_over_at->format('d/m/Y') : '-' }}
                                </span>
                                <span class="text-xs text-slate-500 font-mono">
                                    {{ $req->handed_over_at ? $req->handed_over_at->format('H:i') . ' WIB' : '-' }}
                                </span>
                            </td>
                            <td class="py-4 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">
                                {{ $req->ticket_no }}
                                @if($req->is_cito)
                                    <span class="block text-[10px] font-sans font-bold text-rose-600 uppercase">🚨 CITO</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap">
                                {{ $req->unit->name ?? '-' }}
                            </td>
                            <td class="py-4 px-4 text-slate-800">
                                <span class="font-bold block text-slate-900">{{ $req->requester_name }}</span>
                                @if($req->requester_phone)
                                    <span class="text-xs text-slate-500 font-mono">{{ $req->requester_phone }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-slate-700">
                                <ul class="space-y-1.5">
                                    @foreach($req->items as $item)
                                        <li class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                                            <span class="font-medium text-slate-800">{{ $item->item->name ?? '-' }}</span>
                                            <span class="font-bold text-slate-900">({{ $item->qty }} {{ $item->item->unit_of_measure ?? 'pcs' }})</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="py-4 px-4 text-slate-700 whitespace-nowrap font-medium text-sm">
                                {{ $req->handler->name ?? 'Petugas Gudang' }}
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                    &check; TERVERIFIKASI
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-16 text-center text-sm text-slate-400">
                                Belum ada catatan serah terima barang pada periode yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-slate-100">
            {{ $handoverLogs->links() }}
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- DOKUMEN CETAK RESMI: KOP SURAT, TABEL LENGKAP & TANDA TANGAN   -->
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
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-950">BUKU EKSPEDISI SERAH TERIMA BARANG LOGISTIK</h2>
                <p class="text-[11px] text-slate-600">Dokumen Arsip & Bukti Fisik Serah Terima Permintaan Ruangan</p>
            </div>

            <div class="p-2.5 bg-slate-50 border border-slate-400 rounded-lg text-[10px] space-y-1">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="flex">
                            <span class="font-bold text-slate-700 w-28">Periode Laporan</span>
                            <span class="text-slate-900 font-semibold">: 
                                @if($periodMode === 'hari_ini')
                                    Harian ({{ \Carbon\Carbon::parse($specificDate ?: now())->isoFormat('dddd, D MMMM Y') }})
                                @elseif($periodMode === 'bulan_ini')
                                    Bulanan ({{ \Carbon\Carbon::parse(($selectedMonth ?: now()->format('Y-m')) . '-01')->isoFormat('MMMM Y') }})
                                @else
                                    Rentang ({{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s.d. {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }})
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
                            <span class="text-slate-900 font-semibold">: {{ auth()->user()->name ?? 'Petugas Gudang' }}</span>
                        </div>
                        <div class="flex mt-0.5">
                            <span class="font-bold text-slate-700 w-28">Total Transaksi</span>
                            <span class="text-emerald-800 font-black">: {{ $totalHandoverCount }} Transaksi Terverifikasi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. TABEL DATA CETAK RESMI (MENAMPILKAN SEMUA DATA PERIODE TERPILIH) -->
        <table class="w-full border-collapse border border-slate-700 text-[10px]">
            <thead>
                <tr class="bg-slate-100 border-b border-slate-700 text-slate-900 font-bold uppercase">
                    <th class="border border-slate-700 px-1.5 py-1.5 text-center w-7">No</th>
                    <th class="border border-slate-700 px-1.5 py-1.5 text-center w-20">Waktu</th>
                    <th class="border border-slate-700 px-1.5 py-1.5 text-left w-24">No. Tiket</th>
                    <th class="border border-slate-700 px-1.5 py-1.5 text-left w-24">Unit Ruangan</th>
                    <th class="border border-slate-700 px-1.5 py-1.5 text-left w-28">Penerima</th>
                    <th class="border border-slate-700 px-1.5 py-1.5 text-left">Rincian Barang yang Diserahkan</th>
                    <th class="border border-slate-700 px-1.5 py-1.5 text-left w-24">Petugas Gudang</th>
                    <th class="border border-slate-700 px-1.5 py-1.5 text-center w-20">Paraf Penerima</th>
                </tr>
            </thead>
            <tbody>
                @forelse($allLogs as $index => $req)
                    <tr class="border-b border-slate-600">
                        <td class="border border-slate-600 px-1.5 py-1 text-center font-bold">{{ $index + 1 }}</td>
                        <td class="border border-slate-600 px-1.5 py-1 text-center font-mono text-[9px]">
                            {{ $req->handed_over_at ? $req->handed_over_at->format('d/m/Y H:i') : '-' }}
                        </td>
                        <td class="border border-slate-600 px-1.5 py-1 font-mono font-bold text-[9px]">
                            {{ $req->ticket_no }}
                            @if($req->is_cito)
                                <span class="text-[8px] block text-rose-700 font-bold uppercase">[CITO]</span>
                            @endif
                        </td>
                        <td class="border border-slate-600 px-1.5 py-1 font-bold">{{ $req->unit->name ?? '-' }}</td>
                        <td class="border border-slate-600 px-1.5 py-1">
                            <span class="font-bold block">{{ $req->requester_name }}</span>
                            <span class="text-[9px] text-slate-500 font-mono">{{ $req->requester_phone }}</span>
                        </td>
                        <td class="border border-slate-600 px-1.5 py-1">
                            <ul class="space-y-0.5">
                                @foreach($req->items as $item)
                                    <li>&bull; {{ $item->item->name ?? '-' }} <strong>({{ $item->qty }} {{ $item->item->unit_of_measure ?? 'pcs' }})</strong></li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="border border-slate-600 px-1.5 py-1">{{ $req->handler->name ?? 'Petugas Gudang' }}</td>
                        <td class="border border-slate-600 px-1.5 py-1 text-center align-bottom h-10">
                            <span class="text-[8px] text-slate-400 block pb-0.5 border-b border-dashed border-slate-400 mx-1">Paraf</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="border border-slate-600 px-3 py-6 text-center text-slate-500 italic">
                            Tidak ada catatan serah terima pada periode yang dipilih.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- 4. LEMBAR TANDA TANGAN / PENGESAHAN FORMAL (KANAN-KIRI) -->
        <div class="print:break-inside-avoid mt-6 text-xs">
            <div class="flex items-start justify-between">
                <!-- Kolom Kiri: Petugas Penyerah / Staf Logistik -->
                <div class="w-56 text-center">
                    <p class="font-semibold text-slate-700">Petugas Penyerah Logistik,</p>
                    <div class="h-16"></div>
                    <p class="font-bold underline text-slate-950">{{ auth()->user()->name ?? 'Petugas Gudang' }}</p>
                    <p class="text-[10px] text-slate-600">NIP / NBM: .......................................</p>
                    <p class="text-[9px] text-slate-500 mt-0.5">Staf Loket Gudang Logistik RSMM</p>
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
                <span>Arsip Logbook Serah Terima &bull; Rahasia Rumah Sakit</span>
            </div>
        </div>
    </div>
</div>
