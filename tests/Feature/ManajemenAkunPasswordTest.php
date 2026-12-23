<?php

namespace Tests\Feature;

use App\Livewire\Admin\ManajemenAkun;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class ManajemenAkunPasswordTest extends TestCase
{
    use DatabaseTransactions;

    public function test_edit_modal_displays_default_password_and_can_update_password(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin);

        $unit = Unit::create([
            'name' => 'Unit Akun Uji',
            'group' => 'medis',
            'qr_token' => Str::random(32),
            'is_active' => true,
        ]);

        // Simulate existing seeded unit user without password_hint
        $unitUser = User::create([
            'name' => 'Petugas Unit Uji',
            'username' => 'unit_uji_pw',
            'password' => 'unit123',
            'role' => 'unit',
            'unit_id' => $unit->id,
            'is_active' => true,
        ]);

        // Table shows 'Unit: Unit Akun Uji' rather than 'Petugas Gudang'
        // Opening edit modal reveals 'unit123' as currentPasswordDisplay
        Livewire::test(ManajemenAkun::class)
            ->set('search', 'unit_uji_pw')
            ->assertSee('Unit: Unit Akun Uji')
            ->call('openEditModal', $unitUser->id)
            ->assertSet('currentPasswordDisplay', 'unit123')
            ->set('password', 'rahasia2026')
            ->call('save')
            ->assertHasNoErrors();

        $fresh = $unitUser->fresh();
        $this->assertTrue(Hash::check('rahasia2026', $fresh->password));
        $this->assertEquals('unit', $fresh->role);
        $this->assertEquals($unit->id, $fresh->unit_id);

        // Re-opening edit modal shows the newly set password in currentPasswordDisplay
        Livewire::test(ManajemenAkun::class)
            ->call('openEditModal', $unitUser->id)
            ->assertSet('currentPasswordDisplay', 'rahasia2026');
    }

    public function test_edit_modal_without_new_password_keeps_existing_password(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin);

        $unit = Unit::create([
            'name' => 'Unit Keep PW',
            'group' => 'penunjang',
            'qr_token' => Str::random(32),
            'is_active' => true,
        ]);

        $unitUser = User::create([
            'name' => 'Petugas Keep PW',
            'username' => 'unit_keep_pw',
            'password' => 'unit123',
            'role' => 'unit',
            'unit_id' => $unit->id,
            'is_active' => true,
        ]);

        Livewire::test(ManajemenAkun::class)
            ->call('openEditModal', $unitUser->id)
            ->set('name', 'Petugas Keep PW Updated')
            ->set('password', '')
            ->call('save')
            ->assertHasNoErrors();

        $fresh = $unitUser->fresh();
        $this->assertEquals('Petugas Keep PW Updated', $fresh->name);
        $this->assertTrue(Hash::check('unit123', $fresh->password));
        $this->assertEquals('unit', $fresh->role);
    }
}
