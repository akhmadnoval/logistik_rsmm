<div class="space-y-6">
    <!-- Main Card -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-8 shadow-sm">
        <div class="mb-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-bold text-slate-900 tracking-tight">Form Permintaan Barang Ruangan</h2>
                    <p class="text-sm text-slate-500 mt-1">Unit: <strong class="text-emerald-700 font-bold">{{ $unit->name }}</strong> &bull; Tanpa antre loket, otomatis masuk sistem gudang.</p>
                </div>
                @if($isRoutineDay)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold">
                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                        Jadwal Rutin Buka (Hari {{ now()->isoFormat('dddd') }})
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        Di Luar Jadwal Rutin (Hari {{ now()->isoFormat('dddd') }})
                    </span>
                @endif
            </div>

            @if(!$isRoutineDay && !$is_cito)
                <div class="mt-4 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-sm flex items-start gap-3">
                    <span class="text-xl">⚠️</span>
                    <div>
                        <strong class="font-bold">Perhatian: Jadwal Rutin Ditutup Hari Ini</strong>
                        <p class="text-xs text-amber-800 mt-0.5">Pengajuan rutin ruangan hanya dilayani pada hari <strong>Senin & Kamis</strong>. Jika unit Anda mengalami stok habis mendesak untuk pelayanan pasien, silakan aktifkan <strong>Jalur Darurat (CITO)</strong> di bawah.</p>
                    </div>
                </div>
            @endif
        </div>

        <form wire:submit="submit" class="space-y-6">
            <!-- Requester Identity -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-5 rounded-2xl bg-slate-50 border border-slate-200/80">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Nama Pemohon *</label>
                    <input type="text" wire:model="requester_name" placeholder="Nama perawat / staf ruangan"
                        class="w-full px-4 py-3.5 min-h-[52px] rounded-xl border border-slate-300 text-base bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition">
                    @error('requester_name') <span class="text-xs text-rose-500 mt-1.5 block font-semibold">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">No. WhatsApp Pemohon</label>
                    <input type="tel" wire:model="requester_phone" placeholder="Contoh: 081234567890"
                        class="w-full px-4 py-3.5 min-h-[52px] rounded-xl border border-slate-300 text-base bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition">
                    <span class="text-xs text-slate-500 mt-1 block">Untuk dikabari secara otomatis saat barang siap diambil</span>
                    @error('requester_phone') <span class="text-xs text-rose-500 mt-1.5 block font-semibold">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Opsi CITO / Darurat -->
            <div class="p-5 rounded-2xl border transition {{ $is_cito ? 'bg-rose-50/70 border-rose-300 ring-2 ring-rose-400/40' : 'bg-slate-50/60 border-slate-200' }}">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" wire:click="toggleCito" {{ $is_cito ? 'checked' : '' }}
                        class="w-5 h-5 mt-0.5 rounded-md text-rose-600 focus:ring-rose-500 border-slate-300">
                    <div>
                        <span class="text-sm font-bold text-slate-900 flex items-center gap-2">
                            🚨 Aktifkan Pengajuan Darurat (CITO)
                            @if($is_cito)
                                <span class="px-2 py-0.5 text-xs font-black uppercase rounded-md bg-rose-600 text-white">CITO AKTIF</span>
                            @endif
                        </span>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Gunakan jalur ini jika stok habis mendadak atau di luar jadwal resmi. Prioritas pengerjaan gudang &le; 10 menit.
                        </p>
                    </div>
                </label>

                @if($is_cito)
                    <div class="mt-4 pt-4 border-t border-rose-200/80 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-rose-900 mb-1.5">
                                Alasan Keperluan Darurat (CITO) *
                            </label>
                            <input type="text" wire:model="cito_reason" placeholder="Contoh: Pasien darurat di ICU butuh infus set tambahan"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-rose-300 text-sm bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 outline-hidden">
                            @error('cito_reason') <span class="text-xs text-rose-600 mt-1 block font-semibold">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-rose-900 mb-1.5">
                                Nama Kepala Ruangan (Karu) Penyetuju *
                            </label>
                            <input type="text" wire:model="approved_by_karu" placeholder="Nama Karu yang bertanggung jawab"
                                class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-rose-300 text-sm bg-white focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20 outline-hidden">
                            @error('approved_by_karu') <span class="text-xs text-rose-600 mt-1 block font-semibold">{{ $message }}</span> @enderror
                        </div>
                    </div>
                @endif
            </div>

            <!-- Item List Section -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-800">Daftar Barang Diminta ({{ count($cart) }})</h3>
                    </div>
                    <!-- Floating Window Trigger Button -->
                    <button type="button" wire:click="openItemPicker"
                        class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[46px] bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl shadow-md shadow-emerald-600/20 transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        <span>Pilih Barang</span>
                    </button>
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
                        <p class="text-xs text-slate-500 mt-1 mb-4">Tekan tombol di bawah untuk memilih barang logistik yang diperlukan.</p>
                        <button type="button" wire:click="openItemPicker"
                            class="px-5 py-2.5 min-h-[44px] text-sm font-bold rounded-xl border-2 border-emerald-600 text-emerald-700 hover:bg-emerald-50 transition cursor-pointer">
                            + Pilih Barang Sekarang
                        </button>
                    </div>
                @else
                    <div class="border border-slate-200/90 rounded-2xl overflow-hidden divide-y divide-slate-100 shadow-xs">
                        @foreach($cart as $index => $row)
                            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white hover:bg-slate-50/60 transition">
                                <div class="min-w-0 flex-1">
                                    <p class="text-base font-bold text-slate-900 truncate">{{ $row['item_name'] }}</p>
                                    <p class="text-xs text-slate-500 font-medium mt-0.5">Kategori: <span class="text-slate-700 font-semibold">{{ $row['category_name'] }}</span></p>
                                </div>

                                <div class="flex items-center justify-between sm:justify-end gap-3 shrink-0">
                                    <!-- Quantity Stepper: Large 44px x 44px buttons -->
                                    <div class="flex items-center gap-2">
                                        <button type="button" wire:click="updateQuantity({{ $index }}, {{ $row['quantity'] - 1 }})"
                                            class="w-11 h-11 rounded-xl border border-slate-300 bg-slate-50 hover:bg-slate-100 active:bg-slate-200 text-slate-800 font-black text-lg flex items-center justify-center transition cursor-pointer">
                                            -
                                        </button>
                                        <input type="number" min="1" wire:change="updateQuantity({{ $index }}, $event.target.value)" value="{{ $row['quantity'] }}"
                                            class="w-16 text-center py-2 min-h-[44px] text-base font-black border border-slate-300 rounded-xl outline-hidden focus:border-emerald-500">
                                        <button type="button" wire:click="updateQuantity({{ $index }}, {{ $row['quantity'] + 1 }})"
                                            class="w-11 h-11 rounded-xl border border-slate-300 bg-slate-50 hover:bg-slate-100 active:bg-slate-200 text-slate-800 font-black text-lg flex items-center justify-center transition cursor-pointer">
                                            +
                                        </button>
                                        <span class="text-xs font-bold text-slate-600 min-w-12 text-center">{{ $row['unit_of_measure'] }}</span>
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
                <button type="submit"
                    class="w-full py-4 px-6 min-h-[56px] bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-black rounded-2xl text-base shadow-lg shadow-emerald-600/30 transition flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>Kirim Permintaan Barang (Kirim Tiket)</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Floating Modal: Item Picker -->
    @if($showItemPickerModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-xl w-full p-6 sm:p-8 space-y-5 my-6">
                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Pilih Barang Logistik</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Pilih barang dan tentukan jumlah yang diperlukan ruangan</p>
                    </div>
                    <button type="button" wire:click="closeItemPicker" class="text-slate-400 hover:text-slate-700 text-2xl p-1 rounded-lg">
                        ✕
                    </button>
                </div>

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
                <div class="max-h-72 overflow-y-auto border border-slate-200 rounded-xl divide-y divide-slate-100">
                    @forelse($pickerItems as $item)
                        <label class="p-4 flex items-center justify-between gap-3 cursor-pointer hover:bg-emerald-50/50 transition {{ $pickerItemId === $item->id ? 'bg-emerald-50/90 border-l-4 border-emerald-600' : 'bg-white' }}">
                            <div class="flex items-center gap-3 min-w-0">
                                <input type="radio" name="picker_item" wire:click="selectItem({{ $item->id }})" value="{{ $item->id }}"
                                    class="w-5 h-5 text-emerald-600 focus:ring-emerald-500" {{ $pickerItemId === $item->id ? 'checked' : '' }}>
                                <div class="truncate">
                                    <p class="text-sm font-bold text-slate-900 truncate">{{ $item->name }}</p>
                                    <div class="flex items-center gap-2 mt-0.5">
                                        <span class="text-xs text-slate-500">{{ $item->category->name ?? 'Logistik' }}</span>
                                        @if(!empty($item->available_days))
                                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-md bg-amber-100 text-amber-800">
                                                Jadwal: Senin
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <span class="text-xs text-slate-700 font-bold shrink-0 bg-slate-100 px-2.5 py-1 rounded-lg">
                                {{ $item->unit_of_measure }}
                            </span>
                        </label>
                    @empty
                        <div class="p-8 text-center text-sm text-slate-400">
                            Tidak ada barang yang cocok dengan pencarian.
                        </div>
                    @endforelse
                </div>

                <!-- Quantity & Add to Cart Action inside Modal -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-2">
                        <label class="text-sm font-bold text-slate-700">Jumlah:</label>
                        <input type="number" min="1" wire:model="pickerQuantity"
                            class="w-20 px-3 py-2 min-h-[44px] rounded-xl border border-slate-300 text-base font-black text-center outline-hidden focus:border-emerald-500">
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="button" wire:click="closeItemPicker"
                            class="px-5 py-2.5 min-h-[46px] border border-slate-300 text-slate-700 hover:bg-slate-50 rounded-xl text-sm font-semibold transition cursor-pointer">
                            Batal
                        </button>
                        <button type="button" wire:click="addSelectedItem"
                            class="px-6 py-2.5 min-h-[46px] bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-bold shadow-md shadow-emerald-600/20 transition cursor-pointer">
                            + Masukkan Barang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>