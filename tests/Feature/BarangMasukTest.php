<?php

namespace Tests\Feature;

use App\Livewire\Admin\BarangMasuk;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\TestCase;

class BarangMasukTest extends TestCase
{
    use DatabaseTransactions;

    public function test_can_record_incoming_stock_for_existing_item(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin);

        $category = ItemCategory::firstOrCreate(['name' => 'BMHP Testing']);
        $item = Item::create([
            'category_id' => $category->id,
            'name' => 'Spuit 5cc Testing',
            'unit_of_measure' => 'Box',
            'stock' => 50,
            'min_stock' => 10,
        ]);

        Livewire::test(BarangMasuk::class)
            ->set('is_new_item', false)
            ->set('item_id', $item->id)
            ->set('qty', 25)
            ->set('received_date', now()->toDateString())
            ->set('supplier', 'PT. Farma Utama')
            ->set('document_no', 'SJ-9988')
            ->call('submitHabisPakai')
            ->assertHasNoErrors();

        $this->assertEquals(75, $item->fresh()->stock);
        $this->assertDatabaseHas('stock_receipts', [
            'item_id' => $item->id,
            'qty' => 25,
            'supplier' => 'PT. Farma Utama',
        ]);
    }

    public function test_can_register_new_item_on_the_fly_during_incoming_goods(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin);

        $category = ItemCategory::firstOrCreate(['name' => 'BMHP Testing']);

        Livewire::test(BarangMasuk::class)
            ->set('is_new_item', true)
            ->set('new_name', 'Alkohol Swab Onemed Test')
            ->set('new_category_id', $category->id)
            ->set('new_unit_of_measure', 'Box')
            ->set('new_min_stock', 15)
            ->set('qty', 40)
            ->set('received_date', now()->toDateString())
            ->set('supplier', 'PT. Medika Sejahtera')
            ->call('submitHabisPakai')
            ->assertHasNoErrors();

        $item = Item::where('name', 'Alkohol Swab Onemed Test')->first();
        $this->assertNotNull($item);
        $this->assertEquals(40, $item->stock);
        $this->assertEquals(15, $item->min_stock);
        $this->assertEquals('Box', $item->unit_of_measure);
    }

    public function test_modal_can_be_opened_and_closed(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin);

        Livewire::test(BarangMasuk::class)
            ->assertSet('showModal', false)
            ->call('openModal')
            ->assertSet('showModal', true)
            ->call('closeModal')
            ->assertSet('showModal', false);
    }

    public function test_can_submit_inventaris_aspak_and_close_modal(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin);

        Livewire::test(BarangMasuk::class)
            ->call('setTab', 'inventaris')
            ->call('openModal')
            ->assertSet('showModal', true)
            ->set('seq_no', 999)
            ->set('asset_name', 'Timbangan Bayi Medis Test')
            ->set('inventory_no', 'INV-TEST-999')
            ->set('serial_no', 'SN-TEST-999')
            ->set('brand', 'Onemed')
            ->set('model', 'TB-01')
            ->set('procurement_year', 2026)
            ->set('vendor', 'PT. Medika Sejahtera')
            ->set('kemenkes_permit_no', 'AKD 123456789')
            ->call('submitInventaris')
            ->assertHasNoErrors()
            ->assertSet('showModal', false);

        $this->assertDatabaseHas('assets', [
            'name' => 'Timbangan Bayi Medis Test',
            'inventory_no' => 'INV-TEST-999',
            'serial_no' => 'SN-TEST-999',
        ]);
    }
}
