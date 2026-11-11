<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200/70">
        <div>
            <div class="flex items-center gap-3">
                <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300 uppercase tracking-wide">
                    PENGEMBALIAN BARANG RUANGAN
                </span>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">Pencatatan Retur Barang ke Gudang</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Penerimaan kembali barang berlebih, salah ambil tiket, atau kemasan rusak dari unit ruangan.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('gudang.logbook') }}" 
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-sm font-bold shadow-sm transition min-h-[46px] cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <span>Buku Ekspedisi Logbook</span>
            </a>
        </div>
    </div>

    <!-- Flash Notifications -->
    @if(session()->has('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-sm font-semibold flex items-center gap-2">
            <span>✓</span> {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- Form Input Retur -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md p-6 lg:p-7 space-y-5 lg:col-span-1">
            <div class="pb-3 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-900">Formulir Retur Barang</h2>
                <p class="text-xs text-slate-500 mt-0.5">Catat barang yang dikembalikan ruangan ke loket logistik</p>
            </div>

            <form wire:submit="submitRetur" class="space-y-4">
                <!-- Unit Ruangan -->
                <div>
                    <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                        Unit / Ruangan Asal <span class="text-rose-500">*</span>
                    </label>
                    <select wire:model="unit_id"
                        class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm bg-white font-medium focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                        @foreach($units as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                    @error('unit_id') <span class="text-xs text-rose-500 mt-1 block font-semibold">{{ $message }}</span> @enderror
                </div>

                <!-- Barang Yang Diretur -->
                <div>
                    <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                        Barang Logistik <span class="text-rose-500">*</span>
                    </label>
                    <select wire:model="item_id"
                        class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm bg-white font-medium focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                        @foreach($items as $it)
                            <option value="{{ $it->id }}">{{ $it->name }} (Stok Gudang: {{ $it->stock }} {{ $it->unit_of_measure }})</option>
                        @endforeach
                    </select>
                    @error('item_id') <span class="text-xs text-rose-500 mt-1 block font-semibold">{{ $message }}</span> @enderror
                </div>

                <!-- Jumlah Retur & Kondisi -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                            Jumlah *
                        </label>
                        <input type="number" min="1" wire:model="qty"
                            class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-base font-bold text-center focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                        @error('qty') <span class="text-xs text-rose-500 mt-1 block font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                            Kondisi Fisik *
                        </label>
                        <select wire:model="condition"
                            class="w-full px-3 py-3 min-h-[48px] rounded-xl border border-slate-300 text-xs font-bold bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            <option value="bagus">Bagus (Masuk Stok)</option>
                            <option value="rusak">Rusak (Afkir)</option>
                        </select>
                    </div>
                </div>

                <!-- Alasan Retur -->
                <div>
                    <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                        Alasan Pengembalian *
                    </label>
                    <select wire:model="reason"
                        class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm bg-white font-medium focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                        <option value="Kelebihan Permintaan Ruangan">Kelebihan Permintaan Ruangan</option>
                        <option value="Salah Input Barang pada Tiket">Salah Input Barang pada Tiket</option>
                        <option value="Kemasan Cacat / Rusak">Kemasan Cacat / Rusak</option>
                        <option value="Tindakan Medis Pasien Batal">Tindakan Medis Pasien Batal</option>
                        <option value="Barang Tidak Sesuai Spesifikasi">Barang Tidak Sesuai Spesifikasi</option>
                    </select>
                </div>

                <!-- Nama Petugas Pengembali -->
                <div>
                    <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Staf / Perawat Pengembali <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" wire:model="returner_name" placeholder="Contoh: Ns. Fatimah (Arafah 1)"
                        class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                    @error('returner_name') <span class="text-xs text-rose-500 mt-1 block font-semibold">{{ $message }}</span> @enderror
                </div>

                <!-- Catatan Tambahan -->
                <div>
                    <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                        Catatan Tambahan (Opsional)
                    </label>
                    <textarea wire:model="notes" rows="2" placeholder="Catatan kondisi spesifik barang..."
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden"></textarea>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full py-3.5 px-6 min-h-[50px] bg-emerald-700 hover:bg-emerald-800 active:bg-emerald-900 text-white font-bold rounded-xl shadow-md transition flex items-center justify-center gap-2 cursor-pointer text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    <span>Proses Retur Barang</span>
                </button>
            </form>
        </div>

        <!-- History Table of Returns -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md p-6 lg:p-7 space-y-4 lg:col-span-2">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Riwayat Pengembalian (Retur) Barang</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar barang yang telah dikembalikan ke logistik</p>
                </div>

                <div class="relative w-full sm:w-64">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama barang / ruangan..."
                        class="w-full pl-9 pr-4 py-2 min-h-[40px] rounded-xl border border-slate-300 text-xs focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            <div class="overflow-x-auto border border-slate-200 rounded-xl">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 text-xs uppercase font-bold tracking-wider whitespace-nowrap">
                        <tr>
                            <th class="py-3 px-4 font-bold">Waktu</th>
                            <th class="py-3 px-4 font-bold">Ruangan Asal</th>
                            <th class="py-3 px-4 font-bold">Nama Barang</th>
                            <th class="py-3 px-4 font-bold text-right">Jumlah</th>
                            <th class="py-3 px-4 font-bold">Keterangan / Alasan</th>
                            <th class="py-3 px-4 font-bold">Petugas Gudang</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($returns as $ret)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3.5 px-4 font-mono text-xs text-slate-500 whitespace-nowrap">{{ $ret->created_at->format('d/m/Y H:i') }}</td>
                                <td class="py-3.5 px-4 font-bold text-slate-800 whitespace-nowrap">{{ $ret->unit->name ?? '-' }}</td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">{{ $ret->item->name ?? '-' }}</td>
                                <td class="py-3.5 px-4 text-right font-black text-emerald-700 whitespace-nowrap">
                                    +{{ $ret->qty }} {{ $ret->item->unit_of_measure ?? 'pcs' }}
                                </td>
                                <td class="py-3.5 px-4 text-xs text-slate-600 max-w-xs truncate" title="{{ $ret->reference }}">
                                    {{ $ret->reference }}
                                </td>
                                <td class="py-3.5 px-4 text-xs text-slate-500 whitespace-nowrap">{{ $ret->createdBy->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-sm text-slate-400">
                                    Belum ada data barang retur yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $returns->links() }}
            </div>
        </div>
    </div>
</div>

