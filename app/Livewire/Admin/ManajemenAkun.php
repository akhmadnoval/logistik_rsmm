<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class ManajemenAkun extends Component
{
    use WithPagination;

    public string $search = '';

    // Modal state
    public bool $showFormModal = false;

    public bool $showPasswordModal = false;

    public ?int $editingUserId = null;

    public ?int $passwordUserId = null;

    // Form fields
    public string $name = '';

    public string $username = '';

    public string $password = '';

    public string $role = 'gudang';

    public bool $is_active = true;

    // Password fields
    public string $new_password = '';

    public function updatingSearch(): void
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
        $this->role = 'gudang';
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
        $this->role = $user->role;
        $this->is_active = (bool) $user->is_active;
        $this->showFormModal = true;
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->editingUserId = null;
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
            'role' => 'required|in:super_admin,gudang',
            'is_active' => 'boolean',
        ];

        if (! $this->editingUserId) {
            $rules['password'] = 'required|string|min:6';
        }

        $this->validate($rules, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username ini sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        if ($this->editingUserId) {
            $user = User::findOrFail($this->editingUserId);
            $user->update([
                'name' => $this->name,
                'username' => $this->username,
                'role' => $this->role,
                'is_active' => $this->is_active,
            ]);
            session()->flash('success', "Akun {$user->name} berhasil diperbarui.");
        } else {
            $user = User::create([
                'name' => $this->name,
                'username' => $this->username,
                'password' => $this->password,
                'role' => $this->role,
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
        $query = User::orderBy('name');

        if (! empty($this->search)) {
            $term = '%'.trim($this->search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('username', 'like', $term);
            });
        }

        $users = $query->paginate(10);

        return view('livewire.admin.manajemen-akun', [
            'users' => $users,
        ])->layout('layouts.app', ['title' => 'Manajemen Akun Pengguna']);
    }
}
