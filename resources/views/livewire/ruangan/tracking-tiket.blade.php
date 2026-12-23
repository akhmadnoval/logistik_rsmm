<div class="space-y-6" wire:poll.5s>
    <!-- Status Waiting & Notification Card -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-5">
        <!-- Ticket No & Status -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-slate-100 pb-5 gap-3">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">NOMOR TIKET</span>
                <h2 class="text-2xl font-black text-slate-900 font-mono tracking-tight">{{ $request->ticket_no }}</h2>
                <span class="text-sm text-slate-600 font-bold">{{ $request->unit->name ?? 'Unit' }}</span>
            </div>
            <div>
                @if($request->status === 'diajukan')
                    <span class="px-4 py-2 rounded-xl text-sm font-bold bg-amber-50 text-amber-800 border border-amber-300 inline-block">
                        Menunggu Diproses
                    </span>
                @elseif($request->status === 'diproses')
                    <span class="px-3.5 py-1.5 rounded-lg text-sm font-semibold bg-blue-50 text-blue-700 border border-blue-200 inline-block">
                        Sedang Disiapkan
                    </span>
                @elseif($request->status === 'siap_diambil')
                    <span class="px-4 py-2 rounded-xl text-sm font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 inline-block shadow-xs">
                        Siap Diambil
                    </span>
                @elseif($request->status === 'selesai')
                    <span class="px-4 py-2 rounded-xl text-sm font-bold bg-slate-100 text-slate-700 border border-slate-300 inline-block">
                        Selesai Diterima
                    </span>
                @endif
            </div>
        </div>

        <!-- Waiting Notice Banner -->
        @if($request->status === 'diajukan' || $request->status === 'diproses')
            <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-sm space-y-2">
                <div class="flex items-center gap-2.5 font-black text-amber-800 text-base">
                    <svg class="w-5 h-5 shrink-0 text-amber-600 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                    <span>Pesanan Sedang Diproses Petugas Gudang</span>
                </div>
                <p class="text-amber-700 leading-relaxed">
                    Mohon tunggu sejenak. Petugas gudang logistik sedang menyiapkan barang pesanan Anda sesuai urutan antrean.
                    @if($request->requester_phone)
                        Notifikasi akan dikabarkan via <strong>WhatsApp ke {{ $request->requester_phone }}</strong> setelah barang selesai disiapkan dan siap diambil.
                    @else
                        Halaman ini akan otomatis terbarui secara langsung saat barang siap diambil.
                    @endif
                </p>
            </div>
        @elseif($request->status === 'siap_diambil')
            <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-sm space-y-2">
                <div class="flex items-center gap-2.5 font-black text-emerald-800 text-base">
                    <span>Barang Sudah Siap Diambil!</span>
                </div>
                <p class="text-emerald-700 leading-relaxed">
                    Pesanan Anda telah selesai disiapkan oleh petugas gudang. Silakan menuju ke <strong>Loket Gudang Logistik RS Muhammadiyah Mardhatillah</strong> untuk pengambilan dan serah terima barang.
                </p>
            </div>
        @endif

        <!-- Requester Info -->
        <div class="grid grid-cols-2 gap-4 text-sm bg-slate-50 p-4 rounded-xl border border-slate-200/80">
            <div>
                <span class="text-xs uppercase font-bold text-slate-400 block mb-1">Nama Pemohon</span>
                <p class="font-black text-slate-900 text-base">{{ $request->requester_name }}</p>
            </div>
            <div>
                <span class="text-xs uppercase font-bold text-slate-400 block mb-1">No. WhatsApp</span>
                <p class="font-bold text-slate-800">{{ $request->requester_phone ?: '-' }}</p>
            </div>
            <div>
                <span class="text-xs uppercase font-bold text-slate-400 block mb-1">Waktu Pengajuan</span>
                <p class="font-semibold text-slate-700 font-mono">{{ $request->created_at->format('d/m/Y H:i') }} WIB</p>
            </div>
            <div>
                <span class="text-xs uppercase font-bold text-slate-400 block mb-1">Target Penyiapan</span>
                <p class="font-black text-emerald-700">&plusmn; 10 Menit</p>
            </div>
        </div>

        <!-- Line Items -->
        <div>
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-3">Daftar Barang Diminta</h3>
            <div class="rounded-xl border border-slate-200 overflow-hidden divide-y divide-slate-100 text-sm">
                @foreach($request->items as $item)
                    <div class="p-4 flex items-center justify-between bg-white hover:bg-slate-50/50">
                        <div>
                            <div class="flex items-center gap-2">
                                <p class="font-bold text-slate-900 text-base">{{ $item->displayName() }}</p>
                                @if($item->isCustom())
                                    <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded bg-amber-100 text-amber-800 border border-amber-300">Non-Katalog</span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500">{{ $item->displayCategory() }}</p>
                        </div>
                        <div class="text-right">
                            <span class="text-sm font-black bg-slate-100 px-3 py-1.5 rounded-lg text-slate-900">
                                {{ $item->qty }} {{ $item->displayUnit() }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="pt-3">
            <a href="{{ route('ruangan.form', ['token' => $token]) }}"
                class="block w-full py-3.5 px-4 text-center rounded-xl border border-slate-300 text-sm font-bold text-slate-700 hover:bg-slate-50 transition">
                &larr; Buat Pengajuan Baru
            </a>
        </div>
    </div>
</div>