<?php

namespace Tests\Feature;

use App\Livewire\Admin\AsetAspak;
use App\Livewire\Admin\LaporanMutasi;
use App\Livewire\Admin\MasterBarang;
use App\Livewire\Gudang\PeminjamanAlat;
use App\Livewire\Ruangan\FormPengajuan;
use App\Livewire\Ruangan\StatusStokAlat;
use App\Models\Asset;
use App\Models\AssetLoan;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class TrackingStatusDanPeminjamanTest extends TestCase
{
    use DatabaseTransactions;

    public function test_ruangan_can_track_stock_condition_and_asset_loan_status(): void
    {
        $unitA = Unit::create([
            'name' => 'Unit Tracking A',
            'group' => 'medis',
            'qr_token' => Str::random(32),
            'is_active' => true,
        ]);

        $unitB = Unit::create([
            'name' => 'Unit Peminjam B',
            'group' => 'medis',
            'qr_token' => Str::random(32),
            'is_active' => true,
        ]);

        $category = ItemCategory::firstOrCreate(['name' => 'BMHP Tracking']);

        Item::create([
            'category_id' => $category->id,
            'name' => 'Spuit Baik Tersedia',
            'unit_of_measure' => 'Pcs',
            'stock' => 25,
            'min_stock' => 5,
            'condition' => 'baik',
            'is_active' => true,
        ]);

        Item::create([
            'category_id' => $category->id,
            'name' => 'Termometer Rusak Berat',
            'unit_of_measure' => 'Pcs',
            'stock' => 3,
            'min_stock' => 1,
            'condition' => 'rusak',
            'is_active' => true,
        ]);

        Asset::create([
            'seq_no' => 9001,
            'name' => 'Syringe Pump Tersedia',
            'inventory_no' => 'INV-TEST-9001',
            'condition' => 'baik',
            'loan_status' => 'tersedia',
        ]);

        Asset::create([
            'seq_no' => 9002,
            'name' => 'Infusion Pump Dipinjam',
            'inventory_no' => 'INV-TEST-9002',
            'condition' => 'baik',
            'loan_status' => 'dipinjam',
            'borrowed_by_unit_id' => $unitB->id,
            'borrowed_at' => now(),
        ]);

        $this->get(route('ruangan.stok-alat', ['token' => $unitA->qr_token]))
            ->assertStatus(200);

        Livewire::test(StatusStokAlat::class, ['token' => $unitA->qr_token])
            ->set('categoryFilter', $category->id)
            ->assertSee('Spuit Baik Tersedia')
            ->assertSee('25 Pcs')
            ->assertSee('Termometer Rusak Berat')
            ->assertSee('Kondisi: Rusak')
            ->call('setTab', 'alat')
            ->set('search', 'INV-TEST-900')
            ->assertSee('Syringe Pump Tersedia')
            ->assertSee('Belum Dipinjam (Tersedia)')
            ->assertSee('Infusion Pump Dipinjam')
            ->assertSee('Sedang Dipinjam: Unit Peminjam B');
    }

    public function test_form_pengajuan_prevents_damaged_or_out_of_stock_items(): void
    {
        $unit = Unit::create([
            'name' => 'Unit Guard Pengajuan',
            'group' => 'medis',
            'qr_token' => Str::random(32),
            'is_active' => true,
        ]);

        $category = ItemCategory::firstOrCreate(['name' => 'BMHP Guard']);

        $damagedItem = Item::create([
            'category_id' => $category->id,
            'name' => 'Stetoskop Rusak Guard',
            'unit_of_measure' => 'Pcs',
            'stock' => 5,
            'min_stock' => 1,
            'condition' => 'rusak',
            'is_active' => true,
        ]);

        $emptyItem = Item::create([
            'category_id' => $category->id,
            'name' => 'Masker Habis Guard',
            'unit_of_measure' => 'Box',
            'stock' => 0,
            'min_stock' => 5,
            'condition' => 'baik',
            'is_active' => true,
        ]);

        Livewire::test(FormPengajuan::class, ['token' => $unit->qr_token])
            ->set('pickerItemId', $damagedItem->id)
            ->set('pickerQuantity', 1)
            ->call('addSelectedItem')
            ->assertHasErrors('picker');

        Livewire::test(FormPengajuan::class, ['token' => $unit->qr_token])
            ->set('pickerItemId', $emptyItem->id)
            ->set('pickerQuantity', 1)
            ->call('addSelectedItem')
            ->assertHasErrors('picker');
    }

    public function test_asset_loan_approval_and_return_updates_asset_loan_status_and_condition(): void
    {
        $gudang = User::factory()->create(['role' => 'gudang']);

        $unit = Unit::create([
            'name' => 'Unit Pinjam ICU',
            'group' => 'medis',
            'qr_token' => Str::random(32),
            'is_active' => true,
        ]);

        $asset = Asset::create([
            'seq_no' => 9003,
            'name' => 'EKG Portable Uji',
            'inventory_no' => 'INV-TEST-9003',
            'condition' => 'baik',
            'loan_status' => 'tersedia',
        ]);

        // 1. Unit requests loan from StatusStokAlat
        Livewire::test(StatusStokAlat::class, ['token' => $unit->qr_token])
            ->call('setTab', 'alat')
            ->call('openLoanModal', $asset->id)
            ->set('borrower_name', 'Ns. Rina')
            ->set('borrower_phone', '08123456789')
            ->set('due_return_at', now()->addDays(2)->toDateString())
            ->set('purpose', 'Pemeriksaan pasien cito ruang ICU')
            ->call('submitLoan')
            ->assertHasNoErrors();

        $loan = AssetLoan::where('asset_id', $asset->id)->firstOrFail();
        $this->assertEquals('diajukan', $loan->status);
        $this->assertEquals('tersedia', $asset->fresh()->loan_status);

        // 2. Gudang accesses Peminjaman Alat page & approves the loan
        $this->actingAs($gudang);
        $this->get(route('gudang.peminjaman'))->assertStatus(200);

        Livewire::test(PeminjamanAlat::class)
            ->call('approveLoan', $loan->id);

        $this->assertEquals('dipinjam', $loan->fresh()->status);
        $this->assertEquals('dipinjam', $asset->fresh()->loan_status);
        $this->assertEquals($unit->id, $asset->fresh()->borrowed_by_unit_id);

        // 3. Another unit cannot request this loaned asset while it is borrowed
        $otherUnit = Unit::create([
            'name' => 'Unit Lain Test',
            'group' => 'medis',
            'qr_token' => Str::random(32),
            'is_active' => true,
        ]);

        Livewire::withQueryParams(['mode' => 'pinjam_alat', 'asset_id' => $asset->id])
            ->test(FormPengajuan::class, ['token' => $otherUnit->qr_token])
            ->assertSet('requestMode', 'pinjam_alat')
            ->assertSet('loan_asset_id', null);

        // 4. Gudang records return with 'rusak' condition
        Livewire::test(PeminjamanAlat::class)
            ->call('openReturnModal', $loan->id)
            ->set('condition_on_return', 'rusak')
            ->set('return_notes', 'Kabel lead EKG terputus')
            ->call('completeReturn')
            ->assertHasNoErrors();

        $freshLoan = $loan->fresh();
        $freshAsset = $asset->fresh();

        $this->assertEquals('dikembalikan', $freshLoan->status);
        $this->assertEquals('rusak', $freshLoan->condition_on_return);
        $this->assertEquals('tersedia', $freshAsset->loan_status);
        $this->assertNull($freshAsset->borrowed_by_unit_id);
        $this->assertEquals('rusak', $freshAsset->condition);
        $this->assertFalse($freshAsset->isAvailableForLoan());

        // 5. Laporan Mutasi -> Peminjaman Alat tab displays the loan & exports CSV
        Livewire::test(LaporanMutasi::class)
            ->call('setReportTab', 'peminjaman')
            ->assertSee($freshLoan->loan_no)
            ->assertSee($asset->name)
            ->call('exportCsv')
            ->assertFileDownloaded();
    }

    public function test_admin_can_update_item_and_asset_condition(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin);

        $category = ItemCategory::firstOrCreate(['name' => 'BMHP Condition']);
        $item = Item::create([
            'category_id' => $category->id,
            'name' => 'Tensimeter Kondisi Test',
            'unit_of_measure' => 'Pcs',
            'stock' => 4,
            'min_stock' => 1,
            'condition' => 'baik',
            'is_active' => true,
        ]);

        $asset = Asset::create([
            'seq_no' => 9004,
            'name' => 'Monitor Pasien Kondisi Test',
            'inventory_no' => 'INV-TEST-9004',
            'condition' => 'baik',
            'loan_status' => 'tersedia',
        ]);

        Livewire::test(MasterBarang::class)
            ->call('updateCondition', $item->id, 'perbaikan');
        $this->assertEquals('perbaikan', $item->fresh()->condition);

        Livewire::test(AsetAspak::class)
            ->call('updateCondition', $asset->id, 'rusak');
        $this->assertEquals('rusak', $asset->fresh()->condition);
    }
}
