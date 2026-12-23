<div class="space-y-6">
    <!-- Main Card -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-8 shadow-sm">
        <div class="mb-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-bold text-slate-900 tracking-tight">Form Pengajuan Unit Ruangan</h2>
                    <p class="text-sm text-slate-500 mt-1">Unit: <strong class="text-emerald-700 font-bold">{{ $unit->name }}</strong> &bull; Pilih permintaan barang (katalog/non-katalog) atau peminjaman alat.</p>
                </div>
                @if($isRoutineDay)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold">
                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                        Jadwal Rutin Buka ({{ $todayName }})
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        Di Luar Jadwal Unit ({{ $todayName }})
                    </span>
                @endif
            </div>

            <!-- Mode Switcher: Permintaan Barang vs Peminjaman Alat -->
            <div class="grid grid-cols-2 gap-2 p-1.5 rounded-xl bg-slate-100 border border-slate-200/80 mt-5">
                <button type="button" wire:click="setRequestMode('barang')"
                    class="py-3 px-4 min-h-[46px] rounded-lg text-sm font-bold transition cursor-pointer {{ $requestMode === 'barang' ? 'bg-white text-emerald-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    📦 Permintaan Barang
                </button>
                <button type="button" wire:click="setRequestMode('pinjam_alat')"
                    class="py-3 px-4 min-h-[46px] rounded-lg text-sm font-bold transition cursor-pointer {{ $requestMode === 'pinjam_alat' ? 'bg-white text-emerald-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    🩺 Peminjaman Alat
                </button>
            </div>

            @if($requestMode === 'barang' && !$isRoutineDay)
                <div class="mt-4 p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 text-sm">
                    <strong class="font-bold block">Hari Ini Di Luar Jadwal Rutin Unit {{ $unit->name }}</strong>
                    <p class="text-xs text-amber-800 mt-1">
                        Jadwal pengajuan rutin untuk unit Anda adalah setiap hari <strong>{{ $unit->formattedScheduleDays() }}</strong>.
                        Jika ada kebutuhan <strong>barang mendesak / barang darurat</strong>, silakan langsung datang ke <strong>Gudang Logistik</strong>.
                    </p>
                </div>
            @endif
        </div>

        @if(session()->has('loan_success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-sm space-y-1.5">
                <p class="font-bold">✓ {{ session('loan_success') }}</p>
                <a href="{{ route('ruangan.stok-alat', ['token' => $token]) }}" class="inline-block text-xs font-bold text-emerald-700 underline">
                    Lihat Status Peminjaman Alat Unit &rarr;
                </a>
            </div>
        @endif

        @if($requestMode === 'barang')
            <form wire:submit="submit" class="space-y-6">
                <!-- Requester Identity -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-5 rounded-xl bg-slate-50 border border-slate-200">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Nama Pemohon *</label>
                        <input type="text" wire:model="requester_name" placeholder="Nama perawat / staf ruangan"
                            class="w-full px-4 py-3 min-h-[48px] rounded-lg border border-slate-300 text-sm bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-hidden transition">
                        @error('requester_name') <span class="text-xs text-rose-600 mt-1.5 block font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">No. WhatsApp Pemohon *</label>
                        <input type="tel" wire:model="requester_phone" placeholder="Contoh: 081234567890" required
                            class="w-full px-4 py-3 min-h-[48px] rounded-lg border border-slate-300 text-sm bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-hidden transition">
                        <span class="text-xs text-slate-500 mt-1 block">Otomatis terisi dari pengajuan terakhir unit (bisa diubah jika berbeda)</span>
                        @error('requester_phone') <span class="text-xs text-rose-600 mt-1.5 block font-semibold">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Peringatan Barang Mendesak / Darurat -->
                <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-200 text-xs text-blue-900">
                    <span class="font-bold">Butuh Barang Mendesak / Darurat?</span>
                    Pengambilan barang mendadak atau di luar jadwal rutin unit dilayani langsung di loket <strong>Gudang Logistik</strong> (dicatat oleh petugas gudang sebagai Barang Darurat).
                </div>

                <!-- Item List Section -->
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-800">Daftar Barang Diminta ({{ count($cart) }})</h3>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" wire:click="openItemPicker('custom')"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 min-h-[46px] bg-white hover:bg-amber-50 text-amber-800 border-2 border-amber-400 text-xs sm:text-sm font-bold rounded-xl transition cursor-pointer">
                                <span>+ Barang Tidak Ada di Katalog</span>
                            </button>
                            <button type="button" wire:click="openItemPicker('catalog')"
                                class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[46px] bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl shadow-md shadow-emerald-600/20 transition cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                <span>Pilih Barang</span>
                            </button>
                        </div>
                    </div>

                    @error('cart')
                        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm font-semibold text-rose-700">
                            {{ $message }}
                        </div>
                    @enderror

                    <!-- Clean Neat List -->
                    @if(empty($cart))
                        <div class="p-10 rounded-2xl border-2 border-dashed border-slate-200 text-center bg-slate-50/50">
                            <div class="w-14 h-14 rounded-2xl bg-white shadow-xs text-slate-400 flex items-center justify-center mx-auto mb-3 text-2xl border border-slate-200">
                                📦
                            </div>
                            <p class="text-sm font-bold text-slate-800">Belum Ada Barang yang Dipilih</p>
                            <p class="text-xs text-slate-500 mt-1 mb-4">Pilih barang dari katalog yang tersedia atau ajukan barang baru yang belum terdaftar.</p>
                            <div class="flex flex-wrap items-center justify-center gap-2">
                                <button type="button" wire:click="openItemPicker('catalog')"
                                    class="px-5 py-2.5 min-h-[44px] text-sm font-bold rounded-xl border-2 border-emerald-600 text-emerald-700 hover:bg-emerald-50 transition cursor-pointer">
                                    + Pilih dari Katalog
                                </button>
                                <button type="button" wire:click="openItemPicker('custom')"
                                    class="px-5 py-2.5 min-h-[44px] text-sm font-bold rounded-xl border-2 border-amber-400 text-amber-800 hover:bg-amber-50 transition cursor-pointer">
                                    + Request Non-Katalog
                                </button>
                            </div>
                        </div>
                    @else
                        <div class="border border-slate-200/90 rounded-2xl overflow-hidden divide-y divide-slate-100 shadow-xs">
                            @foreach($cart as $index => $row)
                                <div wire:key="cart-row-{{ $index }}-{{ $row['item_id'] ?? md5($row['item_name']) }}" class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white hover:bg-slate-50/60 transition">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="text-base font-bold text-slate-900 truncate">{{ $row['item_name'] }}</p>
                                            @if(!empty($row['is_custom']))
                                                <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded-md bg-amber-100 text-amber-800 border border-amber-300">
                                                    Request Non-Katalog
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-slate-500 font-medium mt-0.5">
                                            Kategori: <span class="text-slate-700 font-semibold">{{ $row['category_name'] }}</span>
                                            @if(!empty($row['custom_notes']))
                                                &bull; Ket: {{ $row['custom_notes'] }}
                                            @endif
                                        </p>
                                    </div>

                                    <div class="flex items-center justify-between sm:justify-end gap-3 shrink-0">
                                        <!-- Quantity Stepper: Large 44px x 44px buttons -->
                                        <div class="flex items-center gap-2">
                                            <button type="button" wire:click="decrementQuantity({{ $index }})"
                                                class="w-11 h-11 rounded-xl border border-slate-300 bg-slate-50 hover:bg-slate-100 active:bg-slate-200 text-slate-800 font-bold text-lg flex items-center justify-center transition cursor-pointer">
                                                -
                                            </button>
                                            <input type="number" min="1"
                                                wire:key="cart-qty-{{ $index }}-{{ $row['quantity'] }}"
                                                wire:change="updateQuantity({{ $index }}, $event.target.value)"
                                                value="{{ $row['quantity'] }}"
                                                class="w-16 text-center py-2 min-h-[44px] text-base font-bold border border-slate-300 rounded-xl outline-hidden focus:border-emerald-600 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                            <button type="button" wire:click="incrementQuantity({{ $index }})"
                                                class="w-11 h-11 rounded-xl border border-slate-300 bg-slate-50 hover:bg-slate-100 active:bg-slate-200 text-slate-800 font-bold text-lg flex items-center justify-center transition cursor-pointer">
                                                +
                                            </button>
                                            <span class="text-xs font-semibold text-slate-600 min-w-12 text-center">{{ $row['unit_of_measure'] }}</span>
                                        </div>

                                        <!-- Delete Action -->
                                        <button type="button" wire:click="removeItem({{ $index }})"
                                            class="w-11 h-11 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 flex items-center justify-center transition cursor-pointer text-lg font-bold" title="Hapus Barang">
                                            ✕
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Sticky Submit CTA -->
                <div class="pt-4 border-t border-slate-100">
                    <button type="submit" {{ !$isRoutineDay ? 'disabled' : '' }}
                        class="w-full py-3.5 px-6 min-h-[52px] rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 {{ $isRoutineDay ? 'bg-emerald-700 hover:bg-emerald-800 text-white cursor-pointer' : 'bg-slate-200 text-slate-500 cursor-not-allowed' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ $isRoutineDay ? 'Kirim Permintaan Barang' : 'Di Luar Jadwal Unit (Silakan ke Gudang Jika Mendesak)' }}</span>
                    </button>
                </div>
            </form>
        @else
            <!-- FORM PEMINJAMAN ALAT LANGSUNG DI FORM PENGAJUAN -->
            <form wire:submit="submitLoan" class="space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-5 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Nama Peminjam *</label>
                        <input type="text" wire:model="requester_name" placeholder="Nama perawat / staf peminjam"
                            class="w-full px-4 py-3.5 min-h-[52px] rounded-xl border border-slate-300 text-base bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition">
                        @error('requester_name') <span class="text-xs text-rose-500 mt-1.5 block font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">No. WhatsApp Peminjam</label>
                        <input type="tel" wire:model="requester_phone" placeholder="Contoh: 081234567890"
                            class="w-full px-4 py-3.5 min-h-[52px] rounded-xl border border-slate-300 text-base bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition">
                        @error('requester_phone') <span class="text-xs text-rose-500 mt-1.5 block font-semibold">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">Pilih Alat Inventaris yang Tersedia *</label>
                        <a href="{{ route('ruangan.stok-alat', ['token' => $token]) }}" class="text-xs font-bold text-emerald-700 hover:underline">
                            Cek Status Semua Alat &rarr;
                        </a>
                    </div>

                    @if($assets->isEmpty())
                        <div class="p-8 rounded-2xl border-2 border-dashed border-slate-200 text-center bg-slate-50/50 text-sm text-slate-500">
                            Belum ada data alat medis/inventaris ASPAK yang didaftarkan oleh Admin Logistik.
                        </div>
                    @else
                        <div class="max-h-72 overflow-y-auto border border-slate-200 rounded-2xl divide-y divide-slate-100">
                            @foreach($assets as $asset)
                                @php
                                    $isAvail = $asset->isAvailableForLoan();
                                    $cond = $asset->condition ?? 'baik';
                                    $loanStatus = $asset->loan_status ?? 'tersedia';
                                @endphp
                                <label class="p-4 flex items-center justify-between gap-3 transition {{ ! $isAvail ? 'bg-slate-50/80 opacity-65 cursor-not-allowed' : 'cursor-pointer hover:bg-emerald-50/40 ' . ($loan_asset_id == $asset->id ? 'bg-emerald-50 border-l-4 border-emerald-600' : 'bg-white') }}">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <input type="radio" wire:model.live="loan_asset_id" value="{{ $asset->id }}"
                                            class="w-5 h-5 text-emerald-600 focus:ring-emerald-500 disabled:opacity-40"
                                            {{ ! $isAvail ? 'disabled' : '' }}>
                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-slate-900 truncate">{{ $asset->name }}</p>
                                            <p class="text-xs font-mono text-slate-500">{{ $asset->inventory_no }} {{ $asset->brand ? '• '.$asset->brand : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="flex flex-wrap items-center justify-end gap-1.5 shrink-0">
                                        @if($loanStatus === 'dipinjam')
                                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                                Dipinjam: {{ $asset->borrowedByUnit->name ?? 'Unit' }}
                                            </span>
                                        @elseif($cond !== 'baik')
                                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-rose-100 text-rose-800 border border-rose-300">
                                                {{ $cond === 'perbaikan' ? 'Perbaikan' : 'Rusak' }}
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                Tersedia &bull; Baik
                                            </span>
                                        @endif
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @endif
                    @error('loan_asset_id') <span class="text-xs text-rose-500 mt-1.5 block font-semibold">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Rencana Tanggal Kembali *</label>
                        <input type="date" wire:model="loan_due_return_at"
                            class="w-full px-4 py-3.5 min-h-[52px] rounded-xl border border-slate-300 text-base bg-white focus:border-emerald-500 outline-hidden">
                        @error('loan_due_return_at') <span class="text-xs text-rose-500 mt-1.5 block font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Keperluan Peminjaman *</label>
                        <input type="text" wire:model="loan_purpose" placeholder="Contoh: Pemeriksaan EKG pasien rawat inap"
                            class="w-full px-4 py-3.5 min-h-[52px] rounded-xl border border-slate-300 text-base bg-white focus:border-emerald-500 outline-hidden">
                        @error('loan_purpose') <span class="text-xs text-rose-500 mt-1.5 block font-semibold">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <button type="submit"
                        class="w-full py-4 px-6 min-h-[56px] bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-black rounded-2xl text-base shadow-lg shadow-emerald-600/30 transition flex items-center justify-center gap-2 cursor-pointer">
                        <span>Kirim Pengajuan Peminjaman Alat</span>
                    </button>
                </div>
            </form>
        @endif
    </div>

    <!-- Floating Modal: Item Picker (Catalog + Custom Non-Catalog) -->
    @if($showItemPickerModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-6xl w-full p-6 sm:p-8 space-y-5 my-6">
                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Pilih atau Request Barang</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Pilih dari katalog tersedia atau tulis manual jika barang belum terdaftar.</p>
                    </div>
                    <button type="button" wire:click="closeItemPicker" class="text-slate-400 hover:text-slate-700 text-2xl p-1 rounded-lg">
                        ✕
                    </button>
                </div>

                <!-- Picker Mode Tabs -->
                <div class="grid grid-cols-2 gap-2 p-1 rounded-xl bg-slate-100 border border-slate-200">
                    <button type="button" wire:click="setPickerMode('catalog')"
                        class="py-2 px-3 rounded-lg text-xs font-bold transition cursor-pointer {{ $pickerMode === 'catalog' ? 'bg-white text-emerald-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        Pilih dari Katalog
                    </button>
                    <button type="button" wire:click="setPickerMode('custom')"
                        class="py-2 px-3 rounded-lg text-xs font-bold transition cursor-pointer {{ $pickerMode === 'custom' ? 'bg-white text-amber-800 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        + Request Non-Katalog
                    </button>
                </div>

                @if($pickerMode === 'catalog')
                    <!-- Search & Category Filters in Modal -->
                    <div class="space-y-3">
                        <input type="text" wire:model.live.debounce.250ms="itemSearch" placeholder="Ketik nama barang (contoh: spuit, infus, kertas)..."
                            class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-base focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">

                        <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-thin">
                            <button type="button" wire:click="$set('selectedCategory', '')"
                                class="px-3.5 py-1.5 min-h-[38px] text-xs font-bold rounded-xl transition shrink-0 cursor-pointer {{ $selectedCategory === '' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                Semua
                            </button>
                            @foreach($categories as $cat)
                                <button type="button" wire:click="$set('selectedCategory', '{{ $cat->id }}')"
                                    class="px-3.5 py-1.5 min-h-[38px] text-xs font-bold rounded-xl transition shrink-0 cursor-pointer {{ $selectedCategory == $cat->id ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                    {{ $cat->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    @error('picker')
                        <span class="text-xs text-rose-500 font-semibold block">{{ $message }}</span>
                    @enderror

                    <!-- Selectable Items Scroll Area -->
                    <div class="max-h-96 sm:max-h-[55vh] overflow-y-auto border border-slate-200 rounded-xl divide-y divide-slate-100">
                        @forelse($pickerItems as $item)
                            @php
                                $isDamaged = $item->isDamaged();
                                $isOutOfStock = $item->stock <= 0;
                                $isDisabled = $isDamaged || $isOutOfStock;
                                $isLow = ! $isOutOfStock && $item->stock <= $item->min_stock;
                            @endphp
                            @php $isChecked = !empty($selectedItems[$item->id]); @endphp
                            <div class="p-4 flex items-center justify-between gap-3 transition {{ $isDisabled ? 'bg-slate-50/80 opacity-65' : ($isChecked ? 'bg-emerald-50/90 border-l-4 border-emerald-600' : 'bg-white hover:bg-slate-50') }}">
                                <label class="flex items-center gap-3 min-w-0 flex-1 {{ $isDisabled ? 'cursor-not-allowed' : 'cursor-pointer' }}">
                                    <input type="checkbox" wire:click="toggleSelectItem({{ $item->id }})"
                                        class="w-5 h-5 rounded text-emerald-700 focus:ring-emerald-600 disabled:opacity-40"
                                        {{ $isChecked ? 'checked' : '' }}
                                        {{ $isDisabled ? 'disabled' : '' }}>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-900 truncate">{{ $item->name }}</p>
                                        <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                            <span class="text-xs text-slate-500">{{ $item->category->name ?? 'Logistik' }}</span>
                                            @if($isDamaged)
                                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-rose-100 text-rose-800 border border-rose-200">
                                                    {{ $item->condition === 'perbaikan' ? 'Perbaikan' : 'Kondisi Rusak' }}
                                                </span>
                                            @else
                                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Baik
                                                </span>
                                            @endif
                                            @php
                                                $canShowItemNumbers = $showQuotaToUnit && (!isset($quotaMap[$item->id]) || ($quotaMap[$item->id]['show_to_unit'] ?? true));
                                            @endphp
                                            @if($canShowItemNumbers && isset($quotaMap[$item->id]) && ($quotaMap[$item->id]['max_qty'] ?? 0) > 0)
                                                @php $qInfo = $quotaMap[$item->id]; @endphp
                                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 border border-blue-200">
                                                    @if($qInfo['period'] === 'per_week')
                                                        Jatah/minggu: {{ $qInfo['max_qty'] }} (Sisa: {{ $qInfo['remaining'] }} {{ $item->unit_of_measure }})
                                                    @else
                                                        Maks/pengajuan: {{ $qInfo['max_qty'] }} {{ $item->unit_of_measure }}
                                                    @endif
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </label>
                                <div class="flex items-center gap-2 shrink-0">
                                    @if($isChecked && !$isDisabled)
                                        <div class="flex items-center gap-1">
                                            <span class="text-[11px] font-semibold text-slate-600">Qty:</span>
                                            <input type="number" min="1" max="{{ $item->stock }}"
                                                wire:model="selectedQuantities.{{ $item->id }}"
                                                class="w-16 px-2 py-1 rounded-lg border border-emerald-400 text-sm font-bold text-center bg-white outline-hidden focus:ring-2 focus:ring-emerald-600/20">
                                        </div>
                                    @endif
                                    @if($canShowItemNumbers)
                                        <span class="block text-xs font-bold px-2.5 py-1 rounded-lg {{ $isOutOfStock ? 'bg-rose-100 text-rose-700' : ($isLow ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                            Stok: {{ $item->stock }} {{ $item->unit_of_measure }}
                                        </span>
                                    @else
                                        <span class="block text-xs font-bold px-2.5 py-1 rounded-lg {{ $isOutOfStock ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-800' }}">
                                            {{ $isOutOfStock ? 'Habis' : 'Tersedia' }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-sm text-slate-500 space-y-3">
                                <p>Barang yang Anda cari belum ditemukan di katalog.</p>
                                <button type="button" wire:click="setPickerMode('custom')"
                                    class="px-4 py-2 rounded-xl bg-amber-100 text-amber-900 text-xs font-bold hover:bg-amber-200 transition cursor-pointer">
                                    + Ajukan sebagai Barang Non-Katalog
                                </button>
                            </div>
                        @endforelse
                    </div>
                @else
                    <!-- Custom Non-Catalog Item Form -->
                    <div class="space-y-4 p-4 rounded-xl bg-amber-50/50 border border-amber-200">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Nama Barang yang Diminta *</label>
                            <input type="text" wire:model="custom_item_name" placeholder="Contoh: Kertas Thermal EKG 80mm / Kasa Lipat Khusus"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-base bg-white focus:border-emerald-500 outline-hidden">
                            @error('custom_item_name') <span class="text-xs text-rose-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Satuan *</label>
                                <input type="text" wire:model="custom_unit" placeholder="Pcs, Roll, Box, Botol"
                                    class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-base bg-white focus:border-emerald-500 outline-hidden">
                                @error('custom_unit') <span class="text-xs text-rose-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Keterangan / Merk</label>
                                <input type="text" wire:model="custom_notes" placeholder="Opsional (spesifikasi)"
                                    class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-base bg-white focus:border-emerald-500 outline-hidden">
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Quantity & Add to Cart Action inside Modal -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-4">
                    @if($pickerMode === 'custom')
                        <div class="flex items-center gap-2">
                            <label class="text-sm font-bold text-slate-700">Jumlah:</label>
                            <input type="number" min="1" wire:model="pickerQuantity"
                                class="w-20 px-3 py-2 min-h-[44px] rounded-xl border border-slate-300 text-base font-black text-center outline-hidden focus:border-emerald-500">
                        </div>
                    @else
                        @php $selectedCount = count(array_filter($selectedItems)); @endphp
                        <span class="text-xs font-semibold text-slate-600">
                            Dipilih: <strong class="text-emerald-700">{{ $selectedCount }} barang</strong>
                        </span>
                    @endif

                    <div class="flex items-center gap-3">
                        <button type="button" wire:click="closeItemPicker"
                            class="px-5 py-2.5 min-h-[46px] border border-slate-300 text-slate-700 hover:bg-slate-50 rounded-xl text-sm font-semibold transition cursor-pointer">
                            Batal
                        </button>
                        <button type="button" wire:click="addSelectedItem"
                            class="px-6 py-2.5 min-h-[46px] bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-sm font-bold transition cursor-pointer">
                            {{ $pickerMode === 'custom' ? '+ Masukkan Barang' : '+ Masukkan Barang Terpilih' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
