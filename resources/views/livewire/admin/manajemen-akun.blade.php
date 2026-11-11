<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Manajemen Akun Pengguna</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola hak akses akun Petugas Gudang dan Admin Logistik rumah sakit.</p>
        </div>

        <button type="button" wire:click="openCreateModal"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold shadow-xs transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            <span>Tambah Akun Baru</span>
        </button>
    </div>

    <!-- Search Controls -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between gap-4">
        <div class="relative w-full sm:w-80">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau username..."
                class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-300 text-xs focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200 uppercase text-[10px] tracking-wider">
                    <tr>
                        <th class="py-3 px-4 font-semibold">Nama Lengkap</th>
                        <th class="py-3 px-4 font-semibold">Username</th>
                        <th class="py-3 px-4 font-semibold">Hak Akses / Role</th>
                        <th class="py-3 px-4 font-semibold">Status</th>
                        <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-3 px-4 font-bold text-slate-900">
                                {{ $u->name }}
                                @if($u->id === auth()->id())
                                    <span class="ml-1 px-1.5 py-0.2 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">Anda</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-600">
                                @<span>{{ $u->username }}</span>
                            </td>
                            <td class="py-3 px-4">
                                @if($u->role === 'super_admin')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-800">
                                        Super Admin Logistik
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-800">
                                        Petugas Gudang
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                @if($u->is_active)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" wire:click="openPasswordModal({{ $u->id }})"
                                        class="px-2 py-1 text-[11px] font-semibold rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 transition" title="Ganti Password">
                                        Password
                                    </button>

                                    <button type="button" wire:click="openEditModal({{ $u->id }})"
                                        class="p-1 text-slate-500 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition" title="Edit Akun">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>

                                    @if($u->id !== auth()->id())
                                        <button type="button" wire:click="deleteUser({{ $u->id }})" wire:confirm="Hapus akun pengguna {{ $u->name }}?"
                                            class="p-1 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition" title="Hapus Akun">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-xs text-slate-400">
                                Tidak ada data akun pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $users->links() }}
        </div>
    </div>

    <!-- Create / Edit User Modal -->
    @if($showFormModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-md w-full p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-900">
                        {{ $editingUserId ? 'Edit Akun Pengguna' : 'Tambah Akun Pengguna Baru' }}
                    </h3>
                    <button type="button" wire:click="closeFormModal" class="text-slate-400 hover:text-slate-700">✕</button>
                </div>

                <form wire:submit="save" class="space-y-4 text-xs">
                    <div>
                        <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap *</label>
                        <input type="text" wire:model="name" placeholder="Contoh: Ahmad Dahlan, S.Kom"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden">
                        @error('name') <span class="text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Username Login *</label>
                        <input type="text" wire:model="username" placeholder="Contoh: ahmad.gudang"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden font-mono">
                        @error('username') <span class="text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    @if(!$editingUserId)
                        <div>
                            <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Password Awal *</label>
                            <input type="password" wire:model="password" placeholder="Minimal 6 karakter"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden font-mono">
                            @error('password') <span class="text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    @endif

                    <div>
                        <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Hak Akses (Role) *</label>
                        <select wire:model="role"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white focus:border-emerald-500 outline-hidden">
                            <option value="gudang">Petugas Gudang (Antrean & Pengeluaran Darurat)</option>
                            <option value="super_admin">Super Admin (Akses Penuh Semua Modul)</option>
                        </select>
                        @error('role') <span class="text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center pt-1">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" wire:model="is_active" class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                            <span class="text-slate-700 font-semibold">Akun Aktif (Dapat Login)</span>
                        </label>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button" wire:click="closeFormModal"
                            class="px-3.5 py-2 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 font-semibold">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-xs transition">
                            Simpan Akun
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
                    <h3 class="text-sm font-bold text-slate-900">Ubah Password Pengguna</h3>
                    <button type="button" wire:click="closePasswordModal" class="text-slate-400 hover:text-slate-700">✕</button>
                </div>

                <form wire:submit="updatePassword" class="space-y-4 text-xs">
                    <div>
                        <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">Password Baru *</label>
                        <input type="password" wire:model="new_password" placeholder="Minimal 6 karakter"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden font-mono">
                        @error('new_password') <span class="text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button" wire:click="closePasswordModal"
                            class="px-3.5 py-2 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 font-semibold">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl shadow-xs transition">
                            Ubah Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
