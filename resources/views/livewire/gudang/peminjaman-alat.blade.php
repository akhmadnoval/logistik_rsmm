<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200/70">
        <div>
            <div class="flex items-center gap-3">
                <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200 uppercase tracking-wide">
                    SIRKULASI INVENTARIS ALAT
                </span>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">Peminjaman &amp; Pengembalian Alat</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Persetujuan pinjam alat medis oleh unit ruangan serta pencatatan kondisi alat saat dikembalikan.</p>
        </div>

        <a href="{{ route('admin.aset-aspak') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[46px] bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-sm font-bold shadow-xs transition">
            <span>Lihat Master Aset ASPAK</span>
        </a>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <button type="button" wire:click="$set('statusFilter', 'diajukan')"
            class="p-5 rounded-2xl border text-left transition shadow-sm cursor-pointer {{ $statusFilter === 'diajukan' ? 'bg-amber-500 text-white border-amber-600' : 'bg-white border-slate-200 hover:bg-amber-50/40' }}">
            <span class="text-xs font-bold uppercase tracking-wider {{ $statusFilter === 'diajukan' ? 'text-amber-100' : 'text-amber-700' }}">Menunggu Persetujuan</span>
            <span class="text-3xl font-black block mt-1.5">{{ $counts['diajukan'] }}</span>
        </button>

        <button type="button" wire:click="$set('statusFilter', 'dipinjam')"
            class="p-5 rounded-2xl border text-left transition shadow-sm cursor-pointer {{ $statusFilter === 'dipinjam' ? 'bg-blue-600 text-white border-blue-700' : 'bg-white border-slate-200 hover:bg-blue-50/40' }}">
            <span class="text-xs font-bold uppercase tracking-wider {{ $statusFilter === 'dipinjam' ? 'text-blue-100' : 'text-blue-700' }}">Sedang Dipinjam Unit</span>
            <span class="text-3xl font-black block mt-1.5">{{ $counts['dipinjam'] }}</span>
        </button>

        <button type="button" wire:click="$set('statusFilter', 'dikembalikan')"
            class="p-5 rounded-2xl border text-left transition shadow-sm cursor-pointer {{ $statusFilter === 'dikembalikan' ? 'bg-emerald-600 text-white border-emerald-700' : 'bg-white border-slate-200 hover:bg-emerald-50/40' }}">
            <span class="text-xs font-bold uppercase tracking-wider {{ $statusFilter === 'dikembalikan' ? 'text-emerald-100' : 'text-emerald-700' }}">Sudah Dikembalikan</span>
            <span class="text-3xl font-black block mt-1.5">{{ $counts['dikembalikan'] }}</span>
        </button>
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

    <!-- Filters & Search -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-xs flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
        <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0">
            @foreach(['semua' => 'Semua', 'diajukan' => 'Menunggu', 'dipinjam' => 'Dipinjam', 'dikembalikan' => 'Dikembalikan', 'ditolak' => 'Ditolak'] as $key => $label)
                <button type="button" wire:click="$set('statusFilter', '{{ $key }}')"
                    class="px-4 py-2.5 min-h-[44px] rounded-xl text-sm font-bold transition shrink-0 cursor-pointer {{ $statusFilter === $key ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <div class="relative w-full md:w-80">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari no. pinjam, alat, unit, peminjam..."
                class="w-full pl-10 pr-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 outline-hidden">
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
    </div>

    <!-- Loans Table -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 uppercase text-xs font-bold tracking-wider whitespace-nowrap">
                    <tr>
                        <th class="py-3.5 px-4">No. Pinjam</th>
                        <th class="py-3.5 px-4">Nama Alat &amp; No. Inv</th>
                        <th class="py-3.5 px-4">Unit Peminjam</th>
                        <th class="py-3.5 px-4">Peminjam &amp; Keperluan</th>
                        <th class="py-3.5 px-4">Target Kembali</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($loans as $loan)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-4 px-4 font-mono text-xs font-bold text-slate-800 whitespace-nowrap">
                                {{ $loan->loan_no }}
                                <span class="block text-[11px] text-slate-400 font-normal mt-0.5">{{ $loan->requested_at->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-bold text-slate-900 text-base">{{ $loan->asset->name ?? '-' }}</p>
                                <p class="text-xs font-mono text-slate-500">{{ $loan->asset->inventory_no ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap">
                                {{ $loan->unit->name ?? '-' }}
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-semibold text-slate-900">{{ $loan->borrower_name }}</p>
                                <p class="text-xs text-slate-500 max-w-xs truncate" title="{{ $loan->purpose }}">{{ $loan->purpose }}</p>
                            </td>
                            <td class="py-4 px-4 font-mono text-xs text-slate-700 whitespace-nowrap">
                                {{ $loan->due_return_at ? $loan->due_return_at->format('d/m/Y') : '-' }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if($loan->status === 'diajukan')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">Menunggu</span>
                                @elseif($loan->status === 'dipinjam')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-300">Dipinjam</span>
                                @elseif($loan->status === 'dikembalikan')
                                    <div>
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">Dikembalikan</span>
                                        <span class="block text-[11px] font-semibold mt-1 {{ ($loan->condition_on_return ?? 'baik') === 'baik' ? 'text-emerald-700' : 'text-rose-700' }}">
                                            Kondisi: {{ ucfirst($loan->condition_on_return ?? 'baik') }}
                                        </span>
                                    </div>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-300">Ditolak</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right whitespace-nowrap">
                                @if($loan->status === 'diajukan')
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button" wire:click="approveLoan({{ $loan->id }})"
                                            class="px-3.5 py-2 min-h-[40px] bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-xs transition cursor-pointer">
                                            Setujui Pinjam
                                        </button>
                                        <button type="button" wire:click="rejectLoan({{ $loan->id }})"
                                            class="px-3.5 py-2 min-h-[40px] bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-xl text-xs font-bold transition cursor-pointer">
                                            Tolak
                                        </button>
                                    </div>
                                @elseif($loan->status === 'dipinjam')
                                    <button type="button" wire:click="openReturnModal({{ $loan->id }})"
                                        class="px-4 py-2 min-h-[40px] bg-slate-900 hover:bg-black text-white rounded-xl text-xs font-bold shadow-xs transition cursor-pointer">
                                        Catat Pengembalian
                                    </button>
                                @else
                                    <span class="text-xs text-slate-400">Selesai ({{ $loan->handler->name ?? '-' }})</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-16 text-center text-sm text-slate-400">
                                Belum ada pengajuan atau catatan peminjaman alat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-slate-100">
            {{ $loans->links() }}
        </div>
    </div>

    <!-- Modal Pengembalian Alat -->
    @if($showReturnModal && $returningLoan)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-md w-full p-6 sm:p-8 space-y-5">
                <div class="flex items-start justify-between pb-4 border-b border-slate-100">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-200">
                            Konfirmasi Pengembalian Alat
                        </span>
                        <h3 class="text-lg font-black text-slate-900 mt-2">{{ $returningLoan->asset->name ?? '-' }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Dipinjam oleh: <strong>{{ $returningLoan->unit->name ?? '-' }}</strong> ({{ $returningLoan->borrower_name }})</p>
                    </div>
                    <button type="button" wire:click="closeReturnModal" class="text-slate-400 hover:text-slate-700 text-2xl p-1">✕</button>
                </div>

                <form wire:submit="completeReturn" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Kondisi Alat Saat Dikembalikan *
                        </label>
                        <select wire:model="condition_on_return"
                            class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm bg-white font-bold focus:border-emerald-500 outline-hidden">
                            <option value="baik">Baik (Siap Dipinjam Kembali)</option>
                            <option value="perbaikan">Perlu Perbaikan / Kalibrasi</option>
                            <option value="rusak">Rusak (Tidak Layak Pakai)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Catatan Kondisi (Opsional)
                        </label>
                        <textarea wire:model="return_notes" rows="2" placeholder="Kelengkapan kabel, sensor, atau catatan kerusakan..."
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-emerald-500 outline-hidden"></textarea>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" wire:click="closeReturnModal"
                            class="px-5 py-2.5 min-h-[46px] rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-6 py-2.5 min-h-[46px] rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold shadow-md cursor-pointer">
                            Simpan Pengembalian
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
