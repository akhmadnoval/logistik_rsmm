<div wire:poll.5s class="space-y-6" x-data="{
    soundEnabled: true,
    playNotification() {
        if (!this.soundEnabled) return;
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(587.33, ctx.currentTime); // D5
            osc.frequency.exponentialRampToValueAtTime(880, ctx.currentTime + 0.15); // A5
            gain.gain.setValueAtTime(0.2, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.4);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.4);
        } catch (e) {
            console.log('Audio notification error:', e);
        }
    }
}" x-on:play-ticket-sound.window="playNotification()"
   x-on:open-wa-window.window="window.open($event.detail.url, '_blank')">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <span class="w-3.5 h-3.5 rounded-full bg-emerald-500 shadow-xs shadow-emerald-500/50"></span>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Antrean Permintaan Gudang</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Daftar pemrosesan barang, pemantauan batas waktu penyiapan, dan serah terima unit secara real-time.</p>
        </div>

        <div class="flex items-center gap-3">
            <!-- Audio Toggle Button -->
            <button type="button" @click="soundEnabled = !soundEnabled" 
                class="inline-flex items-center gap-2 px-4 py-2.5 min-h-[46px] rounded-xl text-sm font-semibold border transition"
                :class="soundEnabled ? 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50 shadow-xs' : 'bg-slate-100 text-slate-400 border-slate-200'">
                <template x-if="soundEnabled">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                        <span>Suara Aktif</span>
                    </span>
                </template>
                <template x-if="!soundEnabled">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/></svg>
                        <span>Senyap</span>
                    </span>
                </template>
            </button>

            <a href="{{ route('gudang.walk-in') }}" 
                class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[46px] bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-sm font-bold shadow-md shadow-amber-500/20 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span>Input Barang Darurat</span>
            </a>
        </div>
    </div>

    <!-- Alert Tiket Baru Masuk -->
    @if($hasNewTicketAlert)
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between text-sm text-emerald-800">
            <div class="flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                <span class="font-semibold">Ada permintaan baru</span>
                <span class="text-emerald-700">yang masuk ke antrean gudang.</span>
            </div>
            <button type="button" wire:click="dismissNewTicketAlert" class="font-medium text-emerald-700 hover:text-emerald-900 text-xs px-2 py-1 rounded-md">
                Tutup
            </button>
        </div>
    @endif

    <!-- Quick Stats Summary Strip -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <button type="button" wire:click="$set('statusFilter', 'aktif')" 
            class="p-4 rounded-xl text-left border transition cursor-pointer {{ $statusFilter === 'aktif' ? 'bg-slate-800 text-white border-slate-800' : 'bg-slate-50 text-slate-800 border-slate-200 hover:bg-slate-100' }}">
            <span class="text-xs uppercase font-semibold tracking-wider {{ $statusFilter === 'aktif' ? 'text-slate-300' : 'text-slate-500' }} block">Total Aktif</span>
            <span class="text-2xl font-bold block mt-1.5">{{ $counts['aktif'] }}</span>
        </button>

        <button type="button" wire:click="$set('statusFilter', 'diajukan')" 
            class="p-4 rounded-xl text-left border transition cursor-pointer {{ $statusFilter === 'diajukan' ? 'bg-amber-600 text-white border-amber-600' : 'bg-amber-50/70 text-amber-900 border-amber-200 hover:bg-amber-100/70' }}">
            <span class="text-xs uppercase font-semibold tracking-wider {{ $statusFilter === 'diajukan' ? 'text-amber-100' : 'text-amber-800' }} block">Menunggu</span>
            <span class="text-2xl font-bold block mt-1.5 text-inherit">{{ $counts['diajukan'] }}</span>
        </button>

        <button type="button" wire:click="$set('statusFilter', 'diproses')" 
            class="p-4 rounded-xl text-left border transition cursor-pointer {{ $statusFilter === 'diproses' ? 'bg-blue-700 text-white border-blue-700' : 'bg-blue-50/70 text-blue-900 border-blue-200 hover:bg-blue-100/70' }}">
            <span class="text-xs uppercase font-semibold tracking-wider {{ $statusFilter === 'diproses' ? 'text-blue-100' : 'text-blue-800' }} block">Diproses</span>
            <span class="text-2xl font-bold block mt-1.5 text-inherit">{{ $counts['diproses'] }}</span>
        </button>

        <button type="button" wire:click="$set('statusFilter', 'siap_diambil')" 
            class="p-4 rounded-xl text-left border transition cursor-pointer {{ $statusFilter === 'siap_diambil' ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-emerald-50/70 text-emerald-900 border-emerald-200 hover:bg-emerald-100/70' }}">
            <span class="text-xs uppercase font-semibold tracking-wider {{ $statusFilter === 'siap_diambil' ? 'text-emerald-100' : 'text-emerald-800' }} block">Siap Diambil</span>
            <span class="text-2xl font-bold block mt-1.5 text-inherit">{{ $counts['siap_diambil'] }}</span>
        </button>

        <button type="button" wire:click="$set('statusFilter', 'cito')" 
            class="p-4 rounded-xl text-left border transition cursor-pointer {{ $statusFilter === 'cito' ? 'bg-rose-600 text-white border-rose-600' : 'bg-rose-50/70 text-rose-900 border-rose-200 hover:bg-rose-100/70' }}">
            <span class="text-xs uppercase font-semibold tracking-wider {{ $statusFilter === 'cito' ? 'text-rose-100' : 'text-rose-800' }} block">Barang Darurat</span>
            <span class="text-2xl font-bold block mt-1.5 text-inherit">{{ $counts['cito'] }}</span>
        </button>

        <button type="button" wire:click="$set('statusFilter', 'sla_exceeded')" 
            class="p-4 rounded-xl text-left border transition cursor-pointer {{ $statusFilter === 'sla_exceeded' ? 'bg-rose-700 text-white border-rose-700' : 'bg-slate-50 text-slate-800 border-slate-200 hover:bg-rose-50/60' }}">
            <span class="text-xs uppercase font-semibold tracking-wider {{ $statusFilter === 'sla_exceeded' ? 'text-rose-100' : 'text-rose-700' }} block">Lewat Batas Waktu</span>
            <span class="text-2xl font-bold block mt-1.5 {{ $counts['sla_exceeded'] > 0 && $statusFilter !== 'sla_exceeded' ? 'text-rose-600' : 'text-inherit' }}">{{ $counts['sla_exceeded'] }}</span>
        </button>
    </div>

    <!-- Filter & Search Controls -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-xs flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
        <!-- Filter Tabs -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0 scrollbar-thin">
            <button wire:click="$set('statusFilter', 'aktif')" 
                class="px-4 py-2.5 text-sm font-bold rounded-xl min-h-[44px] transition shrink-0 {{ $statusFilter === 'aktif' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua Aktif ({{ $counts['aktif'] }})
            </button>
            <button wire:click="$set('statusFilter', 'diajukan')" 
                class="px-4 py-2.5 text-sm font-bold rounded-xl min-h-[44px] transition shrink-0 {{ $statusFilter === 'diajukan' ? 'bg-amber-500 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Menunggu ({{ $counts['diajukan'] }})
            </button>
            <button wire:click="$set('statusFilter', 'diproses')" 
                class="px-4 py-2.5 text-sm font-bold rounded-xl min-h-[44px] transition shrink-0 {{ $statusFilter === 'diproses' ? 'bg-blue-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Diproses ({{ $counts['diproses'] }})
            </button>
            <button wire:click="$set('statusFilter', 'siap_diambil')" 
                class="px-4 py-2.5 text-sm font-bold rounded-xl min-h-[44px] transition shrink-0 {{ $statusFilter === 'siap_diambil' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Siap Diambil ({{ $counts['siap_diambil'] }})
            </button>
            <button wire:click="$set('statusFilter', 'cito')" 
                class="px-4 py-2.5 text-sm font-bold rounded-xl min-h-[44px] transition shrink-0 {{ $statusFilter === 'cito' ? 'bg-rose-600 text-white shadow-xs' : 'bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200' }}">
                Barang Darurat ({{ $counts['cito'] }})
            </button>
            <button wire:click="$set('statusFilter', 'sla_exceeded')" 
                class="px-4 py-2.5 text-sm font-bold rounded-xl min-h-[44px] transition shrink-0 {{ $statusFilter === 'sla_exceeded' ? 'bg-rose-700 text-white shadow-xs' : 'bg-slate-100 text-rose-700 hover:bg-slate-200' }}">
                Lewat Batas Waktu ({{ $counts['sla_exceeded'] }})
            </button>
            <button wire:click="$set('statusFilter', 'selesai')" 
                class="px-4 py-2.5 text-sm font-bold rounded-xl min-h-[44px] transition shrink-0 {{ $statusFilter === 'selesai' ? 'bg-slate-800 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Selesai ({{ $counts['selesai'] }})
            </button>
            <button wire:click="$set('statusFilter', 'semua')" 
                class="px-4 py-2.5 text-sm font-bold rounded-xl min-h-[44px] transition shrink-0 {{ $statusFilter === 'semua' ? 'bg-slate-700 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua Riwayat
            </button>
        </div>

        <!-- Search Input -->
        <div class="relative w-full md:w-80">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari tiket, ruangan, nama..."
                class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition min-h-[44px]">
            <svg class="w-5 h-5 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
    </div>

    <!-- Ticket Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($requests as $req)
            @php
                $slaExceeded = $req->isSlaExceeded();
                $remainingSec = $req->slaRemainingSeconds();
            @endphp
            <div class="bg-white rounded-2xl border {{ $req->is_cito ? 'border-rose-400 ring-2 ring-rose-300/60 shadow-md' : ($slaExceeded ? 'border-rose-300 shadow-sm' : 'border-slate-200/90 shadow-sm') }} p-6 flex flex-col justify-between hover:shadow-lg transition">
                <div>
                    <!-- Top row: Ticket No, Badges -->
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div>
                            <span class="text-xs font-mono font-bold text-slate-500 block tracking-wide">{{ $req->ticket_no }}</span>
                            <span class="text-lg font-black text-slate-900 tracking-tight">{{ $req->unit->name ?? 'Unit Ruangan' }}</span>
                        </div>
                        <div class="flex flex-col items-end gap-1.5">
                            @if($req->is_cito)
                                <span class="px-2.5 py-0.5 text-xs font-bold rounded-md bg-rose-50 text-rose-700 uppercase border border-rose-200">
                                    BARANG DARURAT
                                </span>
                            @endif
                            @if($req->is_off_schedule)
                                <span class="px-2.5 py-1 text-xs font-bold rounded-lg bg-amber-100 text-amber-800 uppercase border border-amber-300">
                                    Luar Jadwal
                                </span>
                            @endif

                            @if($req->status === 'diajukan')
                                <span class="px-3 py-1 text-xs font-bold rounded-full bg-amber-50 text-amber-800 border border-amber-300">
                                    Diajukan
                                </span>
                            @elseif($req->status === 'diproses')
                                <span class="px-3 py-1 text-xs font-bold rounded-full bg-blue-50 text-blue-700 border border-blue-300">
                                    Diproses
                                </span>
                            @elseif($req->status === 'siap_diambil')
                                <span class="px-3 py-1 text-xs font-bold rounded-full bg-emerald-50 text-emerald-800 border border-emerald-300">
                                    Siap Diambil
                                </span>
                            @elseif($req->status === 'selesai')
                                <span class="px-3 py-1 text-xs font-bold rounded-full bg-slate-100 text-slate-700 border border-slate-300">
                                    Selesai
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Requester Info -->
                    <div class="text-sm text-slate-600 mb-4 space-y-1">
                        <p>Pemohon: <strong class="text-slate-900 font-bold">{{ $req->requester_name }}</strong></p>
                        @if($req->requester_phone)
                            <p class="text-slate-500 text-xs">No. WA: <span class="font-medium text-slate-700">{{ $req->requester_phone }}</span></p>
                        @endif
                        @if($req->is_cito && $req->approved_by_karu)
                            <p class="text-rose-700 font-semibold text-xs">Penyetuju Karu: {{ $req->approved_by_karu }}</p>
                        @endif
                    </div>

                    <!-- Line Items Preview -->
                    <div class="bg-slate-50 rounded-xl p-3.5 mb-4 text-sm border border-slate-200/80">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Barang Diminta ({{ $req->items->count() }}):</p>
                        <ul class="space-y-1.5">
                            @foreach($req->items->take(3) as $item)
                                <li class="flex items-center justify-between text-slate-700">
                                    <span class="truncate max-w-[200px] font-medium">
                                        {{ $item->displayName() }}
                                        @if($item->isCustom())
                                            <span class="text-[10px] font-bold text-amber-700">(Non-Katalog)</span>
                                        @endif
                                    </span>
                                    <span class="font-bold text-slate-900 shrink-0">{{ $item->qty }} {{ $item->displayUnit() }}</span>
                                </li>
                            @endforeach
                            @if($req->items->count() > 3)
                                <li class="text-xs text-slate-500 font-semibold italic pt-0.5">
                                    + {{ $req->items->count() - 3 }} barang lainnya...
                                </li>
                            @endif
                        </ul>
                    </div>

                    <!-- SLA Timer Indicator -->
                    @if(in_array($req->status, ['diajukan', 'diproses']))
                        @php
                            $totalSlaSec = 600; // 10 minutes
                            $progressPercent = $remainingSec !== null 
                                ? max(0, min(100, round((($totalSlaSec - max(0, $remainingSec)) / $totalSlaSec) * 100))) 
                                : 0;
                        @endphp
                        <div class="p-3.5 rounded-xl {{ $slaExceeded ? 'bg-rose-50 border border-rose-300 text-rose-800' : 'bg-slate-50 border border-slate-200 text-slate-700' }} text-sm mb-4 space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 {{ $slaExceeded ? 'animate-bounce text-rose-600' : 'text-amber-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span class="font-bold text-xs {{ $slaExceeded ? 'text-rose-700' : 'text-slate-600' }}">
                                        {{ $slaExceeded ? 'Batas Waktu 10 Menit Terlampaui!' : 'Target Penyiapan 10 Menit' }}
                                    </span>
                                </div>
                                <span class="font-mono font-bold text-xs {{ $slaExceeded ? 'text-rose-700 font-black' : 'text-slate-800' }}">
                                    @if($remainingSec !== null)
                                        @if($remainingSec > 0)
                                            Sisa {{ floor($remainingSec / 60) }}m {{ $remainingSec % 60 }}s
                                        @else
                                            Terlambat {{ floor(abs($remainingSec) / 60) }}m {{ abs($remainingSec) % 60 }}s
                                        @endif
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                            <!-- Progress Bar -->
                            <div class="w-full bg-slate-200 h-2 rounded-full overflow-hidden">
                                <div class="h-2 rounded-full {{ $slaExceeded ? 'bg-rose-600' : ($progressPercent > 70 ? 'bg-amber-500' : 'bg-emerald-500') }}"
                                     style="width: {{ $slaExceeded ? 100 : $progressPercent }}%"></div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Action Buttons (Large, Prominent, Touch & Monitor Friendly with Big Icons) -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-2.5">
                    <button type="button" wire:click="openDetail({{ $req->id }})" 
                        class="px-4 py-3 min-h-[50px] text-sm font-bold text-slate-700 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition border border-slate-300 hover:border-slate-400 inline-flex items-center justify-center gap-2 cursor-pointer shadow-2xs">
                        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>Detail</span>
                    </button>

                    <div class="flex-1 flex items-center justify-end gap-2">
                        @if($req->status === 'diajukan')
                            <button type="button" wire:click="processRequest({{ $req->id }})" 
                                class="w-full py-3 px-4 min-h-[50px] text-sm font-black rounded-xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white shadow-md shadow-blue-600/25 transition inline-flex items-center justify-center gap-2 cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Mulai Proses</span>
                            </button>
                        @elseif($req->status === 'diproses')
                            <button type="button" wire:click="markReady({{ $req->id }})" 
                                class="w-full py-3 px-4 min-h-[50px] text-sm font-black rounded-xl bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white shadow-md shadow-emerald-600/25 transition inline-flex items-center justify-center gap-2 cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Tandai Siap Diambil</span>
                            </button>
                        @elseif($req->status === 'siap_diambil')
                            @if($req->whatsapp_link)
                                <a href="{{ $req->whatsapp_link }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center justify-center gap-2 px-3.5 py-3 min-h-[50px] text-sm font-bold rounded-xl bg-emerald-50 text-emerald-800 hover:bg-emerald-100 border-2 border-emerald-400 shadow-2xs transition"
                                    title="Hubungi pemohon via WhatsApp wa.me">
                                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                    <span>Kirim WA</span>
                                </a>
                            @endif
                            <button type="button" wire:click="completeHandover({{ $req->id }})" 
                                class="w-full py-3 px-4 min-h-[50px] text-sm font-black rounded-xl bg-slate-900 hover:bg-black active:bg-slate-950 text-white shadow-md transition inline-flex items-center justify-center gap-2 cursor-pointer">
                                <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                <span>Serah Terima</span>
                            </button>
                        @elseif($req->status === 'selesai')
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 py-3">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                Selesai
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200/90 p-16 text-center">
                <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <h3 class="text-base font-bold text-slate-800">Tidak Ada Tiket dalam Antrean</h3>
                <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">
                    Semua permintaan barang saat ini sudah diselesaikan atau tidak ada tiket yang sesuai dengan filter pencarian.
                </p>
            </div>
        @endforelse
    </div>

    <!-- Pagination Links -->
    <div class="mt-4">
        {{ $requests->links() }}
    </div>

    <!-- Detail & Handover Modal -->
    @if($showDetailModal && $selectedRequest)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-3xl w-full p-8 space-y-6 my-8">
                <!-- Modal Header -->
                <div class="flex items-start justify-between pb-4 border-b border-slate-200">
                    <div>
                        <div class="flex items-center gap-3">
                            <h2 class="text-xl font-black text-slate-900 tracking-tight">{{ $selectedRequest->ticket_no }}</h2>
                            <span class="px-3 py-1 text-xs font-bold rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-300">
                                {{ $selectedRequest->unit->name ?? 'Unit' }}
                            </span>
                        </div>
                        <p class="text-sm text-slate-500 mt-1">
                            Diajukan pada: <span class="font-medium text-slate-700">{{ $selectedRequest->created_at->format('d/m/Y H:i:s') }}</span>
                        </p>
                    </div>
                    <button type="button" wire:click="closeDetail" class="text-slate-400 hover:text-slate-700 text-2xl p-1 rounded-lg">
                        ✕
                    </button>
                </div>

                <!-- Details Grid -->
                <div class="grid grid-cols-2 gap-5 text-sm bg-slate-50 p-4 rounded-xl border border-slate-200/80">
                    <div>
                        <span class="text-xs uppercase font-bold text-slate-400 block mb-1">Nama Pemohon</span>
                        <p class="font-black text-slate-900 text-base">{{ $selectedRequest->requester_name }}</p>
                    </div>
                    <div>
                        <span class="text-xs uppercase font-bold text-slate-400 block mb-1">No. WhatsApp</span>
                        <p class="font-bold text-slate-800 text-sm">{{ $selectedRequest->requester_phone ?: '-' }}</p>
                    </div>
                    <div>
                        <span class="text-xs uppercase font-bold text-slate-400 block mb-1">Status Tiket</span>
                        <p class="font-bold capitalize text-emerald-700 text-sm">{{ str_replace('_', ' ', $selectedRequest->status) }}</p>
                    </div>
                    <div>
                        <span class="text-xs uppercase font-bold text-slate-400 block mb-1">Petugas Penanggung Jawab</span>
                        <p class="font-bold text-slate-800 text-sm">{{ $selectedRequest->handler->name ?? '-' }}</p>
                    </div>
                </div>

                <!-- CITO Justification -->
                @if($selectedRequest->is_cito)
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-300 text-sm text-rose-800">
                        <p class="font-bold uppercase tracking-wider text-xs text-rose-700 mb-1">Keterangan Barang Darurat</p>
                        <p><strong>Alasan:</strong> {{ $selectedRequest->cito_reason ?: 'Tidak disebutkan' }}</p>
                        <p class="mt-1"><strong>Disetujui oleh Kepala Ruangan (Karu):</strong> {{ $selectedRequest->approved_by_karu ?: '-' }}</p>
                    </div>
                @endif

                <!-- Flash Error Inside Modal -->
                @if(session()->has('error'))
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-300 text-rose-800 text-sm flex items-start gap-3">
                        <span class="text-xl">⚠️</span>
                        <div class="font-semibold">{{ session('error') }}</div>
                    </div>
                @endif

                <!-- Item Breakdown Table -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Daftar Barang & Realisasi Penyerahan</h3>
                        @if($selectedRequest->status !== 'selesai')
                            <span class="text-xs text-slate-500 font-medium">* Jumlah diserahkan dapat disesuaikan jika stok tersedia terbatas (Pemenuhan Sebagian).</span>
                        @endif
                    </div>
                    <div class="overflow-x-auto border border-slate-200 rounded-xl">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 text-xs uppercase font-bold tracking-wider">
                                <tr>
                                    <th class="py-3 px-4">Nama Barang</th>
                                    <th class="py-3 px-4">Kategori</th>
                                    <th class="py-3 px-4 text-right">Diminta</th>
                                    <th class="py-3 px-4 text-right">Stok Gudang</th>
                                    <th class="py-3 px-4 text-center">Realisasi Diserahkan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($selectedRequest->items as $item)
                                    @php
                                        $isCustom = $item->isCustom();
                                        $currentStock = $item->item->stock ?? 0;
                                        $fulfillQty = (int) ($fulfillmentQuantities[$item->id] ?? $item->qty);
                                        $isStockInsufficient = ! $isCustom && $fulfillQty > $currentStock;
                                    @endphp
                                    <tr class="text-slate-700 hover:bg-slate-50/50 {{ $isStockInsufficient && $selectedRequest->status !== 'selesai' ? 'bg-rose-50/50' : '' }}">
                                        <td class="py-3.5 px-4">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <p class="font-bold text-slate-900">{{ $item->displayName() }}</p>
                                                @if($isCustom)
                                                    <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded bg-amber-100 text-amber-800 border border-amber-300">Non-Katalog</span>
                                                @endif
                                            </div>
                                            @if($item->item && $item->item->batch_no)
                                                <p class="text-[11px] text-slate-500 font-mono mt-0.5">
                                                    Batch: {{ $item->item->batch_no }}
                                                    @if($item->item->expired_at)
                                                        &bull; Exp: {{ $item->item->expired_at->format('d/m/Y') }}
                                                    @endif
                                                </p>
                                            @elseif($isCustom && $item->custom_notes)
                                                <p class="text-[11px] text-slate-500 mt-0.5">Ket: {{ $item->custom_notes }}</p>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-slate-500">{{ $item->displayCategory() }}</td>
                                        <td class="py-3.5 px-4 text-right font-black text-slate-900">{{ $item->qty }} {{ $item->displayUnit() }}</td>
                                        <td class="py-3.5 px-4 text-right">
                                            @if($isCustom)
                                                <span class="inline-flex px-2.5 py-1 rounded-md text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                                    Usulan Baru
                                                </span>
                                            @else
                                                <span class="inline-flex px-2.5 py-1 rounded-md text-xs font-bold {{ $currentStock <= ($item->item->min_stock ?? 0) ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-800' }}">
                                                    {{ $currentStock }} {{ $item->displayUnit() }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-center">
                                            @if($selectedRequest->status === 'selesai')
                                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-md text-xs font-black bg-slate-100 text-slate-800 border border-slate-300">
                                                    ✓ {{ $item->qty_fulfilled ?? $item->qty }} {{ $item->displayUnit() }}
                                                </span>
                                            @else
                                                <div class="inline-flex flex-col items-center">
                                                    <input type="number" min="0" wire:model.live="fulfillmentQuantities.{{ $item->id }}"
                                                        class="w-20 text-center py-1.5 px-2 text-sm font-black rounded-lg border {{ $isStockInsufficient ? 'border-rose-500 bg-rose-50 text-rose-700 ring-2 ring-rose-400/30' : 'border-slate-300 bg-white text-slate-900 focus:border-emerald-500' }}">
                                                    @if($isStockInsufficient)
                                                        <span class="text-[10px] font-bold text-rose-600 mt-0.5">Stok kurang!</span>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="pt-5 border-t border-slate-200 flex items-center justify-between gap-3">
                    <button type="button" wire:click="closeDetail" 
                        class="px-5 py-3 min-h-[50px] border border-slate-300 text-slate-700 hover:bg-slate-50 rounded-xl text-sm font-semibold transition cursor-pointer">
                        Tutup
                    </button>

                    <div class="flex items-center gap-3">
                        @if($selectedRequest->status === 'diajukan')
                            <button type="button" wire:click="processRequest({{ $selectedRequest->id }})" 
                                class="px-6 py-3 min-h-[50px] bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white rounded-xl text-sm font-black shadow-md shadow-blue-600/25 transition inline-flex items-center gap-2 cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Mulai Siapkan Pesanan</span>
                            </button>
                        @elseif($selectedRequest->status === 'diproses')
                            <button type="button" wire:click="markReady({{ $selectedRequest->id }})" 
                                class="px-6 py-3 min-h-[50px] bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white rounded-xl text-sm font-black shadow-md shadow-emerald-600/25 transition inline-flex items-center gap-2 cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Tandai Siap Diambil</span>
                            </button>
                        @elseif($selectedRequest->status === 'siap_diambil')
                            @if($selectedRequest->whatsapp_link)
                                <a href="{{ $selectedRequest->whatsapp_link }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 px-5 py-3 min-h-[50px] rounded-xl text-sm font-bold bg-emerald-50 text-emerald-800 hover:bg-emerald-100 border-2 border-emerald-400 transition"
                                    title="Kirim Pesan WhatsApp wa.me">
                                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                    <span>Kirim Chat WA</span>
                                </a>
                            @endif
                            <button type="button" wire:click="completeHandover({{ $selectedRequest->id }})" 
                                class="px-6 py-3 min-h-[50px] bg-slate-900 hover:bg-black active:bg-slate-950 text-white rounded-xl text-sm font-black shadow-md inline-flex items-center gap-2 transition cursor-pointer">
                                <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                <span>Konfirmasi Serah Terima</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
