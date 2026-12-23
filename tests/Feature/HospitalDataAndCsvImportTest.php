<?php

namespace Tests\Feature;

use App\Livewire\Admin\AsetAspak;
use App\Livewire\Admin\MasterBarang;
use App\Models\Asset;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\StockMovement;
use App\Models\StockReceipt;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\HospitalMasterSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class HospitalDataAndCsvImportTest extends TestCase
{
    use DatabaseTransactions;

    private function createAdminUser(): User
    {
        return User::create([
            'name' => 'Admin Import Test',
            'username' => 'admin_import_'.Str::random(6),
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    public function test_hospital_master_seeder_populates_assets_and_bmhp_batch_expiry_idempotently(): void
    {
        (new HospitalMasterSeeder)->run();
        $assetsFirstRun = Asset::count();
        $itemsFirstRun = Item::count();

        $this->assertGreaterThanOrEqual(12, $assetsFirstRun);
        $this->assertDatabaseHas('assets', [
            'inventory_no' => 'INV-ASPAK-RSMM-2026-0001',
            'loan_status' => 'tersedia',
            'condition' => 'baik',
        ]);

        $bmhpWithExpiry = Item::whereNotNull('batch_no')->whereNotNull('expired_at')->count();
        $this->assertGreaterThanOrEqual(14, $bmhpWithExpiry);

        $firstActiveItem = Item::where('stock', '>', 0)->firstOrFail();
        $this->assertTrue(StockReceipt::where('item_id', $firstActiveItem->id)->exists());
        $this->assertTrue(StockMovement::where('item_id', $firstActiveItem->id)->exists());

        (new HospitalMasterSeeder)->run();
        $this->assertSame($assetsFirstRun, Asset::count());
        $this->assertSame($itemsFirstRun, Item::count());
    }

    public function test_master_barang_can_download_template_and_import_csv(): void
    {
        $admin = $this->createAdminUser();
        $category = ItemCategory::firstOrCreate(['name' => 'Barang Habis Pakai Medis (BMHP)']);

        $existingItem = Item::create([
            'category_id' => $category->id,
            'name' => 'Item Import Lama Test',
            'unit_of_measure' => 'Pcs',
            'stock' => 10,
            'min_stock' => 5,
            'is_active' => true,
            'condition' => 'baik',
        ]);

        $staleItem = Item::create([
            'category_id' => $category->id,
            'name' => 'Item Dummy Lama Tidak Terpakai',
            'unit_of_measure' => 'Box',
            'stock' => 2,
            'min_stock' => 1,
            'is_active' => true,
            'condition' => 'baik',
        ]);

        Livewire::actingAs($admin)
            ->test(MasterBarang::class)
            ->call('downloadTemplate')
            ->assertFileDownloaded('template-master-barang-rsmm.csv');

        $csvContent = "\xEF\xBB\xBF".implode("\n", [
            'nama_barang;kategori;satuan;stok;min_stok;no_batch;expired_at;kondisi',
            'Item Import Baru Test;Alat Kesehatan Habis Pakai (Test);Box;45;10;BATCH-RS-01;2028-11-30;baik',
            'Item Import Lama Test;Barang Habis Pakai Medis (BMHP);Pcs;25;8;BATCH-UPD-02;2027-05-15;baik',
        ]);

        $file = UploadedFile::fake()->createWithContent('katalog-rs.csv', $csvContent);

        Livewire::actingAs($admin)
            ->test(MasterBarang::class)
            ->call('openImportModal')
            ->set('csvFile', $file)
            ->set('replaceExisting', true)
            ->call('importCsv')
            ->assertHasNoErrors();

        $newItem = Item::where('name', 'Item Import Baru Test')->firstOrFail();
        $this->assertSame(45, $newItem->stock);
        $this->assertSame('Box', $newItem->unit_of_measure);
        $this->assertSame('BATCH-RS-01', $newItem->batch_no);
        $this->assertTrue(StockReceipt::where('item_id', $newItem->id)->where('qty', 45)->exists());

        $existingItem->refresh();
        $this->assertSame(25, $existingItem->stock);
        $this->assertTrue(StockMovement::where('item_id', $existingItem->id)->where('type', 'adjustment')->where('qty', 15)->exists());

        $this->assertDatabaseMissing('items', ['id' => $staleItem->id]);
    }

    public function test_master_barang_delete_item_deletes_unused_and_deactivates_referenced_items(): void
    {
        $admin = $this->createAdminUser();
        $category = ItemCategory::firstOrCreate(['name' => 'Alat Tulis Kantor (ATK)']);

        $unusedItem = Item::create([
            'category_id' => $category->id,
            'name' => 'Barang Tanpa Riwayat Test',
            'unit_of_measure' => 'Pcs',
            'stock' => 5,
            'min_stock' => 2,
            'is_active' => true,
            'condition' => 'baik',
        ]);

        $usedItem = Item::create([
            'category_id' => $category->id,
            'name' => 'Barang Dengan Riwayat Test',
            'unit_of_measure' => 'Pcs',
            'stock' => 12,
            'min_stock' => 2,
            'is_active' => true,
            'condition' => 'baik',
        ]);

        StockMovement::create([
            'item_id' => $usedItem->id,
            'type' => 'in',
            'qty' => 12,
            'reference' => 'Stok awal test',
            'created_by' => $admin->id,
        ]);

        Livewire::actingAs($admin)
            ->test(MasterBarang::class)
            ->call('deleteItem', $unusedItem->id)
            ->call('deleteItem', $usedItem->id);

        $this->assertDatabaseMissing('items', ['id' => $unusedItem->id]);
        $usedItem->refresh();
        $this->assertFalse($usedItem->is_active);
    }

    public function test_aset_aspak_can_download_template_and_import_csv_protecting_borrowed_assets(): void
    {
        $admin = $this->createAdminUser();
        $unit = Unit::create([
            'name' => 'Unit Pinjam ASPAK Test',
            'group' => 'medis',
            'qr_token' => Str::random(32),
            'schedule_days' => [1],
            'is_active' => true,
        ]);

        $borrowedAsset = Asset::create([
            'seq_no' => 901,
            'name' => 'Monitor Pasien Test',
            'inventory_no' => 'INV-TEST-BORROWED-01',
            'brand' => 'Mindray',
            'model' => 'uMEC12',
            'condition' => 'baik',
            'loan_status' => 'dipinjam',
            'borrowed_by_unit_id' => $unit->id,
            'borrowed_at' => now(),
        ]);

        $staleAsset = Asset::create([
            'seq_no' => 902,
            'name' => 'Alat Dummy Hapus Test',
            'inventory_no' => 'INV-TEST-STALE-02',
            'condition' => 'baik',
            'loan_status' => 'tersedia',
        ]);

        Livewire::actingAs($admin)
            ->test(AsetAspak::class)
            ->call('downloadTemplate')
            ->assertFileDownloaded('template-aset-aspak-rsmm.csv');

        $csvContent = implode("\n", [
            'no_urut,nama_alat,no_inventaris,no_seri,merk,model,tahun_pengadaan,distributor,izin_edar_kemenkes,kondisi',
            '1,Syringe Pump Baru RS,INV-RS-IMPORT-001,SN-RS-001,Mindray,SP5,2025,PT. Medika Jaya,KEMENKES RI AKL 123456,baik',
            '2,Monitor Pasien Updated,INV-TEST-BORROWED-01,SN-BOR-01,Mindray,uMEC12 Pro,2025,PT. Medika Jaya,KEMENKES RI AKL 654321,baik',
        ]);

        $file = UploadedFile::fake()->createWithContent('aset-aspak-rs.csv', $csvContent);

        Livewire::actingAs($admin)
            ->test(AsetAspak::class)
            ->call('openImportModal')
            ->set('csvFile', $file)
            ->set('replaceExisting', true)
            ->call('importCsv')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('assets', [
            'inventory_no' => 'INV-RS-IMPORT-001',
            'name' => 'Syringe Pump Baru RS',
            'loan_status' => 'tersedia',
        ]);

        $borrowedAsset->refresh();
        $this->assertSame('Monitor Pasien Updated', $borrowedAsset->name);
        $this->assertSame('dipinjam', $borrowedAsset->loan_status);

        $staleAsset->refresh();
        $this->assertSoftDeleted($staleAsset);
    }
}
