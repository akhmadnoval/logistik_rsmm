<?php

namespace App\Livewire\Admin;

use App\Models\Unit;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class MasterUnit extends Component
{
    use WithPagination;

    public string $search = '';

    public string $groupFilter = '';

    // Modal state
    public bool $showFormModal = false;

    public bool $showQrModal = false;

    public ?int $editingUnitId = null;

    public ?Unit $selectedUnit = null;

    // Form fields
    public string $name = '';

    public string $group = 'medis';

    public bool $is_active = true;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingGroupFilter(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetValidation();
        $this->editingUnitId = null;
        $this->name = '';
        $this->group = 'medis';
        $this->is_active = true;
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $this->resetValidation();
        $unit = Unit::findOrFail($id);
        $this->editingUnitId = $unit->id;
        $this->name = $unit->name;
        $this->group = $unit->group;
        $this->is_active = (bool) $unit->is_active;
        $this->showFormModal = true;
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->editingUnitId = null;
    }

    public function openQrModal(int $id): void
    {
        $this->selectedUnit = Unit::findOrFail($id);
        $this->showQrModal = true;
    }

    public function closeQrModal(): void
    {
        $this->showQrModal = false;
        $this->selectedUnit = null;
    }

    public function regenerateQrToken(int $id): void
    {
        $unit = Unit::findOrFail($id);
        $unit->update([
            'qr_token' => Str::random(32),
        ]);

        $this->selectedUnit = $unit->fresh();
        session()->flash('success', "Token QR Meja untuk unit {$unit->name} berhasil diperbarui.");
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:100|unique:units,name,'.$this->editingUnitId,
            'group' => 'required|in:medis,penunjang,manajemen',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Nama unit ruangan wajib diisi.',
            'name.unique' => 'Nama unit ruangan sudah ada.',
            'group.required' => 'Kelompok unit wajib dipilih.',
        ]);

        if ($this->editingUnitId) {
            $unit = Unit::findOrFail($this->editingUnitId);
            $unit->update([
                'name' => $this->name,
                'group' => $this->group,
                'is_active' => $this->is_active,
            ]);
            session()->flash('success', "Unit {$unit->name} berhasil diperbarui.");
        } else {
            $unit = Unit::create([
                'name' => $this->name,
                'group' => $this->group,
                'qr_token' => Str::random(32),
                'is_active' => $this->is_active,
            ]);
            session()->flash('success', "Unit {$unit->name} berhasil ditambahkan beserta QR token meja.");
        }

        $this->closeFormModal();
    }

    public function render()
    {
        $query = Unit::withCount('requests')->orderBy('group')->orderBy('name');

        if (! empty($this->groupFilter)) {
            $query->where('group', $this->groupFilter);
        }

        if (! empty($this->search)) {
            $term = '%'.trim($this->search).'%';
            $query->where('name', 'like', $term);
        }

        $units = $query->paginate(15);

        return view('livewire.admin.master-unit', [
            'units' => $units,
        ])->layout('layouts.app', ['title' => 'Master Unit Ruangan & QR']);
    }
}
