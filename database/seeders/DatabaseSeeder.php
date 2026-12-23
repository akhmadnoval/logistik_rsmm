<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\ItemQuota;
use App\Models\Setting;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ─── Users ───
        User::create([
            'name' => 'Super Admin',
            'username' => 'admin',
            'password' => 'admin123',
            'role' => 'super_admin',
        ]);

        User::create([
            'name' => 'Petugas Gudang',
            'username' => 'gudang',
            'password' => 'gudang123',
            'role' => 'gudang',
        ]);

        // ─── 31 Unit Ruangan ───
        $units = [
            // Medis & Rawat Inap (11)
            ['name' => 'IGD', 'group' => 'medis'],
            ['name' => 'ICU', 'group' => 'medis'],
            ['name' => 'VK (Kamar Bersalin)', 'group' => 'medis'],
            ['name' => 'Marwah', 'group' => 'medis'],
            ['name' => 'Arrohmah', 'group' => 'medis'],
            ['name' => 'Roudhoh', 'group' => 'medis'],
            ['name' => 'Arafah 1', 'group' => 'medis'],
            ['name' => 'Arafah 2', 'group' => 'medis'],
            ['name' => 'Prima', 'group' => 'medis'],
            ['name' => 'IBS (Bedah Sentral)', 'group' => 'medis'],
            ['name' => 'Perinatologi', 'group' => 'medis'],

            // Penunjang Medis (9)
            ['name' => 'Radiologi', 'group' => 'penunjang'],
            ['name' => 'Laboratorium', 'group' => 'penunjang'],
            ['name' => 'Farmasi', 'group' => 'penunjang'],
            ['name' => 'Gizi', 'group' => 'penunjang'],
            ['name' => 'CSSD', 'group' => 'penunjang'],
            ['name' => 'Rekam Medis', 'group' => 'penunjang'],
            ['name' => 'Poliklinik', 'group' => 'penunjang'],
            ['name' => 'Kesling', 'group' => 'penunjang'],
            ['name' => 'PPI', 'group' => 'penunjang'],

            // Manajemen & Operasional (11)
            ['name' => 'Fastco', 'group' => 'manajemen'],
            ['name' => 'Laundry', 'group' => 'manajemen'],
            ['name' => 'Keuangan', 'group' => 'manajemen'],
            ['name' => 'Kasir', 'group' => 'manajemen'],
            ['name' => 'SDI (HRD)', 'group' => 'manajemen'],
            ['name' => 'Casemix', 'group' => 'manajemen'],
            ['name' => 'IT', 'group' => 'manajemen'],
            ['name' => 'Teknisi', 'group' => 'manajemen'],
            ['name' => 'Elektromedis', 'group' => 'manajemen'],
            ['name' => 'Logistik', 'group' => 'manajemen'],
            ['name' => 'AIK', 'group' => 'manajemen'],
        ];

        foreach ($units as $unitData) {
            Unit::create([
                ...$unitData,
                'qr_token' => Str::random(32),
            ]);
        }

        // ─── Kategori Barang ───
        $bmhp = ItemCategory::create(['name' => 'BMHP (Bahan Medis Habis Pakai)']);
        $atk = ItemCategory::create(['name' => 'ATK (Alat Tulis Kantor)']);
        $rumahTangga = ItemCategory::create(['name' => 'Rumah Tangga']);
        $cetakan = ItemCategory::create(['name' => 'Cetakan / Formulir']);

        // ─── Sample Items ───
        // BMHP
        Item::create(['category_id' => $bmhp->id, 'name' => 'Sarung Tangan (Gloves) S', 'unit_of_measure' => 'Box', 'stock' => 100, 'min_stock' => 20]);
        Item::create(['category_id' => $bmhp->id, 'name' => 'Sarung Tangan (Gloves) M', 'unit_of_measure' => 'Box', 'stock' => 100, 'min_stock' => 20]);
        Item::create(['category_id' => $bmhp->id, 'name' => 'Sarung Tangan (Gloves) L', 'unit_of_measure' => 'Box', 'stock' => 80, 'min_stock' => 15]);
        Item::create(['category_id' => $bmhp->id, 'name' => 'Masker Medis 3 Ply', 'unit_of_measure' => 'Box', 'stock' => 50, 'min_stock' => 10]);
        Item::create(['category_id' => $bmhp->id, 'name' => 'Kasa Steril 16x16', 'unit_of_measure' => 'Pack', 'stock' => 60, 'min_stock' => 10]);
        Item::create(['category_id' => $bmhp->id, 'name' => 'Kapas Alkohol', 'unit_of_measure' => 'Pack', 'stock' => 40, 'min_stock' => 8]);
        Item::create(['category_id' => $bmhp->id, 'name' => 'Plester / Hypafix', 'unit_of_measure' => 'Roll', 'stock' => 30, 'min_stock' => 5]);
        Item::create(['category_id' => $bmhp->id, 'name' => 'Spuit 3cc', 'unit_of_measure' => 'Box', 'stock' => 50, 'min_stock' => 10]);
        Item::create(['category_id' => $bmhp->id, 'name' => 'Spuit 5cc', 'unit_of_measure' => 'Box', 'stock' => 50, 'min_stock' => 10]);
        Item::create(['category_id' => $bmhp->id, 'name' => 'Spuit 10cc', 'unit_of_measure' => 'Box', 'stock' => 30, 'min_stock' => 5]);
        Item::create(['category_id' => $bmhp->id, 'name' => 'Abocath 18G', 'unit_of_measure' => 'Pcs', 'stock' => 100, 'min_stock' => 20]);
        Item::create(['category_id' => $bmhp->id, 'name' => 'Abocath 20G', 'unit_of_measure' => 'Pcs', 'stock' => 100, 'min_stock' => 20]);
        Item::create(['category_id' => $bmhp->id, 'name' => 'Infus Set Dewasa', 'unit_of_measure' => 'Pcs', 'stock' => 80, 'min_stock' => 15]);
        Item::create(['category_id' => $bmhp->id, 'name' => 'Infus Set Anak', 'unit_of_measure' => 'Pcs', 'stock' => 40, 'min_stock' => 8]);

        // ATK
        Item::create(['category_id' => $atk->id, 'name' => 'Pulpen Hitam', 'unit_of_measure' => 'Pcs', 'stock' => 200, 'min_stock' => 50]);
        Item::create(['category_id' => $atk->id, 'name' => 'Pulpen Biru', 'unit_of_measure' => 'Pcs', 'stock' => 200, 'min_stock' => 50]);
        Item::create(['category_id' => $atk->id, 'name' => 'Pulpen Merah', 'unit_of_measure' => 'Pcs', 'stock' => 100, 'min_stock' => 20]);
        Item::create(['category_id' => $atk->id, 'name' => 'Spidol Whiteboard', 'unit_of_measure' => 'Pcs', 'stock' => 30, 'min_stock' => 5]);
        Item::create(['category_id' => $atk->id, 'name' => 'Kertas HVS A4 70gr', 'unit_of_measure' => 'Rim', 'stock' => 20, 'min_stock' => 5]);
        Item::create(['category_id' => $atk->id, 'name' => 'Amplop Coklat', 'unit_of_measure' => 'Pack', 'stock' => 10, 'min_stock' => 2]);
        Item::create(['category_id' => $atk->id, 'name' => 'Stapler', 'unit_of_measure' => 'Pcs', 'stock' => 10, 'min_stock' => 2]);
        Item::create(['category_id' => $atk->id, 'name' => 'Isi Stapler', 'unit_of_measure' => 'Box', 'stock' => 20, 'min_stock' => 5]);

        // Rumah Tangga — Tisu follows each unit's own scheduled routine day (quota 1/week)
        $tisu = Item::create([
            'category_id' => $rumahTangga->id,
            'name' => 'Tisu',
            'unit_of_measure' => 'Pcs',
            'stock' => 100,
            'min_stock' => 20,
            'available_days' => null,
        ]);

        Item::create(['category_id' => $rumahTangga->id, 'name' => 'Sabun Cuci Tangan', 'unit_of_measure' => 'Botol', 'stock' => 50, 'min_stock' => 10]);
        Item::create(['category_id' => $rumahTangga->id, 'name' => 'Hand Sanitizer', 'unit_of_measure' => 'Botol', 'stock' => 40, 'min_stock' => 8]);
        Item::create(['category_id' => $rumahTangga->id, 'name' => 'Trash Bag Hitam', 'unit_of_measure' => 'Pack', 'stock' => 30, 'min_stock' => 5]);
        Item::create(['category_id' => $rumahTangga->id, 'name' => 'Trash Bag Kuning', 'unit_of_measure' => 'Pack', 'stock' => 30, 'min_stock' => 5]);
        Item::create(['category_id' => $rumahTangga->id, 'name' => 'Pembersih Lantai', 'unit_of_measure' => 'Botol', 'stock' => 20, 'min_stock' => 4]);

        // Cetakan
        Item::create(['category_id' => $cetakan->id, 'name' => 'Lembar Rekam Medis', 'unit_of_measure' => 'Rim', 'stock' => 15, 'min_stock' => 3]);
        Item::create(['category_id' => $cetakan->id, 'name' => 'Formulir Informed Consent', 'unit_of_measure' => 'Rim', 'stock' => 10, 'min_stock' => 2]);
        Item::create(['category_id' => $cetakan->id, 'name' => 'Label Pasien', 'unit_of_measure' => 'Roll', 'stock' => 20, 'min_stock' => 5]);

        // ─── Kuota Tisu (BR-02 & BR-03) ───
        // Global: max 1 pcs per week for all units
        ItemQuota::create([
            'item_id' => $tisu->id,
            'unit_id' => null,
            'max_qty' => 1,
            'period' => 'per_week',
        ]);

        // Radiologi exception: max 3 pcs per week (BR-03)
        $radiologi = Unit::where('name', 'Radiologi')->first();
        if ($radiologi) {
            ItemQuota::create([
                'item_id' => $tisu->id,
                'unit_id' => $radiologi->id,
                'max_qty' => 3,
                'period' => 'per_week',
            ]);
        }

        // ─── Settings ───
        Setting::setValue('wa_gateway_url', 'https://api.fonnte.com/send');
        Setting::setValue('wa_gateway_token', '');
        Setting::setValue('wa_message_template', 'Halo {nama}, pesanan Anda dari unit {unit} dengan nomor tiket {tiket} sudah *SIAP DIAMBIL* di Gudang Logistik. Silakan segera mengambil barang Anda. Terima kasih.');
        Setting::setValue('sla_minutes', '10');

        $this->call(HospitalMasterSeeder::class);
    }
}
