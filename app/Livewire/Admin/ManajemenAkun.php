<?php

namespace App\Livewire\Admin;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class ManajemenAkun extends Component
{
    use WithPagination;

    public string $search = '';

    public string $roleFilter = '';

    // Modal state
    public bool $showFormModal = false;

    public bool $showPasswordModal = false;

    public ?int $editingUserId = null;

    public ?int $passwordUserId = null;

    // Form fields
    public string $name = '';

    public string $username = '';

    public string $password = '';

    public ?string $currentPasswordDisplay = null;

    public string $role = 'gudang';

    public ?int $unit_id = null;

    public bool $is_active = true;

    // Password modal fields
    public string $new_password = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingRoleFilter(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetValidation();
        $this->editingUserId = null;
        $this->name = '';
        $this->username = '';
        $this->password = '';
        $this->currentPasswordDisplay = null;
        $this->role = 'gudang';
        $this->unit_id = Unit::where('is_active', true)->orderBy('name')->first()?->id;
        $this->is_active = true;
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $this->resetValidation();
        $user = User::findOrFail($id);
        $this->editingUserId = $user->id;
        $this->name = $user->name;
        $this->username = $user->username;
        $this->password = '';
        $this->currentPasswordDisplay = $user->readablePasswordHint();
        $this->role = $user->role;
        $this->unit_id = $user->unit_id;
        $this->is_active = (bool) $user->is_active;
        $this->showFormModal = true;
    }

    public function generatePassword(): void
    {
        $this->password = Str::lower(Str::random(4)).random_int(1000, 9999);
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->editingUserId = null;
        $this->currentPasswordDisplay = null;
        $this->password = '';
    }

    public function openPasswordModal(int $id): void
    {
        $this->resetValidation();
        $this->passwordUserId = $id;
        $this->new_password = '';
        $this->showPasswordModal = true;
    }

    public function closePasswordModal(): void
    {
        $this->showPasswordModal = false;
        $this->passwordUserId = null;
    }

    public function save(): void
    {
        $rules = [
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username,'.$this->editingUserId,
            'role' => 'required|in:super_admin,admin,gudang,unit',
            'is_active' => 'boolean',
        ];

        if ($this->role === 'unit') {
            $rules['unit_id'] = 'required|exists:units,id';
        }

        if (! $this->editingUserId) {
            $rules['password'] = 'required|string|min:6';
        } else {
            $rules['password'] = 'nullable|string|min:6';
        }

        $this->validate($rules, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username ini sudah digunakan.',
            'unit_id.required' => 'Unit ruangan wajib dipilih untuk akun bertipe Unit.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $unitId = $this->role === 'unit' ? $this->unit_id : null;

        if ($this->editingUserId) {
            $user = User::findOrFail($this->editingUserId);
            $data = [
                'name' => $this->name,
                'username' => $this->username,
                'role' => $this->role,
                'unit_id' => $unitId,
                'is_active' => $this->is_active,
            ];

            if (! empty($this->password)) {
                $data['password'] = $this->password;
                $data['password_hint'] = Crypt::encryptString($this->password);
            }

            $user->update($data);
            $pwMsg = ! empty($this->password) ? ' beserta password barunya' : '';
            session()->flash('success', "Akun {$user->name} berhasil diperbarui{$pwMsg}.");
        } else {
            $user = User::create([
                'name' => $this->name,
                'username' => $this->username,
                'password' => $this->password,
                'password_hint' => Crypt::encryptString($this->password),
                'role' => $this->role,
                'unit_id' => $unitId,
                'is_active' => $this->is_active,
            ]);
            session()->flash('success', "Akun {$user->name} berhasil dibuat.");
        }

        $this->closeFormModal();
    }

    public function updatePassword(): void
    {
        $this->validate([
            'new_password' => 'required|string|min:6',
        ], [
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password minimal 6 karakter.',
        ]);

        $user = User::findOrFail($this->passwordUserId);
        $user->update([
            'password' => $this->new_password,
            'password_hint' => Crypt::encryptString($this->new_password),
        ]);

        session()->flash('success', "Password untuk akun {$user->name} berhasil diubah.");
        $this->closePasswordModal();
    }

    public function deleteUser(int $id): void
    {
        if ($id === auth()->id()) {
            session()->flash('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.');

            return;
        }

        $user = User::findOrFail($id);
        $user->delete();
        session()->flash('success', "Akun {$user->name} berhasil dihapus.");
    }

    public function render()
    {
        $query = User::with('unit')->orderBy('name');

        if ($this->roleFilter === 'staff') {
            $query->whereIn('role', ['super_admin', 'admin', 'gudang']);
        } elseif ($this->roleFilter === 'unit') {
            $query->where('role', 'unit');
        }

        if (! empty($this->search)) {
            $term = '%'.trim($this->search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('username', 'like', $term);
            });
        }

        $users = $query->paginate(10);
        $units = Unit::where('is_active', true)->orderBy('name')->get();

        return view('livewire.admin.manajemen-akun', [
            'users' => $users,
            'units' => $units,
        ])->layout('layouts.app', ['title' => 'Manajemen Akun Pengguna']);
    }
}
