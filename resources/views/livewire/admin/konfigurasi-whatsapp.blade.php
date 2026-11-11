<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <span class="w-3.5 h-3.5 rounded-full bg-emerald-500 shadow-xs shadow-emerald-500/50"></span>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pengaturan Template Pesan WhatsApp</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">
                Kustomisasi format teks notifikasi pesanan "Siap Diambil" yang dikirimkan ke pemohon melalui tautan langsung (<span class="font-mono text-emerald-700 font-semibold">wa.me/</span>).
            </p>
        </div>

        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 shadow-2xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Metode: Tautan Langsung wa.me</span>
            </span>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('info'))
        <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-900 text-sm font-semibold flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('info') }}</span>
            </div>
        </div>
    @endif

    <!-- Main Workspace (Editor on Left, Live Phone Simulation on Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- ═══════════════════════════════════════════════════════════════ -->
        <!-- KOLOM KIRI: FORM EDITOR TEMPLATE & SLA (7 COLUMNS)             -->
        <!-- ═══════════════════════════════════════════════════════════════ -->
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 lg:p-7 space-y-6">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-bold text-slate-900">Format Teks Pesan Notifikasi</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Teks ini akan otomatis terisi saat petugas gudang menekan tombol "Kirim WA" atau saat menandai pesanan siap diambil.</p>
                </div>

                <form wire:submit="saveSettings" class="space-y-5 text-sm">
                    <!-- Text Editor -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider">
                                Teks Template WhatsApp <span class="text-rose-500">*</span>
                            </label>
                            <span class="text-xs text-slate-400 font-mono">{{ strlen($wa_message_template) }} karakter</span>
                        </div>

                        <textarea wire:model.live.debounce.150ms="wa_message_template" rows="7"
                            placeholder="Tuliskan format pesan WhatsApp..."
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-sans focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden leading-relaxed shadow-2xs"></textarea>
                        @error('wa_message_template') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror

                        <!-- Available Variables Insertion Guide -->
                        <div class="mt-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-slate-700">Variabel Dinamis yang Tersedia:</span>
                                <span class="text-[11px] text-slate-400">Otomatis diganti sesuai data tiket</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px]">
                                <div class="flex items-center gap-2">
                                    <code class="px-2 py-0.5 bg-white border border-slate-300 rounded font-mono font-bold text-emerald-700">{nama}</code>
                                    <span class="text-slate-600">Nama staf pemohon</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <code class="px-2 py-0.5 bg-white border border-slate-300 rounded font-mono font-bold text-emerald-700">{unit}</code>
                                    <span class="text-slate-600">Nama unit ruangan</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <code class="px-2 py-0.5 bg-white border border-slate-300 rounded font-mono font-bold text-emerald-700">{tiket}</code>
                                    <span class="text-slate-600">Nomor tiket pesanan</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <code class="px-2 py-0.5 bg-white border border-slate-300 rounded font-mono font-bold text-emerald-700">{barang}</code>
                                    <span class="text-slate-600">Daftar rincian barang</span>
                                </div>
                                <div class="flex items-center gap-2 sm:col-span-2">
                                    <code class="px-2 py-0.5 bg-white border border-slate-300 rounded font-mono font-bold text-emerald-700">{waktu}</code>
                                    <span class="text-slate-600">Jam pesanan selesai disiapkan (WIB)</span>
                                </div>
                            </div>
                        </div>

                        <!-- WhatsApp Markdown Cheat Sheet -->
                        <div class="mt-2.5 flex flex-wrap items-center gap-3 text-[11px] text-slate-500">
                            <span class="font-bold text-slate-700">Format WhatsApp:</span>
                            <span><code>*tebal*</code> &rarr; <strong>tebal</strong></span>
                            <span><code>_miring_</code> &rarr; <em>miring</em></span>
                            <span><code>~coret~</code> &rarr; <del>coret</del></span>
                        </div>
                    </div>

                    <!-- SLA Setting -->
                    <div class="pt-4 border-t border-slate-100">
                        <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">
                            Target Batas Waktu SLA Penyiapan Barang (Menit) <span class="text-rose-500">*</span>
                        </label>
                        <div class="flex items-center gap-3">
                            <input type="number" min="1" max="120" wire:model="sla_minutes"
                                class="w-32 px-4 py-2.5 min-h-[46px] rounded-xl border border-slate-300 text-sm font-bold focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden shadow-2xs">
                            <span class="text-xs text-slate-500">Menit per pesanan (digunakan untuk indikator timer antrean gudang)</span>
                        </div>
                        @error('sla_minutes') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <button type="button" wire:click="resetToDefaultTemplate"
                            class="px-4 py-2.5 min-h-[46px] text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition cursor-pointer border border-slate-300">
                            Reset ke Template Standar RSMM
                        </button>

                        <button type="submit"
                            class="px-6 py-2.5 min-h-[46px] bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-bold rounded-xl text-sm shadow-md shadow-emerald-600/20 transition flex items-center gap-2 cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Simpan Template</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════════════════════ -->
        <!-- KOLOM KANAN: LIVE PREVIEW SIMULASI WHATSAPP & TES (5 COLUMNS)   -->
        <!-- ═══════════════════════════════════════════════════════════════ -->
        <div class="lg:col-span-5 space-y-6">
            <!-- Simulated WhatsApp Phone Card -->
            <div class="bg-white rounded-3xl border border-slate-300 shadow-xl overflow-hidden max-w-sm mx-auto w-full">
                <!-- Phone Top Status Bar -->
                <div class="bg-[#075E54] text-white px-4 py-2 text-[11px] font-semibold flex items-center justify-between">
                    <span>10:45</span>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/></svg>
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M17.778 8.222c-4.296-4.296-11.26-4.296-15.556 0A1 1 0 01.808 6.808c5.076-5.077 13.308-5.077 18.384 0a1 1 0 01-1.414 1.414zM14.95 11.05a7 7 0 00-9.9 0 1 1 0 01-1.414-1.414 9 9 0 0112.728 0 1 1 0 01-1.414 1.414zm-2.829 2.828a3 3 0 00-4.242 0 1 1 0 01-1.415-1.414 5 5 0 017.072 0 1 1 0 01-1.415 1.414zM10 16a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/></svg>
                        <span>85%</span>
                    </div>
                </div>

                <!-- WhatsApp Header Bar -->
                <div class="bg-[#075E54] text-white px-3.5 py-3 flex items-center justify-between border-b border-[#054c44]">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        <div class="w-9 h-9 rounded-full bg-emerald-600 text-white font-black text-sm flex items-center justify-center border border-white/30 shrink-0">
                            M
                        </div>
                        <div class="truncate">
                            <p class="text-xs font-bold leading-tight truncate">Logistik RSMM Mardhatillah</p>
                            <p class="text-[10px] text-emerald-200">online &bull; akun resmi rumah sakit</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 text-white/80">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 4V3z"/></svg>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/></svg>
                    </div>
                </div>

                <!-- Chat Body Area with Classic WhatsApp Wallpaper Pattern -->
                <div class="bg-[#EFEAE2] p-4 min-h-[340px] flex flex-col justify-between space-y-3 relative overflow-hidden"
                     style="background-image: radial-gradient(#d3cbbe 0.75px, transparent 0.75px); background-size: 14px 14px;">
                    
                    <!-- Date Pill Banner -->
                    <div class="text-center">
                        <span class="inline-block px-3 py-1 bg-white/90 text-slate-600 rounded-lg text-[10px] font-semibold shadow-2xs uppercase">
                            Hari Ini
                        </span>
                    </div>

                    <!-- Green Outgoing Chat Bubble -->
                    <div class="flex justify-end">
                        <div class="bg-[#E7FFDB] text-slate-900 rounded-2xl rounded-tr-xs p-3.5 max-w-[90%] shadow-md border border-[#cbebbd] text-xs leading-relaxed relative">
                            <!-- Message Content formatted with line breaks & basic markdown -->
                            <div class="whitespace-pre-wrap break-words">
                                {!! nl2br(e($previewMessage)) !!}
                            </div>
                            
                            <!-- Timestamp & Blue Double Checkmarks -->
                            <div class="flex items-center justify-end gap-1 mt-1.5 text-[10px] text-slate-500">
                                <span>{{ now()->format('H:i') }}</span>
                                <svg class="w-3.5 h-3.5 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Input Mock at bottom of chat -->
                    <div class="flex items-center gap-2 pt-2">
                        <div class="flex-1 bg-white rounded-full px-3 py-1.5 text-xs text-slate-400 shadow-2xs border border-slate-200 truncate">
                            Pesan...
                        </div>
                        <div class="w-8 h-8 rounded-full bg-[#00A884] text-white flex items-center justify-center shrink-0 shadow-2xs">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Direct wa.me Tester Card -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 space-y-4">
                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                    <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Uji Coba Langsung ke WhatsApp</h3>
                        <p class="text-xs text-slate-500">Buka langsung tautan wa.me/ dengan pesan yang telah disusun</p>
                    </div>
                </div>

                <div class="space-y-3">
                    <div>
                        <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1">
                            No. WhatsApp Tujuan Tes:
                        </label>
                        <input type="text" wire:model.live="test_phone" placeholder="Contoh: 081234567890"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden font-mono">
                    </div>

                    @if($testWaLink)
                        <a href="{{ $testWaLink }}" target="_blank" rel="noopener noreferrer"
                            class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 min-h-[46px] bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-bold rounded-xl text-xs shadow-md shadow-emerald-600/20 transition cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            <span>Buka di WhatsApp (wa.me) &rarr;</span>
                        </a>
                    @else
                        <button type="button" disabled
                            class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 min-h-[46px] bg-slate-100 text-slate-400 font-bold rounded-xl text-xs cursor-not-allowed">
                            Masukkan No. WhatsApp untuk Uji Coba
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
