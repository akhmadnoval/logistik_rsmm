<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Inventaris Aset (ASPAK)</h1>
            <p class="text-sm text-slate-500 mt-0.5">Pencatatan alat medis &amp; barang pinjaman berdasarkan 9 parameter ASPAK Kemenkes.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" wire:click="downloadTemplate"
                class="inline-flex items-center gap-2 px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-300 rounded-lg text-sm font-semibold transition cursor-pointer">
                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Template CSV</span>
            </button>

            <button type="button" wire:click="openImportModal"
                class="inline-flex items-center gap-2 px-3.5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                <span>Import CSV</span>
            </button>

            <button type="button" wire:click="openCreateModal"
                class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg text-sm font-semibold transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Aset</span>
            </button>
        </div>
    </div>

    <!-- Filter & Search Controls -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-xs flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <select wire:model.live="yearFilter"
                class="px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-sm bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                <option value="">Semua Tahun Pengadaan</option>
                @foreach($years as $year)
                    <option value="{{ $year }}">{{ $year }}</option>
                @endforeach
            </select>
        </div>

        <div class="relative w-full md:w-80">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama alat, no inv, SN, izin edar..."
                class="w-full pl-10 pr-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition">
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
    </div>

    <!-- ASPAK Table -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 uppercase text-xs font-bold tracking-wider whitespace-nowrap">
                    <tr>
                        <th class="py-3.5 px-4 text-center w-14">No</th>
                        <th class="py-3.5 px-4">Nama Alat / Aset</th>
                        <th class="py-3.5 px-4">No. Inventaris</th>
                        <th class="py-3.5 px-4">No. Seri (SN)</th>
                        <th class="py-3.5 px-4">Merk / Model</th>
                        <th class="py-3.5 px-4 text-center">Tahun</th>
                        <th class="py-3.5 px-4">Distributor</th>
                        <th class="py-3.5 px-4">Izin Edar Kemenkes</th>
                        <th class="py-3.5 px-4">Status Pinjam</th>
                        <th class="py-3.5 px-4">Kondisi</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($assets as $asset)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-4 px-4 text-center font-bold text-slate-400">{{ $asset->seq_no }}</td>
                            <td class="py-4 px-4 font-bold text-slate-900 text-base">{{ $asset->name }}</td>
                            <td class="py-4 px-4 font-mono text-slate-700 font-semibold text-xs">{{ $asset->inventory_no }}</td>
                            <td class="py-4 px-4 font-mono text-xs text-slate-500">{{ $asset->serial_no ?: '-' }}</td>
                            <td class="py-4 px-4 text-slate-800 font-medium">
                                {{ $asset->brand ?: '-' }}
                                @if($asset->model)
                                    <span class="text-slate-400 text-xs block font-normal">{{ $asset->model }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center text-slate-700 font-semibold">{{ $asset->procurement_year ?: '-' }}</td>
                            <td class="py-4 px-4 text-slate-700 font-medium">{{ $asset->vendor ?: '-' }}</td>
                            <td class="py-4 px-4">
                                @if($asset->kemenkes_permit_no)
                                    <span class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-emerald-50 text-emerald-800 border border-emerald-300">
                                        {{ $asset->kemenkes_permit_no }}
                                    </span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if(($asset->loan_status ?? 'tersedia') === 'dipinjam')
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                        Dipinjam: {{ $asset->borrowedByUnit->name ?? 'Unit' }}
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        Tersedia
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <select wire:change="updateCondition({{ $asset->id }}, $event.target.value)"
                                    class="px-2.5 py-1.5 rounded-lg text-xs font-bold border outline-hidden cursor-pointer {{ ($asset->condition ?? 'baik') === 'rusak' ? 'bg-rose-50 text-rose-800 border-rose-300' : (($asset->condition ?? 'baik') === 'perbaikan' ? 'bg-amber-50 text-amber-800 border-amber-300' : 'bg-emerald-50 text-emerald-800 border-emerald-200') }}">
                                    <option value="baik" {{ ($asset->condition ?? 'baik') === 'baik' ? 'selected' : '' }}>Baik</option>
                                    <option value="perbaikan" {{ ($asset->condition ?? 'baik') === 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                                    <option value="rusak" {{ ($asset->condition ?? 'baik') === 'rusak' ? 'selected' : '' }}>Rusak</option>
                                </select>
                            </td>
                            <td class="py-4 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button" wire:click="openEditModal({{ $asset->id }})"
                                        class="p-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition" title="Edit Aset">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>
                                    <button type="button" wire:click="deleteAsset({{ $asset->id }})" wire:confirm="Yakin ingin menghapus aset ini?"
                                        class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-xl transition" title="Hapus Aset">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="py-16 text-center text-sm text-slate-400">
                                Belum ada data aset inventaris ASPAK yang tersimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-slate-100">
            {{ $assets->links() }}
        </div>
    </div>

    <!-- Create / Edit ASPAK Modal -->
    @if($showFormModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-2xl w-full p-8 space-y-6 my-8">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">
                            {{ $editingAssetId ? 'Edit Data Aset ASPAK' : 'Input Aset Baru Standar ASPAK' }}
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">9 Parameter Inventaris Standar Kemenkes RI</p>
                    </div>
                    <button type="button" wire:click="closeFormModal" class="text-slate-400 hover:text-slate-700 text-2xl p-1 rounded-lg">✕</button>
                </div>

                <form wire:submit="save" class="space-y-4 text-sm">
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">1. No. Urut *</label>
                            <input type="number" min="1" wire:model="seq_no"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            @error('seq_no') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-span-2">
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">2. Nama Alat / Aset *</label>
                            <input type="text" wire:model="name" placeholder="Contoh: USG 4D Mindray DC-30"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            @error('name') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">3. No. Inventaris RS *</label>
                            <input type="text" wire:model="inventory_no" placeholder="INV-ASPAK-2026-0001"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden font-mono">
                            @error('inventory_no') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">4. Nomor Seri (SN Pabrik)</label>
                            <input type="text" wire:model="serial_no" placeholder="Contoh: SN-MD-883921"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden font-mono">
                            @error('serial_no') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">5. Merk</label>
                            <input type="text" wire:model="brand" placeholder="Mindray / GE / Philips"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            @error('brand') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">6. Tipe / Model</label>
                            <input type="text" wire:model="model" placeholder="DC-30 Pro"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            @error('model') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">7. Th. Pengadaan</label>
                            <input type="number" min="1990" max="2099" wire:model="procurement_year" placeholder="{{ date('Y') }}"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            @error('procurement_year') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">8. Distributor Rekanan</label>
                            <input type="text" wire:model="vendor" placeholder="PT. Medika Solusindo"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                            @error('vendor') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">9. Izin Edar Kemenkes (AKL/AKD)</label>
                            <input type="text" wire:model="kemenkes_permit_no" placeholder="KEMENKES RI AKL 21102..."
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden font-mono">
                            @error('kemenkes_permit_no') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Kondisi Fisik Alat</label>
                        <select wire:model="condition"
                            class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm bg-white font-semibold focus:border-emerald-500 outline-hidden">
                            <option value="baik">Baik (Siap Dipinjam / Pakai)</option>
                            <option value="perbaikan">Dalam Perbaikan</option>
                            <option value="rusak">Rusak</option>
                        </select>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" wire:click="closeFormModal"
                            class="px-5 py-2.5 min-h-[48px] border border-slate-300 text-slate-700 rounded-xl hover:bg-slate-50 font-semibold text-sm transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-6 py-2.5 min-h-[48px] bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md shadow-emerald-600/20 text-sm transition">
                            Simpan Data ASPAK
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Import CSV Aset ASPAK Modal -->
    @if($showImportModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg overflow-hidden">
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900 text-lg">Import CSV Inventaris ASPAK RS</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Unggah daftar alat medis & pinjaman asli rumah sakit (.csv)</p>
                    </div>
                    <button type="button" wire:click="closeImportModal" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="importCsv" class="p-6 space-y-5">
                    <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-xs text-blue-800 space-y-1.5">
                        <p class="font-bold">Format Kolom CSV ASPAK:</p>
                        <p class="font-mono text-[11px] bg-white/80 px-2 py-1 rounded border border-blue-100">no_urut, nama_alat, no_inventaris, no_seri, merk, model, tahun_pengadaan, distributor, izin_edar_kemenkes, kondisi</p>
                        <p>Data dicocokkan berdasarkan <strong>no_inventaris</strong>. Alat yang cocok akan diperbarui tanpa mengganggu status peminjaman aktif.</p>
                    </div>

                    <div>
                        <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Pilih File CSV</label>
                        <input type="file" wire:model="csvFile" accept=".csv,.txt"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <div wire:loading wire:target="csvFile" class="text-xs text-blue-600 mt-1.5 font-semibold">Mengunggah file CSV...</div>
                        @error('csvFile') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                    </div>

                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-amber-200 bg-amber-50/70 cursor-pointer">
                        <input type="checkbox" wire:model="replaceExisting" class="mt-0.5 rounded border-amber-400 text-amber-600 focus:ring-amber-500">
                        <span class="text-xs text-amber-900">
                            <span class="font-bold block">Ganti seluruh data aset sebelumnya</span>
                            Aset lama yang tidak tercantum di CSV akan dihapus otomatis (aset yang sedang dipinjam tidak ikut terhapus).
                        </span>
                    </label>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" wire:click="closeImportModal"
                            class="px-5 py-2.5 min-h-[46px] border border-slate-300 text-slate-700 rounded-xl hover:bg-slate-50 font-semibold text-sm transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="importCsv,csvFile"
                            class="px-6 py-2.5 min-h-[46px] bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white font-bold rounded-xl shadow-md shadow-blue-600/20 text-sm transition cursor-pointer">
                            Import Data Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
