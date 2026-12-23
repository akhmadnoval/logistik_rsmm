<div class="space-y-6">
    <!-- Header Section -->
    <div class="pb-4 border-b border-slate-200">
        <h1 class="text-xl font-bold text-slate-900 tracking-tight">Kapasitas Stok per Unit</h1>
        <p class="text-sm text-slate-500 mt-0.5">Atur batas maksimal barang yang boleh diminta tiap unit (otomatis reset tiap minggu baru).</p>
    </div>

    <!-- Unit Selector & Filters -->
    <div class="bg-white p-5 rounded-xl border border-slate-200 space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-4">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Pilih Unit Ruangan</label>
                <select wire:model.live="selectedUnitId"
                    class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-sm font-semibold bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-hidden">
                    @foreach($units as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} (Jadwal: {{ $u->formattedScheduleDays() }})</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Filter Kategori</label>
                <select wire:model.live="categoryFilter"
                    class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-sm bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-hidden">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Cari Barang</label>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Nama barang..."
                    class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-sm focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-hidden">
            </div>

            <div class="md:col-span-2">
                <button type="button" wire:click="$toggle('onlyConfigured')"
                    class="w-full px-3 py-2.5 min-h-[44px] rounded-lg text-xs font-semibold border transition cursor-pointer {{ $onlyConfigured ? 'bg-blue-600 text-white border-blue-600' : 'bg-slate-50 text-slate-700 border-slate-300 hover:bg-slate-100' }}">
                    Sudah Diatur ({{ $configuredCount }})
                </button>
            </div>
        </div>

        @if($selectedUnit)
            <div class="p-3.5 rounded-lg bg-emerald-50/70 border border-emerald-200 text-xs text-emerald-900 flex flex-wrap items-center justify-between gap-2">
                <div>
                    Unit aktif: <strong>{{ $selectedUnit->name }}</strong> &bull;
                    Jadwal ambil: <strong>{{ $selectedUnit->formattedScheduleDays() }}</strong> &bull;
                    Barang dengan batas khusus: <strong>{{ $configuredCount }} item</strong>
                </div>
                <span class="text-emerald-800">Kosongkan angka jika barang tidak ingin dibatasi khusus untuk unit ini.</span>
            </div>
        @endif

        <!-- Pengaturan Tampil/Sembunyi Info Kapasitas ke Form Unit -->
        <div class="p-4 rounded-lg border border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <p class="text-sm font-semibold text-slate-900">Tampilkan Sisa Jatah / Kapasitas di Form Pengajuan Unit</p>
                <p class="text-xs text-slate-500 mt-0.5">
                    Jika aktif, staf ruangan bisa melihat info batas maksimal &amp; sisa minggu ini saat memilih barang. Aturan batas tetap berlaku meski info ini disembunyikan.
                </p>
            </div>
            <button type="button" wire:click="toggleShowQuotaToUnit"
                class="shrink-0 inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-semibold border transition cursor-pointer {{ $showQuotaToUnit ? 'bg-emerald-700 text-white border-emerald-700 hover:bg-emerald-800' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-100' }}">
                <span class="w-2 h-2 rounded-full {{ $showQuotaToUnit ? 'bg-emerald-200' : 'bg-slate-400' }}"></span>
                <span>{{ $showQuotaToUnit ? 'Ditampilkan ke Unit' : 'Disembunyikan dari Unit' }}</span>
            </button>
        </div>
    </div>

    <!-- Capacity Table -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 uppercase text-xs font-semibold tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Nama Barang</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4 text-right">Stok Gudang</th>
                        <th class="py-3 px-4 text-right">Terpakai Minggu Ini</th>
                        <th class="py-3 px-4 w-40">Batas Maksimal</th>
                        <th class="py-3 px-4 w-48">Periode Reset</th>
                        <th class="py-3 px-4 text-center">Info ke Unit</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $item)
                        @php
                            $usedQty = $usedThisWeek[$item->id] ?? 0;
                            $currentMax = $maxQtyInputs[$item->id] ?? '';
                            $globalQuota = $globalQuotas[$item->id] ?? null;
                            $isShownToUnit = array_key_exists($item->id, $showToUnitInputs) ? (bool) $showToUnitInputs[$item->id] : true;
                        @endphp
                        <tr wire:key="kap-row-{{ $selectedUnitId }}-{{ $item->id }}" class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4">
                                <span class="font-semibold text-slate-900 block">{{ $item->name }}</span>
                                @if($globalQuota && $currentMax === '')
                                    <span class="text-[11px] text-slate-500">
                                        Default global: {{ $globalQuota->max_qty }} {{ $item->unit_of_measure }} / {{ $globalQuota->period === 'per_week' ? 'minggu' : 'pengajuan' }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600">{{ $item->category->name ?? '-' }}</td>
                            <td class="py-3 px-4 text-right font-semibold text-slate-700 whitespace-nowrap">
                                {{ $item->stock }} {{ $item->unit_of_measure }}
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                @if($usedQty > 0)
                                    <span class="px-2 py-0.5 rounded-md text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                        {{ $usedQty }} {{ $item->unit_of_measure }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">0 {{ $item->unit_of_measure }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-1.5">
                                    <input type="number" min="0"
                                        wire:model="maxQtyInputs.{{ $item->id }}"
                                        placeholder="Tanpa batas"
                                        class="w-24 px-2.5 py-1.5 rounded-lg border border-slate-300 text-sm font-semibold text-center focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-hidden">
                                    <span class="text-xs text-slate-500">{{ $item->unit_of_measure }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <select wire:model="periodInputs.{{ $item->id }}"
                                    class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs font-medium bg-white focus:border-emerald-600 outline-hidden">
                                    <option value="per_week">Per Minggu (Reset Mingguan)</option>
                                    <option value="per_request">Per Sekali Pengajuan</option>
                                </select>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <button type="button" wire:click="toggleItemVisibility({{ $item->id }})"
                                    class="px-2.5 py-1 rounded-md text-xs font-semibold border transition cursor-pointer {{ $isShownToUnit ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 border-slate-300 hover:bg-slate-200' }}">
                                    {{ $isShownToUnit ? 'Tampil' : 'Sembunyi' }}
                                </button>
                            </td>
                            <td class="py-3 px-4 text-right">
                                @if($currentMax !== '')
                                    <button type="button" wire:click="clearItemQuota({{ $item->id }})"
                                        class="px-2.5 py-1 rounded-md text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition cursor-pointer">
                                        Hapus Batas
                                    </button>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-sm text-slate-400">
                                Tidak ada barang yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                {{ $items->links() }}
            </div>
            <div class="flex items-center gap-3">
                @if(session('success'))
                    <span class="text-xs font-semibold text-emerald-700">{{ session('success') }}</span>
                @endif
                <button type="button" wire:click="saveUnitCapacities" wire:loading.attr="disabled"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 disabled:opacity-50 text-white rounded-lg text-sm font-semibold transition cursor-pointer">
                    <span wire:loading.remove wire:target="saveUnitCapacities">Simpan Perubahan Kapasitas</span>
                    <span wire:loading wire:target="saveUnitCapacities">Menyimpan...</span>
                </button>
            </div>
        </div>
    </div>
</div>
