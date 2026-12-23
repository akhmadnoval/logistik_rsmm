<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Manajemen Akun Pengguna</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola akun Petugas Gudang, Admin Logistik, dan 31 Akun Login Unit Ruangan.</p>
        </div>

        <button type="button" wire:click="openCreateModal"
            class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[46px] bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-bold shadow-md shadow-emerald-600/20 transition cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            <span>Tambah Akun Baru</span>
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

    <!-- Search & Role Filter Controls -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-xs flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
        <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0">
            <button type="button" wire:click="$set('roleFilter', '')"
                class="px-4 py-2.5 min-h-[44px] text-sm font-bold rounded-xl transition shrink-0 cursor-pointer {{ $roleFilter === '' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua Akun
            </button>
            <button type="button" wire:click="$set('roleFilter', 'staff')"
                class="px-4 py-2.5 min-h-[44px] text-sm font-bold rounded-xl transition shrink-0 cursor-pointer {{ $roleFilter === 'staff' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Admin &amp; Gudang
            </button>
            <button type="button" wire:click="$set('roleFilter', 'unit')"
                class="px-4 py-2.5 min-h-[44px] text-sm font-bold rounded-xl transition shrink-0 cursor-pointer {{ $roleFilter === 'unit' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Akun Unit Ruangan
            </button>
        </div>

        <div class="relative w-full md:w-80">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau username..."
                class="w-full pl-10 pr-4 py-2.5 min-h-[44px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition">
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 uppercase text-xs font-bold tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Nama Lengkap</th>
                        <th class="py-3.5 px-4">Username</th>
                        <th class="py-3.5 px-4">Hak Akses / Role</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-4 px-4 font-bold text-slate-900 text-base">
                                {{ $u->name }}
                                @if($u->id === auth()->id())
                                    <span class="ml-1.5 px-2 py-0.5 rounded-md text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">Anda</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 font-mono text-slate-700 font-semibold">
                                @<span>{{ $u->username }}</span>
                            </td>
                            <td class="py-4 px-4">
                                @if(in_array($u->role, ['super_admin', 'admin'], true))
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold bg-purple-100 text-purple-800 border border-purple-200">
                                        Super Admin Logistik
                                    </span>
                                @elseif($u->role === 'unit')
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        Unit: {{ $u->unit->name ?? 'Belum dipilih' }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                        Petugas Gudang
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                @if($u->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-300">
                                        <span class="w-2 h-2 rounded-full bg-rose-600"></span> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button" wire:click="openPasswordModal({{ $u->id }})"
                                        class="px-3 py-1.5 min-h-[38px] text-xs font-bold rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 transition cursor-pointer" title="Ganti Password">
                                        Password
                                    </button>

                                    <button type="button" wire:click="openEditModal({{ $u->id }})"
                                        class="p-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 border border-slate-200 rounded-lg transition cursor-pointer" title="Edit Akun & Lihat Password">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>

                                    @if($u->id !== auth()->id())
                                        <button type="button" wire:click="deleteUser({{ $u->id }})" wire:confirm="Hapus akun pengguna {{ $u->name }}?"
                                            class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 border border-rose-100 rounded-lg transition cursor-pointer" title="Hapus Akun">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-16 text-center text-sm text-slate-400">
                                Tidak ada data akun pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-slate-100">
            {{ $users->links() }}
        </div>
    </div>

    <!-- Create / Edit User Modal -->
    @if($showFormModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-lg w-full p-6 sm:p-8 space-y-5 my-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">
                            {{ $editingUserId ? 'Edit Akun & Pengaturan Password' : 'Tambah Akun Pengguna Baru' }}
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">Kelola identitas akun, hak akses, dan kata sandi login.</p>
                    </div>
                    <button type="button" wire:click="closeFormModal" class="text-slate-400 hover:text-slate-700 text-2xl p-1">✕</button>
                </div>

                <form wire:submit="save" class="space-y-4 text-sm">
                    <div>
                        <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap *</label>
                        <input type="text" wire:model="name" placeholder="Contoh: Ahmad Dahlan, S.Kom"
                            class="w-full px-4 py-3 min-h-[46px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                        @error('name') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Username Login *</label>
                        <input type="text" wire:model="username" placeholder="Contoh: unit_igd atau ahmad.gudang"
                            class="w-full px-4 py-3 min-h-[46px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden font-mono">
                        @error('username') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 {{ $role === 'unit' ? 'sm:grid-cols-2' : '' }} gap-4">
                        <div>
                            <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Hak Akses (Role) *</label>
                            <select wire:model.live="role"
                                class="w-full px-4 py-3 min-h-[46px] rounded-xl border border-slate-300 text-sm bg-white focus:border-emerald-500 outline-hidden">
                                <option value="gudang">Petugas Gudang</option>
                                <option value="super_admin">Super Admin Logistik</option>
                                <option value="unit">Akun Unit Ruangan</option>
                            </select>
                            @error('role') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>

                        @if($role === 'unit')
                            <div>
                                <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Terhubung ke Unit *</label>
                                <select wire:model="unit_id"
                                    class="w-full px-4 py-3 min-h-[46px] rounded-xl border border-slate-300 text-sm bg-white focus:border-emerald-500 outline-hidden">
                                    <option value="">-- Pilih Unit --</option>
                                    @foreach($units as $unitOption)
                                        <option value="{{ $unitOption->id }}">{{ $unitOption->name }}</option>
                                    @endforeach
                                </select>
                                @error('unit_id') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                            </div>
                        @endif
                    </div>

                    <!-- Password Inspection & Update Box -->
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                        @if($editingUserId)
                            <div x-data="{ showCurrentPw: false }">
                                <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1">Password Saat Ini</label>
                                @if($currentPasswordDisplay)
                                    <div class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl bg-white border border-slate-300">
                                        <span class="font-mono text-sm font-bold text-slate-900" x-text="showCurrentPw ? @js($currentPasswordDisplay) : '••••••••'">••••••••</span>
                                        <button type="button" @click="showCurrentPw = !showCurrentPw"
                                            class="px-2.5 py-1 text-xs font-bold rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 cursor-pointer">
                                            <span x-text="showCurrentPw ? 'Sembunyi' : 'Lihat'">Lihat</span>
                                        </button>
                                    </div>
                                @else
                                    <div class="px-3.5 py-2.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 font-medium">
                                        Password sudah diubah secara terenkripsi sebelum fitur ini aktif. Isi kolom di bawah jika ingin memperbarui password.
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div x-data="{ showNewPw: false }">
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider">
                                    {{ $editingUserId ? 'Perbarui Password (Opsional)' : 'Password Awal *' }}
                                </label>
                                <button type="button" wire:click="generatePassword"
                                    class="text-xs font-bold text-emerald-700 hover:text-emerald-800 hover:underline cursor-pointer">
                                    Buat Password Acak
                                </button>
                            </div>
                            <div class="relative">
                                <input :type="showNewPw ? 'text' : 'password'" wire:model="password"
                                    placeholder="{{ $editingUserId ? 'Kosongkan jika tidak ingin mengubah password' : 'Minimal 6 karakter' }}"
                                    class="w-full px-4 py-3 pr-20 min-h-[46px] rounded-xl border border-slate-300 text-sm bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden font-mono">
                                <button type="button" @click="showNewPw = !showNewPw"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 px-2 py-1 text-xs font-bold text-slate-500 hover:text-slate-800 cursor-pointer">
                                    <span x-text="showNewPw ? 'Sembunyi' : 'Lihat'">Lihat</span>
                                </button>
                            </div>
                            @error('password') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="flex items-center pt-1">
                        <label class="flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" wire:model="is_active" class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                            <span class="text-slate-800 font-bold text-sm">Akun Aktif (Dapat Login)</span>
                        </label>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" wire:click="closeFormModal"
                            class="px-5 py-2.5 min-h-[46px] border border-slate-300 text-slate-700 rounded-xl hover:bg-slate-50 font-semibold text-sm transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-6 py-2.5 min-h-[46px] bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md shadow-emerald-600/20 text-sm transition cursor-pointer">
                            {{ $editingUserId ? 'Simpan Perubahan' : 'Simpan Akun' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Change Password Modal -->
    @if($showPasswordModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-sm w-full p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Ubah Password Pengguna</h3>
                    <button type="button" wire:click="closePasswordModal" class="text-slate-400 hover:text-slate-700 text-xl">✕</button>
                </div>

                <form wire:submit="updatePassword" class="space-y-4 text-sm">
                    <div x-data="{ showModalPw: false }">
                        <label class="block font-bold text-xs text-slate-700 uppercase tracking-wider mb-1.5">Password Baru *</label>
                        <div class="relative">
                            <input :type="showModalPw ? 'text' : 'password'" wire:model="new_password" placeholder="Minimal 6 karakter"
                                class="w-full px-4 py-3 pr-20 min-h-[46px] rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden font-mono">
                            <button type="button" @click="showModalPw = !showModalPw"
                                class="absolute right-3 top-1/2 -translate-y-1/2 px-2 py-1 text-xs font-bold text-slate-500 hover:text-slate-800 cursor-pointer">
                                <span x-text="showModalPw ? 'Sembunyi' : 'Lihat'">Lihat</span>
                            </button>
                        </div>
                        @error('new_password') <span class="text-rose-500 mt-1 block font-semibold text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button" wire:click="closePasswordModal"
                            class="px-4 py-2.5 min-h-[44px] border border-slate-300 text-slate-700 rounded-xl hover:bg-slate-50 font-semibold text-sm">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2.5 min-h-[44px] bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl shadow-xs transition text-sm">
                            Ubah Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
