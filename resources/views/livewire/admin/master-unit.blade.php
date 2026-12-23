<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Master 31 Unit Ruangan &amp; QR Portal</h1>
            <p class="text-sm text-slate-500 mt-1">Gunakan 1 QR Code Portal Tunggal untuk semua unit, lalu setiap ruangan masuk dengan akun unit masing-masing.</p>
        </div>

        <button type="button" wire:click="openCreateModal"
            class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[46px] bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-bold shadow-md shadow-emerald-600/20 transition cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Unit Ruangan</span>
        </button>
    </div>

    <!-- Single Portal QR Banner (1 QR untuk Semua Unit) -->
    <div class="bg-white rounded-2xl border border-emerald-200/90 shadow-sm p-6 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="flex flex-col sm:flex-row items-center gap-5 text-center sm:text-left">
            <div class="p-3 bg-white rounded-2xl border-2 border-emerald-600 shadow-xs shrink-0">
                <img src="{{ route('admin.portal.qr') }}" alt="QR Portal Permintaan Barang Ruangan" class="w-28 h-28">
            </div>
            <div class="space-y-1.5">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    1 QR UNTUK SEMUA UNIT RUANGAN
                </span>
                <h2 class="text-lg font-black text-slate-900">QR Code Portal Permintaan Barang</h2>
                <p class="text-sm text-slate-600 max-w-xl">
                    Tempelkan 1 QR Code ini di area layanan atau papan informasi. Saat di-scan, perawat akan diarahkan ke halaman login khusus unit dan langsung masuk ke form pengajuan ruangannya.
                </p>
                <p class="text-xs font-mono text-emerald-700 bg-emerald-50/70 px-3 py-1.5 rounded-lg border border-emerald-100 inline-block">
                    {{ route('ruangan.portal.login') }}
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
            <a href="{{ route('ruangan.portal.login') }}" target="_blank"
                class="inline-flex items-center gap-2 px-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-bold transition">
                <span>Buka Halaman Login Unit</span>
                <span>&rarr;</span>
            </a>
            <a href="{{ route('admin.portal.qr') }}" download="QR-Portal-Logistik-RSMM.svg"
                class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[44px] rounded-xl bg-slate-900 hover:bg-black text-white text-sm font-bold shadow-xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Download QR Portal (.svg)</span>
            </a>
        </div>
    </div>

    @if(session()->has('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-sm font-semibold">
            ✓ {{ session('success') }}
        </div>
    @endif

    <!-- Manajemen Distribusi Jadwal Mingguan (Senin - Sabtu) -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-slate-900">Manajemen Jadwal Rutin per Hari ({{ $totalActiveUnits }} Unit Aktif)</h2>
                <p class="text-xs text-slate-500">Klik kartu hari untuk memfilter, atau ubah langsung hari pada kolom <strong>Jadwal Rutin</strong> di tabel untuk memindahkan unit.</p>
            </div>
            @if($scheduleFilter !== '')
                <button type="button" wire:click="$set('scheduleFilter', '')"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition cursor-pointer shrink-0">
                    Tampilkan Semua Hari
                </button>
            @endif
        </div>

        @php
            $workDays = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];
        @endphp
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            @foreach($workDays as $dayNum => $dayName)
                @php
                    $isSelectedDay = $scheduleFilter === (string) $dayNum;
                @endphp
                <button type="button" wire:click="toggleScheduleFilter('{{ $dayNum }}')"
                    class="p-3.5 rounded-xl border text-left transition cursor-pointer {{ $isSelectedDay ? 'bg-emerald-600 text-white border-emerald-700 shadow-sm' : 'bg-slate-50/70 hover:bg-emerald-50/50 border-slate-200 text-slate-800' }}">
                    <span class="block text-xs font-bold uppercase tracking-wider {{ $isSelectedDay ? 'text-emerald-100' : 'text-slate-500' }}">
                        {{ $dayName }}
                    </span>
                    <span class="block text-2xl font-black mt-1">
                        {{ $scheduleSummary[$dayNum] ?? 0 }}
                        <span class="text-xs font-semibold {{ $isSelectedDay ? 'text-emerald-100' : 'text-slate-500' }}">unit</span>
                    </span>
                </button>
            @endforeach
        </div>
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
                        <th class="py-3.5 px-4">Jadwal Rutin</th>
                        <th class="py-3.5 px-4">Akun Login Unit</th>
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
                            <td class="py-4 px-4">
                                <button type="button" wire:click="openEditModal({{ $unit->id }})"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-100 transition cursor-pointer"
                                    title="Klik untuk pindah hari jadwal unit">
                                    <span>📅 {{ $unit->formattedScheduleDays() }}</span>
                                </button>
                            </td>
                            <td class="py-4 px-4">
                                @php
                                    $unitUser = $unit->users->firstWhere('role', 'unit');
                                @endphp
                                @if($unitUser)
                                    <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800 border border-slate-200">
                                        {{ $unitUser->username }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">Belum ada akun</span>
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
                                <button type="button" wire:click="openEditModal({{ $unit->id }})"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 border border-slate-200 rounded-xl transition cursor-pointer text-xs font-bold" title="Edit Unit & Pindah Hari">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    <span>Edit / Pindah</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-16 text-center text-sm text-slate-400">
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
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-lg w-full p-8 space-y-5 my-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">
                            {{ $editingUnitId ? 'Edit Unit & Pindah Hari Jadwal' : 'Tambah Unit Ruangan Baru' }}
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">Atur informasi unit dan tentukan hari jadwal pengajuan rutinnya.</p>
                    </div>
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

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <label class="block font-bold text-xs text-slate-800 uppercase tracking-wider">
                                Pindah / Pilih Hari Jadwal Rutin *
                            </label>
                            <label class="inline-flex items-center gap-1.5 cursor-pointer text-xs font-semibold text-slate-600">
                                <input type="checkbox" wire:click="toggleAllowMultiDay" {{ $allowMultiDay ? 'checked' : '' }}
                                    class="rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                                <span>Multi-hari</span>
                            </label>
                        </div>
                        <p class="text-xs text-slate-500">
                            {{ $allowMultiDay ? 'Pilih beberapa hari jadwal pengajuan rutin untuk unit ini.' : 'Klik salah satu hari di bawah untuk memindahkan jadwal unit ini:' }}
                        </p>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach([1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'] as $dNum => $dLabel)
                                @php
                                    $isDayActive = in_array($dNum, array_map('intval', $schedule_days), true);
                                @endphp
                                <button type="button" wire:click="selectScheduleDay({{ $dNum }})"
                                    class="p-2.5 rounded-xl border text-left transition cursor-pointer {{ $isDayActive ? 'bg-emerald-600 text-white border-emerald-700 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-emerald-50' }}">
                                    <span class="flex items-center justify-between text-xs font-bold">
                                        <span>{{ $dLabel }}</span>
                                        @if($isDayActive)
                                            <span>✓</span>
                                        @endif
                                    </span>
                                    <span class="block text-[11px] mt-0.5 {{ $isDayActive ? 'text-emerald-100' : 'text-slate-400' }}">
                                        {{ $scheduleSummary[$dNum] ?? 0 }} unit
                                    </span>
                                </button>
                            @endforeach
                        </div>
                        @error('schedule_days') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center pt-1">
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" wire:model="is_active" class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                            <span class="text-slate-800 font-bold text-sm">Unit Aktif (dapat mengajukan barang)</span>
                        </label>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" wire:click="closeFormModal"
                            class="px-5 py-2.5 min-h-[48px] border border-slate-300 text-slate-700 rounded-xl hover:bg-slate-50 font-semibold text-sm transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-6 py-2.5 min-h-[48px] bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md shadow-emerald-600/20 text-sm transition cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>