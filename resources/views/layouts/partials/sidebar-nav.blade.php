<div class="space-y-7">
    <!-- GROUP 1: OPERASIONAL & TRANSAKSI -->
    <div>
        <p class="px-4 text-xs font-bold text-slate-400 uppercase tracking-wider mb-2.5">Operasional & Transaksi</p>
        <div class="space-y-1.5">
            <!-- Dashboard Utama -->
            <a href="{{ route('admin.dashboard') }}" 
                class="flex items-center gap-3.5 px-4 py-3 min-h-[50px] rounded-xl font-semibold text-[15px] transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-950/40 font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard Utama</span>
            </a>

            <!-- Antrean Pesanan (Live Queue) -->
            <a href="{{ route('gudang.queue') }}" 
                class="flex items-center justify-between px-4 py-3 min-h-[50px] rounded-xl font-semibold text-[15px] transition {{ request()->routeIs('gudang.queue') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-950/40 font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <div class="flex items-center gap-3.5">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('gudang.queue') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    <span>Antrean Pesanan</span>
                </div>
                @if($pendingCount > 0)
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ request()->routeIs('gudang.queue') ? 'bg-white text-emerald-800 shadow-xs' : 'bg-amber-400 text-slate-950 font-black' }}">
                        {{ $pendingCount }}
                    </span>
                @endif
            </a>

            <!-- Form Barang Darurat (Walk-In / CITO) -->
            <a href="{{ route('gudang.walk-in') }}" 
                class="flex items-center gap-3.5 px-4 py-3 min-h-[50px] rounded-xl font-semibold text-[15px] transition {{ request()->routeIs('gudang.walk-in') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-950/40 font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('gudang.walk-in') ? 'text-white' : 'text-amber-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span>Barang Darurat (CITO)</span>
            </a>

            <!-- Retur Barang Ruangan -->
            <a href="{{ route('gudang.retur') }}" 
                class="flex items-center gap-3.5 px-4 py-3 min-h-[50px] rounded-xl font-semibold text-[15px] transition {{ request()->routeIs('gudang.retur') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-950/40 font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('gudang.retur') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                <span>Retur Barang Ruangan</span>
            </a>

            <!-- Logbook Serah Terima (Buku Ekspedisi Digital) -->
            <a href="{{ route('gudang.logbook') }}" 
                class="flex items-center gap-3.5 px-4 py-3 min-h-[50px] rounded-xl font-semibold text-[15px] transition {{ request()->routeIs('gudang.logbook') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-950/40 font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('gudang.logbook') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <span>Logbook Serah Terima</span>
            </a>
        </div>
    </div>

    <!-- GROUP 2: PENGELOLAAN BARANG & INVENTARIS -->
    <div>
        <p class="px-4 text-xs font-bold text-slate-400 uppercase tracking-wider mb-2.5">Manajemen Barang</p>
        <div class="space-y-1.5">
            <!-- Barang Masuk -->
            <a href="{{ route('admin.barang-masuk') }}" 
                class="flex items-center gap-3.5 px-4 py-3 min-h-[50px] rounded-xl font-semibold text-[15px] transition {{ request()->routeIs('admin.barang-masuk') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-950/40 font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.barang-masuk') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <span>Barang Masuk</span>
            </a>

            <!-- Stock Opname Fisik -->
            <a href="{{ route('admin.stock-opname') }}" 
                class="flex items-center gap-3.5 px-4 py-3 min-h-[50px] rounded-xl font-semibold text-[15px] transition {{ request()->routeIs('admin.stock-opname') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-950/40 font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.stock-opname') ? 'text-white' : 'text-blue-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                <span>Stock Opname Fisik</span>
            </a>

            <!-- Master Katalog & Kuota -->
            <a href="{{ route('admin.items') }}" 
                class="flex items-center gap-3.5 px-4 py-3 min-h-[50px] rounded-xl font-semibold text-[15px] transition {{ request()->routeIs('admin.items') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-950/40 font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.items') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                <span>Katalog Barang</span>
            </a>

            <!-- Master 31 Unit & QR Meja -->
            <a href="{{ route('admin.units') }}" 
                class="flex items-center gap-3.5 px-4 py-3 min-h-[50px] rounded-xl font-semibold text-[15px] transition {{ request()->routeIs('admin.units') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-950/40 font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.units') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <span>Daftar Unit & QR</span>
            </a>

            <!-- Aset Standar ASPAK -->
            <a href="{{ route('admin.aset-aspak') }}" 
                class="flex items-center gap-3.5 px-4 py-3 min-h-[50px] rounded-xl font-semibold text-[15px] transition {{ request()->routeIs('admin.aset-aspak') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-950/40 font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.aset-aspak') ? 'text-white' : 'text-blue-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Inventaris ASPAK</span>
            </a>
        </div>
    </div>

    <!-- GROUP 3: LAPORAN & AUDIT -->
    <div>
        <p class="px-4 text-xs font-bold text-slate-400 uppercase tracking-wider mb-2.5">Laporan & Audit</p>
        <div class="space-y-1.5">
            <!-- Laporan Mutasi -->
            <a href="{{ route('admin.laporan') }}" 
                class="flex items-center gap-3.5 px-4 py-3 min-h-[50px] rounded-xl font-semibold text-[15px] transition {{ request()->routeIs('admin.laporan') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-950/40 font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.laporan') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Laporan Mutasi</span>
            </a>
        </div>
    </div>

    <!-- GROUP 4: SISTEM & PENGATURAN -->
    <div>
        <p class="px-4 text-xs font-bold text-slate-400 uppercase tracking-wider mb-2.5">Sistem & Pengaturan</p>
        <div class="space-y-1.5">
            <!-- Template Pesan WhatsApp (wa.me) -->
            <a href="{{ route('admin.whatsapp') }}" 
                class="flex items-center gap-3.5 px-4 py-3 min-h-[50px] rounded-xl font-semibold text-[15px] transition {{ request()->routeIs('admin.whatsapp') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-950/40 font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.whatsapp') ? 'text-white' : 'text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <span>Template Pesan WA</span>
            </a>

            <!-- Manajemen Akun -->
            <a href="{{ route('admin.akun') }}" 
                class="flex items-center gap-3.5 px-4 py-3 min-h-[50px] rounded-xl font-semibold text-[15px] transition {{ request()->routeIs('admin.akun') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-950/40 font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.akun') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span>Manajemen Akun</span>
            </a>
        </div>
    </div>
</div>
