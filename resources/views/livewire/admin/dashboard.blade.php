<div class="space-y-8">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-2 border-b border-slate-200/70">
        <div>
            <div class="flex items-center gap-3">
                <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 uppercase tracking-wide">
                    PANEL EKSEKUTIF & MANAJEMEN
                </span>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">Dashboard Logistik & Inventaris</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Pemantauan analitik inventaris, perputaran stok barang, dan ketersediaan fasilitas RS Muhammadiyah Mardhatillah.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.barang-masuk') }}" 
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white rounded-xl text-sm font-bold shadow-md shadow-emerald-600/20 transition min-h-[46px] cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Input Barang Masuk</span>
            </a>
            <a href="{{ route('gudang.walk-in') }}" 
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-white rounded-xl text-sm font-bold shadow-md shadow-amber-500/20 transition min-h-[46px] cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span>Input Barang Darurat</span>
            </a>
            <a href="{{ route('admin.laporan') }}" 
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-800 hover:bg-slate-900 active:bg-slate-950 text-white rounded-xl text-sm font-bold shadow-md shadow-slate-900/20 transition min-h-[46px] cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Laporan Mutasi</span>
            </a>
        </div>
    </div>

    <!-- Papan Status Antrean Gudang (Desain Bersih & Standar Rumah Sakit) -->
    <div class="bg-white rounded-2xl p-6 lg:p-7 shadow-md flex flex-col lg:flex-row lg:items-center justify-between gap-6 border border-slate-200/90">
        <div class="space-y-3">
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                    PUSAT ANTREAN PESANAN GUDANG
                </span>
                @if($stats['active_cito'] > 0)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-black bg-rose-50 text-rose-700 border border-rose-200">
                        <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                        {{ $stats['active_cito'] }} Permintaan CITO Darurat
                    </span>
                @endif
            </div>
            <div>
                <h2 class="text-xl lg:text-2xl font-black tracking-tight text-slate-900">
                    @if($stats['active_queue'] > 0)
                        Terdapat <span class="text-emerald-700 underline decoration-emerald-500 decoration-2 font-black">{{ $stats['active_queue'] }} tiket pesanan aktif</span> dalam antrean gudang
                    @else
                        Saat ini terdapat <span class="text-emerald-700 font-black">0 tiket pesanan aktif</span> dalam antrean gudang
                    @endif
                </h2>
                <p class="text-sm text-slate-500 mt-1">Pemantauan alur pemenuhan barang unit ruangan secara terpusat.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 pt-1 text-xs">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-amber-50 text-amber-900 border border-amber-200 font-medium">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    Menunggu: <strong class="font-bold text-amber-950">{{ $stats['pending_requests'] }}</strong>
                </span>
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-900 border border-blue-200 font-medium">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    Diproses: <strong class="font-bold text-blue-950">{{ $stats['processing_requests'] }}</strong>
                </span>
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-900 border border-emerald-200 font-medium">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Siap Diambil: <strong class="font-bold text-emerald-950">{{ $stats['ready_requests'] }}</strong>
                </span>
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 font-medium">
                    <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                    Selesai Hari Ini: <strong class="font-bold text-slate-900">{{ $stats['completed_today'] }}</strong>
                </span>
            </div>
        </div>

        <div class="shrink-0">
            <a href="{{ route('gudang.queue') }}" 
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-6 py-3.5 bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-bold text-sm rounded-xl shadow-sm transition min-h-[48px] cursor-pointer">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span>Buka Antrean Pesanan</span>
                <svg class="w-4 h-4 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>

    <!-- 4 Key Strategic KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Katalog Barang -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-md min-h-[140px] flex flex-col justify-between hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Katalog Barang Aktif</p>
                <span class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </span>
            </div>
            <div>
                <p class="text-3xl xl:text-4xl font-black text-slate-900 mt-2">{{ $stats['total_items'] }}</p>
                <p class="text-xs text-slate-500 mt-1 font-medium">Item BMHP & ATK terdaftar</p>
            </div>
        </div>

        <!-- Penerimaan Bulan Ini -->
        <div class="bg-white p-6 rounded-2xl border border-emerald-200/90 shadow-md bg-emerald-50/20 min-h-[140px] flex flex-col justify-between hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold text-emerald-800 uppercase tracking-wider">Barang Masuk (Bulan Ini)</p>
                <span class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-700 font-bold text-lg">
                    &darr;
                </span>
            </div>
            <div>
                <p class="text-3xl xl:text-4xl font-black text-emerald-700 mt-2">+{{ number_format($stats['monthly_in']) }}</p>
                <p class="text-xs text-slate-500 mt-1 font-medium">Total kuantitas barang diterima</p>
            </div>
        </div>

        <!-- Penyaluran Keluar Bulan Ini -->
        <div class="bg-white p-6 rounded-2xl border border-blue-200/90 shadow-md bg-blue-50/20 min-h-[140px] flex flex-col justify-between hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold text-blue-800 uppercase tracking-wider">Penyaluran (Bulan Ini)</p>
                <span class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-lg">
                    &uarr;
                </span>
            </div>
            <div>
                <p class="text-3xl xl:text-4xl font-black text-blue-700 mt-2">-{{ number_format($stats['monthly_out']) }}</p>
                <p class="text-xs text-slate-500 mt-1 font-medium">Disalurkan ke 31 unit ruangan</p>
            </div>
        </div>

        <!-- Stok Kritis -->
        <div class="p-6 rounded-2xl border {{ $stats['critical_stock'] > 0 ? 'border-rose-400 bg-rose-50/40 shadow-rose-100' : 'border-slate-200/90 bg-white' }} shadow-md min-h-[140px] flex flex-col justify-between hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <p class="text-xs font-bold {{ $stats['critical_stock'] > 0 ? 'text-rose-800' : 'text-slate-500' }} uppercase tracking-wider">Stok Kritis</p>
                <span class="w-10 h-10 rounded-xl {{ $stats['critical_stock'] > 0 ? 'bg-rose-100 text-rose-800' : 'bg-slate-100 text-slate-700' }} flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </span>
            </div>
            <div>
                <p class="text-3xl xl:text-4xl font-black {{ $stats['critical_stock'] > 0 ? 'text-rose-600' : 'text-slate-900' }} mt-2">{{ $stats['critical_stock'] }}</p>
                <p class="text-xs text-rose-600 mt-1 font-semibold">Item &le; batas minimum stok</p>
            </div>
        </div>
    </div>

    <!-- Aktivitas Mutasi Terkini (Full Width Table) -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md p-6 lg:p-7 space-y-4">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Aktivitas Mutasi Terkini</h2>
                <p class="text-sm text-slate-500 mt-0.5">Log perubahan stok barang (masuk dari supplier, pengeluaran ruangan, dan CITO)</p>
            </div>
            <a href="{{ route('admin.laporan') }}" class="text-sm font-bold text-emerald-700 hover:text-emerald-800 hover:underline">
                Buka Laporan Mutasi &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-slate-600 border-b border-slate-200 uppercase text-xs font-bold tracking-wider whitespace-nowrap bg-slate-50">
                        <th class="py-3.5 px-4 font-bold">Waktu</th>
                        <th class="py-3.5 px-4 font-bold">Nama Barang</th>
                        <th class="py-3.5 px-4 font-bold">Tipe Mutasi</th>
                        <th class="py-3.5 px-4 font-bold text-right">Jumlah</th>
                        <th class="py-3.5 px-4 font-bold">Unit / Tujuan</th>
                        <th class="py-3.5 px-4 font-bold">Keterangan / Referensi</th>
                        <th class="py-3.5 px-4 font-bold">Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentMovements as $m)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-4 px-4 whitespace-nowrap text-xs text-slate-500 font-mono">{{ $m->created_at->format('d/m H:i') }}</td>
                            <td class="py-4 px-4 font-bold text-slate-900">{{ $m->item->name ?? '-' }}</td>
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
                            <td class="py-4 px-4 text-right font-black whitespace-nowrap {{ in_array($m->type, ['in', 'retur']) ? 'text-emerald-600' : 'text-slate-800' }}">
                                {{ in_array($m->type, ['in', 'retur']) ? '+' : '-' }}{{ number_format($m->qty) }} {{ $m->item->unit_of_measure ?? 'pcs' }}
                            </td>
                            <td class="py-4 px-4 text-slate-800 font-bold">{{ $m->unit->name ?? 'Gudang Logistik' }}</td>
                            <td class="py-4 px-4 text-slate-600 text-xs max-w-[220px] truncate" title="{{ $m->reference }}">{{ $m->reference }}</td>
                            <td class="py-4 px-4 text-slate-500 text-xs whitespace-nowrap">{{ $m->createdBy->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-sm text-slate-400">
                                Belum ada aktivitas mutasi barang hari ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
