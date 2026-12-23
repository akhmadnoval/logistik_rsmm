<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-4 border-b border-slate-200">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Dashboard Logistik &amp; Inventaris</h1>
            <p class="text-sm text-slate-500 mt-0.5">Ringkasan stok barang, antrean permintaan unit, dan mutasi harian.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.laporan') }}" 
                class="inline-flex items-center gap-2 px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-sm font-semibold transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Laporan Mutasi</span>
            </a>
            <a href="{{ route('gudang.walk-in') }}" 
                class="inline-flex items-center gap-2 px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-sm font-semibold transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span>Barang Darurat</span>
            </a>
            <a href="{{ route('admin.barang-masuk') }}" 
                class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg text-sm font-semibold transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Input Barang Masuk</span>
            </a>
        </div>
    </div>

    <!-- Status Antrean Gudang -->
    <div class="bg-emerald-50/70 rounded-xl p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 border border-emerald-200">
        <div class="space-y-2">
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="text-base font-bold text-slate-900">
                    Antrean Pesanan Unit: <span class="text-emerald-700">{{ $stats['active_queue'] }} tiket aktif</span>
                </h2>
                @if($stats['active_cito'] > 0)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">
                        {{ $stats['active_cito'] }} Barang Darurat
                    </span>
                @endif
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <span class="px-2.5 py-1 rounded-md bg-amber-100 text-amber-900 font-medium">Menunggu: <strong class="font-bold">{{ $stats['pending_requests'] }}</strong></span>
                <span class="px-2.5 py-1 rounded-md bg-blue-100 text-blue-900 font-medium">Diproses: <strong class="font-bold">{{ $stats['processing_requests'] }}</strong></span>
                <span class="px-2.5 py-1 rounded-md bg-emerald-100 text-emerald-900 font-medium">Siap Diambil: <strong class="font-bold">{{ $stats['ready_requests'] }}</strong></span>
                <span class="px-2.5 py-1 rounded-md bg-white text-slate-700 border border-slate-200 font-medium">Selesai Hari Ini: <strong class="font-bold">{{ $stats['completed_today'] }}</strong></span>
            </div>
        </div>

        <div class="shrink-0">
            <a href="{{ route('gudang.queue') }}" 
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm rounded-lg transition cursor-pointer">
                <span>Buka Antrean Pesanan</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>

    <!-- 4 Key KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-slate-50 p-5 rounded-xl border border-slate-200 border-t-4 border-t-slate-600">
            <p class="text-xs font-semibold text-slate-600 uppercase tracking-wider">Katalog Barang Aktif</p>
            <p class="text-2xl font-bold text-slate-900 mt-2">{{ $stats['total_items'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Item BMHP &amp; ATK terdaftar</p>
        </div>

        <div class="bg-emerald-50/70 p-5 rounded-xl border border-emerald-200 border-t-4 border-t-emerald-600">
            <p class="text-xs font-semibold text-emerald-800 uppercase tracking-wider">Barang Masuk (Bulan Ini)</p>
            <p class="text-2xl font-bold text-emerald-700 mt-2">+{{ number_format($stats['monthly_in']) }}</p>
            <p class="text-xs text-emerald-700/80 mt-1">Total kuantitas diterima</p>
        </div>

        <div class="bg-blue-50/70 p-5 rounded-xl border border-blue-200 border-t-4 border-t-blue-600">
            <p class="text-xs font-semibold text-blue-800 uppercase tracking-wider">Penyaluran (Bulan Ini)</p>
            <p class="text-2xl font-bold text-blue-700 mt-2">-{{ number_format($stats['monthly_out']) }}</p>
            <p class="text-xs text-blue-700/80 mt-1">Disalurkan ke unit ruangan</p>
        </div>

        <div class="{{ $stats['critical_stock'] > 0 ? 'bg-rose-50/80 border-rose-300 border-t-rose-600' : 'bg-slate-50 border-slate-200 border-t-slate-400' }} p-5 rounded-xl border border-t-4">
            <p class="text-xs font-semibold {{ $stats['critical_stock'] > 0 ? 'text-rose-800' : 'text-slate-600' }} uppercase tracking-wider">Stok Kritis</p>
            <p class="text-2xl font-bold {{ $stats['critical_stock'] > 0 ? 'text-rose-700' : 'text-slate-900' }} mt-2">{{ $stats['critical_stock'] }}</p>
            <p class="text-xs {{ $stats['critical_stock'] > 0 ? 'text-rose-700' : 'text-slate-500' }} mt-1">Item &le; batas minimum stok</p>
        </div>
    </div>

    <!-- Aktivitas Mutasi Terkini -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 flex items-center justify-between border-b border-slate-200">
            <div>
                <h2 class="text-base font-bold text-slate-900">Aktivitas Mutasi Terkini</h2>
                <p class="text-xs text-slate-500 mt-0.5">Riwayat barang masuk, pengeluaran ruangan, dan barang darurat</p>
            </div>
            <a href="{{ route('admin.laporan') }}" class="text-xs font-semibold text-emerald-700 hover:underline">
                Lihat semua &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-slate-600 border-b border-slate-200 uppercase text-xs font-semibold tracking-wider whitespace-nowrap bg-slate-50">
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Nama Barang</th>
                        <th class="py-3 px-4">Tipe</th>
                        <th class="py-3 px-4 text-right">Jumlah</th>
                        <th class="py-3 px-4">Unit / Tujuan</th>
                        <th class="py-3 px-4">Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentMovements as $m)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 whitespace-nowrap text-xs text-slate-500 font-mono">{{ $m->created_at->format('d/m H:i') }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900">{{ $m->item->name ?? '-' }}</td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if($m->type === 'in')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Masuk
                                    </span>
                                @elseif($m->type === 'out')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                        Keluar
                                    </span>
                                @elseif($m->type === 'walk_in')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                        Darurat
                                    </span>
                                @elseif($m->type === 'opname')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                        Opname
                                    </span>
                                @elseif($m->type === 'retur')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-teal-50 text-teal-700 border border-teal-200">
                                        Retur
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ ucfirst($m->type) }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right font-semibold whitespace-nowrap {{ in_array($m->type, ['in', 'retur']) ? 'text-emerald-700' : 'text-slate-800' }}">
                                {{ in_array($m->type, ['in', 'retur']) ? '+' : '-' }}{{ number_format($m->qty) }} {{ $m->item->unit_of_measure ?? 'pcs' }}
                            </td>
                            <td class="py-3 px-4 text-slate-700 font-medium">{{ $m->unit->name ?? 'Gudang Logistik' }}</td>
                            <td class="py-3 px-4 text-slate-500 text-xs whitespace-nowrap">{{ $m->createdBy->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-slate-400">
                                Belum ada aktivitas mutasi barang hari ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
