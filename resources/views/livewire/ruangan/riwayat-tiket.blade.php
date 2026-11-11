<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-8 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-900 tracking-tight">Riwayat Pengajuan Tiket</h2>
                <p class="text-xs text-slate-500 mt-0.5">Daftar semua permintaan barang yang pernah diajukan unit ini</p>
            </div>
            <a href="{{ route('ruangan.form', ['token' => $token]) }}"
                class="px-5 py-2.5 min-h-[44px] bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-bold shadow-md shadow-emerald-600/20 transition flex items-center gap-1.5 cursor-pointer">
                <span>+ Pengajuan Baru</span>
            </a>
        </div>

        <div class="mb-5">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nomor tiket atau nama pemohon..."
                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-base focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition">
        </div>

        <div class="divide-y divide-slate-100 border border-slate-200/90 rounded-2xl overflow-hidden">
            @forelse($requests as $req)
                <div class="p-4 sm:p-5 flex items-center justify-between gap-3 bg-white hover:bg-slate-50/70 transition">
                    <div>
                        <a href="{{ route('ruangan.tracking', ['token' => $token, 'ticketNo' => $req->ticket_no]) }}"
                            class="font-mono font-bold text-base text-emerald-700 hover:text-emerald-800 hover:underline">
                            {{ $req->ticket_no }}
                        </a>
                        <p class="text-sm font-medium text-slate-800 mt-0.5">{{ $req->requester_name }} &bull; <span class="text-slate-500">{{ $req->items->count() }} jenis barang</span></p>
                        <p class="text-xs text-slate-400 font-mono mt-0.5">{{ $req->created_at->format('d M Y H:i') }} WIB</p>
                    </div>
                    <div>
                        @if($req->status === 'diajukan')
                            <span class="px-3.5 py-1.5 rounded-xl text-xs font-bold uppercase bg-amber-50 text-amber-800 border border-amber-300">
                                Menunggu
                            </span>
                        @elseif($req->status === 'diproses')
                            <span class="px-3.5 py-1.5 rounded-xl text-xs font-bold uppercase bg-blue-50 text-blue-700 border border-blue-300 animate-pulse">
                                Diproses
                            </span>
                        @elseif($req->status === 'siap_diambil')
                            <span class="px-3.5 py-1.5 rounded-xl text-xs font-bold uppercase bg-emerald-100 text-emerald-800 border border-emerald-300">
                                Siap Diambil
                            </span>
                        @else
                            <span class="px-3.5 py-1.5 rounded-xl text-xs font-bold uppercase bg-slate-100 text-slate-700 border border-slate-300">
                                Selesai
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-12 text-center text-sm text-slate-400">
                    Belum ada riwayat pengajuan tiket.
                </div>
            @endforelse
        </div>

        <div class="mt-5">
            {{ $requests->links() }}
        </div>
    </div>
</div>