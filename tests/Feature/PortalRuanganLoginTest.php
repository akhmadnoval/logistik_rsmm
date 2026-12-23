<?php

namespace Tests\Feature;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class PortalRuanganLoginTest extends TestCase
{
    use DatabaseTransactions;

    public function test_portal_ruangan_login_page_is_accessible(): void
    {
        $response = $this->get(route('ruangan.portal.login'));

        $response->assertStatus(200);
        $response->assertSee('Permintaan Barang Unit');
        $response->assertSee('Username Unit');
    }

    public function test_unit_user_can_login_via_portal_and_is_redirected_to_unit_form(): void
    {
        $unit = Unit::create([
            'name' => 'Unit Uji Portal',
            'group' => 'medis',
            'qr_token' => Str::random(32),
            'is_active' => true,
        ]);

        $unitUser = User::create([
            'name' => 'Petugas Unit Uji',
            'username' => 'unit_uji_portal',
            'password' => 'unit123',
            'role' => 'unit',
            'unit_id' => $unit->id,
            'is_active' => true,
        ]);

        $response = $this->post(route('ruangan.portal.login.submit'), [
            'username' => 'unit_uji_portal',
            'password' => 'unit123',
        ]);

        $this->assertAuthenticatedAs($unitUser, 'unit');
        $response->assertRedirect(route('ruangan.form', ['token' => $unit->qr_token]));
    }

    public function test_unit_user_cannot_login_with_invalid_password(): void
    {
        $unit = Unit::create([
            'name' => 'Unit Uji Portal 2',
            'group' => 'medis',
            'qr_token' => Str::random(32),
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Petugas Unit Uji 2',
            'username' => 'unit_uji_portal_2',
            'password' => 'unit123',
            'role' => 'unit',
            'unit_id' => $unit->id,
            'is_active' => true,
        ]);

        $response = $this->post(route('ruangan.portal.login.submit'), [
            'username' => 'unit_uji_portal_2',
            'password' => 'salah_password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('username');
    }

    public function test_unit_user_can_logout_from_portal(): void
    {
        $unit = Unit::create([
            'name' => 'Unit Uji Logout',
            'group' => 'medis',
            'qr_token' => Str::random(32),
            'is_active' => true,
        ]);

        $unitUser = User::create([
            'name' => 'Petugas Logout',
            'username' => 'unit_logout_test',
            'password' => 'unit123',
            'role' => 'unit',
            'unit_id' => $unit->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($unitUser, 'unit')->post(route('ruangan.portal.logout'));

        $this->assertGuest('unit');
        $response->assertRedirect(route('ruangan.portal.login'));
    }

    public function test_single_portal_qr_svg_endpoint_returns_svg(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);

        $response = $this->actingAs($admin)->get(route('admin.portal.qr'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'image/svg+xml');
    }

    public function test_admin_or_gudang_cannot_login_via_portal_ruangan(): void
    {
        User::create([
            'name' => 'Admin Test Portal',
            'username' => 'admin_portal_block',
            'password' => 'admin123',
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $response = $this->post(route('ruangan.portal.login.submit'), [
            'username' => 'admin_portal_block',
            'password' => 'admin123',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('username');
    }

    public function test_unit_user_cannot_login_via_petugas_login(): void
    {
        $unit = Unit::create([
            'name' => 'Unit Block Admin Login',
            'group' => 'medis',
            'qr_token' => Str::random(32),
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Petugas Unit Block',
            'username' => 'unit_block_admin_login',
            'password' => 'unit123',
            'role' => 'unit',
            'unit_id' => $unit->id,
            'is_active' => true,
        ]);

        $response = $this->post(route('login'), [
            'username' => 'unit_block_admin_login',
            'password' => 'unit123',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('username');
    }

    public function test_unit_portal_login_does_not_overwrite_admin_session(): void
    {
        $admin = User::create([
            'name' => 'Admin Concurrent Test',
            'username' => 'admin_concurrent_test',
            'password' => 'admin123',
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $unit = Unit::create([
            'name' => 'Unit Concurrent Test',
            'group' => 'medis',
            'qr_token' => Str::random(32),
            'is_active' => true,
        ]);

        $unitUser = User::create([
            'name' => 'Unit Concurrent User',
            'username' => 'unit_concurrent_test',
            'password' => 'unit123',
            'role' => 'unit',
            'unit_id' => $unit->id,
            'is_active' => true,
        ]);

        // Admin logs in on web guard
        $this->post(route('login'), [
            'username' => 'admin_concurrent_test',
            'password' => 'admin123',
        ])->assertRedirect();
        $this->assertAuthenticatedAs($admin, 'web');

        // Unit logs in on unit guard in another tab
        $this->post(route('ruangan.portal.login.submit'), [
            'username' => 'unit_concurrent_test',
            'password' => 'unit123',
        ])->assertRedirect(route('ruangan.form', ['token' => $unit->qr_token]));

        // Both guards remain independently authenticated; admin still accesses /admin/kapasitas-unit
        $this->assertAuthenticatedAs($admin, 'web');
        $this->assertAuthenticatedAs($unitUser, 'unit');
        $this->get('/admin/kapasitas-unit')->assertStatus(200);
    }
}
