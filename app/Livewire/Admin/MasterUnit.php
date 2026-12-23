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

    public string $scheduleFilter = '';

    // Modal state
    public bool $showFormModal = false;

    public ?int $editingUnitId = null;

    // Form fields
    public string $name = '';

    public string $group = 'medis';

    public array $schedule_days = [1];

    public bool $allowMultiDay = false;

    public bool $is_active = true;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingGroupFilter(): void
    {
        $this->resetPage();
    }

    public function updatingScheduleFilter(): void
    {
        $this->resetPage();
    }

    public function toggleScheduleFilter(string $day): void
    {
        $this->scheduleFilter = ($this->scheduleFilter === $day) ? '' : $day;
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetValidation();
        $this->editingUnitId = null;
        $this->name = '';
        $this->group = 'medis';
        $this->schedule_days = [1];
        $this->allowMultiDay = false;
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
        $this->schedule_days = $unit->effectiveScheduleDays();
        $this->allowMultiDay = count($this->schedule_days) > 1;
        $this->is_active = (bool) $unit->is_active;
        $this->showFormModal = true;
    }

    public function selectScheduleDay(int $day): void
    {
        if ($day < 1 || $day > 6) {
            return;
        }

        if ($this->allowMultiDay) {
            if (in_array($day, $this->schedule_days, true)) {
                if (count($this->schedule_days) > 1) {
                    $this->schedule_days = array_values(array_diff($this->schedule_days, [$day]));
                }
            } else {
                $this->schedule_days[] = $day;
                sort($this->schedule_days);
            }
        } else {
            $this->schedule_days = [$day];
        }
    }

    public function toggleAllowMultiDay(): void
    {
        $this->allowMultiDay = ! $this->allowMultiDay;
        if (! $this->allowMultiDay && count($this->schedule_days) > 1) {
            $this->schedule_days = [$this->schedule_days[0]];
        }
    }

    public function updateScheduleDay(int $unitId, int $day): void
    {
        if ($day < 1 || $day > 6) {
            return;
        }

        $unit = Unit::findOrFail($unitId);
        $unit->update(['schedule_days' => [$day]]);

        $dayNames = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];
        session()->flash('success', "Jadwal rutin unit {$unit->name} berhasil dipindah ke hari {$dayNames[$day]}.");
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->editingUnitId = null;
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:100|unique:units,name,'.$this->editingUnitId,
            'group' => 'required|in:medis,penunjang,manajemen',
            'schedule_days' => 'required|array|min:1',
            'schedule_days.*' => 'integer|min:1|max:6',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Nama unit ruangan wajib diisi.',
            'name.unique' => 'Nama unit ruangan sudah ada.',
            'group.required' => 'Kelompok unit wajib dipilih.',
            'schedule_days.required' => 'Minimal pilih 1 hari jadwal rutin untuk unit ini.',
            'schedule_days.min' => 'Minimal pilih 1 hari jadwal rutin untuk unit ini.',
        ]);

        $days = array_values(array_unique(array_map('intval', $this->schedule_days)));
        sort($days);

        if ($this->editingUnitId) {
            $unit = Unit::findOrFail($this->editingUnitId);
            $unit->update([
                'name' => $this->name,
                'group' => $this->group,
                'schedule_days' => $days,
                'is_active' => $this->is_active,
            ]);
            session()->flash('success', "Unit {$unit->name} berhasil diperbarui.");
        } else {
            $unit = Unit::create([
                'name' => $this->name,
                'group' => $this->group,
                'qr_token' => Str::random(32),
                'schedule_days' => $days,
                'is_active' => $this->is_active,
            ]);
            session()->flash('success', "Unit {$unit->name} berhasil ditambahkan.");
        }

        $this->closeFormModal();
    }

    public function render()
    {
        $query = Unit::withCount('requests')->with('users')->orderBy('group')->orderBy('name');

        if (! empty($this->groupFilter)) {
            $query->where('group', $this->groupFilter);
        }

        if (! empty($this->scheduleFilter)) {
            $query->whereJsonContains('schedule_days', (int) $this->scheduleFilter);
        }

        if (! empty($this->search)) {
            $term = '%'.trim($this->search).'%';
            $query->where('name', 'like', $term);
        }

        $units = $query->paginate(35);

        $allActiveUnits = Unit::where('is_active', true)->get();
        $scheduleSummary = [];
        for ($d = 1; $d <= 6; $d++) {
            $scheduleSummary[$d] = $allActiveUnits->filter(fn (Unit $u) => in_array($d, $u->effectiveScheduleDays(), true))->count();
        }

        return view('livewire.admin.master-unit', [
            'units' => $units,
            'scheduleSummary' => $scheduleSummary,
            'totalActiveUnits' => $allActiveUnits->count(),
        ])->layout('layouts.app', ['title' => 'Master Unit Ruangan & Jadwal']);
    }
}
