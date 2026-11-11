<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Master 31 Unit Ruangan & QR Meja</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola daftar unit ruangan dan cetak stiker QR Code meja untuk akses pengajuan zero-login.</p>
        </div>

        <button type="button" wire:click="openCreateModal"
            class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[46px] bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-bold shadow-md shadow-emerald-600/20 transition cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Unit Ruangan</span>
        </button>
    </div>

    <!-- Controls: Group Filter & Search -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-xs flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
        <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0 scrollbar-thin">
            <button wire:click="$set('groupFilter', '')"
                class="px-4 py-2.5 min-h-[44px] text-sm font-bold rounded-xl transition shrink-0 cursor-pointer {{ $groupFilter === '' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua Kelompok
            </button>
            <button wire:click="$set('groupFilter', 'medis')"
                class="px-4 py-2.5 min-h-[44px] text-sm font-bold rounded-xl transition shrink-0 cursor-pointer {{ $groupFilter === 'medis' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Medis & Rawat Inap (11)
            </button>
            <button wire:click="$set('groupFilter', 'penunjang')"
                class="px-4 py-2.5 min-h-[44px] text-sm font-bold rounded-xl transition shrink-0 cursor-pointer {{ $groupFilter === 'penunjang' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Penunjang Medis (9)
            </button>
            <button wire:click="$set('groupFilter', 'manajemen')"
                class="px-4 py-2.5 min-h-[44px] text-sm font-bold rounded-xl transition shrink-0 cursor-pointer {{ $groupFilter === 'manajemen' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Manajemen & Operasional (11)
            </button>
        </div>

        <div class="relative w-full md:w-80">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari unit ruangan..."
                class="w-full pl-10 pr-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition">
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
    </div>

    <!-- Units Table -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 uppercase text-xs font-bold tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Nama Unit</th>
                        <th class="py-3.5 px-4">Kelompok</th>
                        <th class="py-3.5 px-4">Total Pengajuan</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($units as $unit)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-4 px-4 font-bold text-slate-900 text-base">
                                {{ $unit->name }}
                            </td>
                            <td class="py-4 px-4">
                                @if($unit->group === 'medis')
                                    <span class="px-3 py-1 rounded-lg text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">Medis & Rawat Inap</span>
                                @elseif($unit->group === 'penunjang')
                                    <span class="px-3 py-1 rounded-lg text-xs font-bold bg-purple-100 text-purple-800 border border-purple-200">Penunjang Medis</span>
                                @else
                                    <span class="px-3 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-800 border border-slate-200">Manajemen</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-slate-700 font-semibold">
                                {{ $unit->requests_count }} tiket diajukan
                            </td>
                            <td class="py-4 px-4">
                                @if($unit->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-300">
                                        <span class="w-2 h-2 rounded-full bg-rose-600"></span> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button" wire:click="openQrModal({{ $unit->id }})"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 min-h-[36px] text-xs font-bold rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-300 transition cursor-pointer">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                        <span>QR Meja</span>
                                    </button>

                                    <button type="button" wire:click="openEditModal({{ $unit->id }})"
                                        class="p-2 text-slate-500 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition cursor-pointer" title="Edit Unit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-16 text-center text-sm text-slate-400">
                                Tidak ada data unit ruangan yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-slate-100">
            {{ $units->links() }}
        </div>
    </div>

    <!-- Create / Edit Unit Modal -->
    @if($showFormModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-lg w-full p-8 space-y-5">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <h3 class="text-lg font-bold text-slate-900">
                        {{ $editingUnitId ? 'Edit Unit Ruangan' : 'Tambah Unit Ruangan Baru' }}
                    </h3>
                    <button type="button" wire:click="closeFormModal" class="text-slate-400 hover:text-slate-700 text-2xl p-1 rounded-lg">✕</button>
                </div>

                <form wire:submit="save" class="space-y-4 text-sm">
                    <div>
                        <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Nama Unit *</label>
                        <input type="text" wire:model="name" placeholder="Contoh: Poli Mata, VK, ICU"
                            class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                        @error('name') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Kelompok Unit *</label>
                        <select wire:model="group"
                            class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm bg-white focus:border-emerald-500 outline-hidden">
                            <option value="medis">Medis & Rawat Inap</option>
                            <option value="penunjang">Penunjang Medis</option>
                            <option value="manajemen">Manajemen & Operasional</option>
                        </select>
                        @error('group') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center pt-2">
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" wire:model="is_active" class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                            <span class="text-slate-800 font-bold text-sm">Unit Aktif (dapat mengajukan barang)</span>
                        </label>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" wire:click="closeFormModal"
                            class="px-5 py-2.5 min-h-[48px] border border-slate-300 text-slate-700 rounded-xl hover:bg-slate-50 font-semibold text-sm transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-6 py-2.5 min-h-[48px] bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md shadow-emerald-600/20 text-sm transition">
                            Simpan Unit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- QR Meja Modal -->
    @if($showQrModal && $selectedUnit)
        @php
            $qrUrl = route('ruangan.form', ['token' => $selectedUnit->qr_token]);
            $qrImageUrl = route('admin.unit.qr', ['unit' => $selectedUnit->id]);
        @endphp
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-md w-full p-8 text-center space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="text-left">
                        <h3 class="text-lg font-bold text-slate-900">QR Code Stiker Meja</h3>
                        <p class="text-xs text-slate-500">{{ $selectedUnit->name }}</p>
                    </div>
                    <button type="button" wire:click="closeQrModal" class="text-slate-400 hover:text-slate-700 text-2xl p-1 rounded-lg">✕</button>
                </div>

                <!-- Printable Card Preview -->
                <div id="printable-qr" class="p-6 rounded-2xl border-2 border-dashed border-emerald-400 bg-emerald-50/40 flex flex-col items-center justify-center">
                    <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white font-black flex items-center justify-center text-base mb-2 shadow-xs">
                        M
                    </div>
                    <p class="text-sm font-black text-slate-900 uppercase tracking-wider">RS Muhammadiyah Mardhatillah</p>
                    <p class="text-xs text-slate-600 font-medium mb-4">Portal Pengajuan Logistik Unit</p>

                    <!-- QR Image -->
                    <div class="p-3 bg-white rounded-2xl shadow-sm border border-slate-200 mb-4">
                        <img src="{{ $qrImageUrl }}" alt="QR Code {{ $selectedUnit->name }}" class="w-48 h-48 object-contain">
                    </div>

                    <div class="px-4 py-1.5 rounded-full bg-emerald-600 text-white font-black text-sm shadow-xs">
                        Unit: {{ $selectedUnit->name }}
                    </div>
                    <p class="text-xs text-slate-500 mt-2 font-medium">Scan tanpa login langsung dari meja ruangan</p>
                </div>

                <!-- Link & Actions -->
                <div class="space-y-3 pt-2">
                    <a href="{{ $qrImageUrl }}" target="_blank" download="QR_RSMM_{{ Str::slug($selectedUnit->name) }}.svg"
                        class="w-full inline-flex items-center justify-center gap-2 py-3 px-5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm shadow-md shadow-emerald-600/20 transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Unduh Stiker Gambar QR</span>
                    </a>

                    <a href="{{ $qrUrl }}" target="_blank"
                        class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-5 border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold rounded-xl text-sm transition">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        <span>Uji Buka URL Form Ruangan</span>
                    </a>

                    <button type="button" wire:click="regenerateQrToken({{ $selectedUnit->id }})" wire:confirm="Yakin ingin membuat ulang token QR meja? Token lama tidak akan bisa diakses lagi."
                        class="text-xs text-rose-500 hover:text-rose-700 font-medium hover:underline pt-1 block mx-auto cursor-pointer">
                        Regenerasi Token QR Baru
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>