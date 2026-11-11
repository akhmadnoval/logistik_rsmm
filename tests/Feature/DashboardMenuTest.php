<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DashboardMenuTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/login');

        $response = $this->get('/gudang');
        $response->assertRedirect('/login');
    }

    public function test_gudang_user_can_access_logistics_menus(): void
    {
        $gudangUser = User::factory()->create([
            'role' => 'gudang',
        ]);

        $this->actingAs($gudangUser);

        $this->get('/gudang')->assertStatus(200);
        $this->get('/gudang/pengeluaran-darurat')->assertStatus(200);
        $this->get('/gudang/logbook')->assertStatus(200);

        // Petugas gudang tunggal dapat mengakses dashboard dan modul manajemen logistik
        $this->get('/admin')->assertStatus(200);
        $this->get('/admin/items')->assertStatus(200);
        $this->get('/admin/laporan')->assertStatus(200);
    }

    public function test_super_admin_can_access_all_dashboard_menus(): void
    {
        $admin = User::factory()->create([
            'role' => 'super_admin',
        ]);

        $this->actingAs($admin);

        $routes = [
            '/admin',
            '/admin/units',
            '/admin/items',
            '/admin/barang-masuk',
            '/admin/aset-aspak',
            '/admin/whatsapp',
            '/admin/laporan',
            '/admin/akun',
            '/gudang',
            '/gudang/pengeluaran-darurat',
            '/gudang/logbook',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
        }
    }
}
