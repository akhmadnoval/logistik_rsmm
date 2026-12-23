<?php

namespace Tests\Feature;

use App\Livewire\Admin\BarangMasuk;
use App\Livewire\Admin\MasterBarang;
use App\Livewire\Admin\StockOpname;
use App\Livewire\Gudang\LiveQueue;
use App\Livewire\Gudang\ReturBarang;
use App\Livewire\Ruangan\FormPengajuan;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\Request as RequestModel;
use App\Models\RequestItem;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\TestCase;

class InventoryEnhancementsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_routine_order_rejected_outside_unit_schedule_and_requires_phone_on_schedule(): void
    {
        // Simulate a Wednesday (ISO day 3, outside default Monday/Thursday schedule)
        Carbon::setTestNow(Carbon::parse('2026-11-11 10:00:00'));

        $unit = Unit::firstOrCreate(
            ['name' => 'Unit Uji Coba'],
            ['qr_token' => 'token-test-123', 'is_active' => true]
        );

        $category = ItemCategory::firstOrCreate(['name' => 'BMHP Test']);
        $item = Item::create([
            'category_id' => $category->id,
            'name' => 'Kasa Steril Uji',
            'unit_of_measure' => 'Pcs',
            'stock' => 50,
            'min_stock' => 5,
        ]);

        // Attempt order on Wednesday -> rejected (must go directly to warehouse for emergency items)
        Livewire::test(FormPengajuan::class, ['token' => $unit->qr_token])
            ->set('requester_name', 'Perawat Budi')
            ->set('requester_phone', '081234567890')
            ->set('cart', [
                [
                    'item_id' => $item->id,
                    'item_name' => $item->name,
                    'category_name' => 'BMHP Test',
                    'unit_of_measure' => 'Pcs',
                    'quantity' => 2,
                ],
            ])
            ->call('submit')
            ->assertHasErrors(['cart']);

        // Simulate Thursday (ISO day 4, scheduled day) without phone -> rejected
        Carbon::setTestNow(Carbon::parse('2026-11-12 10:00:00'));

        Livewire::test(FormPengajuan::class, ['token' => $unit->qr_token])
            ->set('requester_name', 'Perawat Budi')
            ->set('cart', [
                [
                    'item_id' => $item->id,
                    'item_name' => $item->name,
                    'category_name' => 'BMHP Test',
                    'unit_of_measure' => 'Pcs',
                    'quantity' => 2,
                ],
            ])
            ->call('submit')
            ->assertHasErrors(['requester_phone']);

        // With WhatsApp phone on scheduled day -> succeeds
        Livewire::test(FormPengajuan::class, ['token' => $unit->qr_token])
            ->set('requester_name', 'Perawat Budi')
            ->set('requester_phone', '081234567890')
            ->set('cart', [
                [
                    'item_id' => $item->id,
                    'item_name' => $item->name,
                    'category_name' => 'BMHP Test',
                    'unit_of_measure' => 'Pcs',
                    'quantity' => 2,
                ],
            ])
            ->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('requests', [
            'unit_id' => $unit->id,
            'requester_phone' => '081234567890',
        ]);

        Carbon::setTestNow(); // reset
    }

    public function test_negative_stock_prevention_on_handover(): void
    {
        $admin = User::factory()->create(['role' => 'gudang']);
        $this->actingAs($admin);

        $unit = Unit::firstOrCreate(
            ['name' => 'Unit IGD Test'],
            ['qr_token' => 'token-igd-456', 'is_active' => true]
        );

        $category = ItemCategory::firstOrCreate(['name' => 'BMHP Test']);
        $item = Item::create([
            'category_id' => $category->id,
            'name' => 'Infus Set Terbatas',
            'unit_of_measure' => 'Pcs',
            'stock' => 2, // only 2 left in warehouse
            'min_stock' => 5,
        ]);

        $req = RequestModel::create([
            'ticket_no' => 'TKT-TEST-0001',
            'unit_id' => $unit->id,
            'requester_name' => 'Perawat IGD',
            'requester_phone' => '08123',
            'status' => 'diproses',
        ]);

        $reqItem = RequestItem::create([
            'request_id' => $req->id,
            'item_id' => $item->id,
            'qty' => 10, // room requests 10, but stock is only 2
        ]);

        // Handover full 10 should be rejected due to negative stock prevention
        Livewire::test(LiveQueue::class)
            ->call('completeHandover', $req->id);

        // Status must NOT be 'selesai' and stock must remain untouched (not negative!)
        $this->assertEquals('diproses', $req->fresh()->status);
        $this->assertEquals(2, $item->fresh()->stock);
        $this->assertDatabaseMissing('stock_movements', [
            'request_id' => $req->id,
        ]);

        // Now test partial fulfillment: warehouse fulfills 2 pcs
        Livewire::test(LiveQueue::class)
            ->call('openDetail', $req->id)
            ->set('fulfillmentQuantities.'.$reqItem->id, 2)
            ->call('completeHandover', $req->id);

        // Stock is now 0 (2 - 2) and NOT negative!
        $this->assertEquals(0, $item->fresh()->stock);
        $this->assertEquals('selesai', $req->fresh()->status);
        $this->assertEquals(2, $reqItem->fresh()->qty_fulfilled);
    }

    public function test_can_record_batch_and_expiry_date(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin);

        $category = ItemCategory::firstOrCreate(['name' => 'BMHP Test']);
        $item = Item::create([
            'category_id' => $category->id,
            'name' => 'Catheter Foley Uji',
            'unit_of_measure' => 'Pcs',
            'stock' => 10,
            'min_stock' => 5,
        ]);

        Livewire::test(BarangMasuk::class)
            ->set('is_new_item', false)
            ->set('item_id', $item->id)
            ->set('qty', 20)
            ->set('received_date', now()->toDateString())
            ->set('batch_no', 'LOT-2026-999')
            ->set('expired_at', '2028-12-31')
            ->call('submitHabisPakai')
            ->assertHasNoErrors();

        $freshItem = $item->fresh();
        $this->assertEquals('LOT-2026-999', $freshItem->batch_no);
        $this->assertEquals('2028-12-31', $freshItem->expired_at->format('Y-m-d'));
        $this->assertEquals(30, $freshItem->stock);
    }

    public function test_stock_opname_and_retur_workflows(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin);

        $unit = Unit::firstOrCreate(
            ['name' => 'Unit Mawar Test'],
            ['qr_token' => 'token-mawar-789', 'is_active' => true]
        );

        $category = ItemCategory::firstOrCreate(['name' => 'ATK Test']);
        $item = Item::create([
            'category_id' => $category->id,
            'name' => 'Kertas A4 Opname Test',
            'unit_of_measure' => 'Rim',
            'stock' => 20, // System stock is 20
            'min_stock' => 5,
        ]);

        // 1. Stock Opname: Physical count shows 18 rims (deficit of 2)
        Livewire::test(StockOpname::class)
            ->call('selectItem', $item->id)
            ->set('physicalStock', 18)
            ->set('reasonCategory', 'Opname Fisik Rutin Akhir Bulan')
            ->call('submitOpname')
            ->assertHasNoErrors();

        $this->assertEquals(18, $item->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'item_id' => $item->id,
            'type' => 'opname',
            'qty' => 2,
        ]);

        // 2. Retur Barang: Unit returns 3 rims in good condition
        Livewire::test(ReturBarang::class)
            ->set('unit_id', $unit->id)
            ->set('item_id', $item->id)
            ->set('qty', 3)
            ->set('condition', 'bagus')
            ->set('reason', 'Kelebihan Permintaan Ruangan')
            ->set('returner_name', 'Bpk. Ahmad')
            ->call('submitRetur')
            ->assertHasNoErrors();

        // Stock goes from 18 to 21 (18 + 3)
        $this->assertEquals(21, $item->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'item_id' => $item->id,
            'type' => 'retur',
            'qty' => 3,
            'unit_id' => $unit->id,
        ]);

        // 3. Sesuaikan Fisik directly from Katalog Barang (MasterBarang)
        Livewire::test(MasterBarang::class)
            ->call('openOpnameModal', $item->id)
            ->set('physicalStock', 19)
            ->set('opnameReasonCategory', 'Barang Rusak / Cacat Kemasan')
            ->set('opnameNotes', '2 rim basah')
            ->call('submitOpname')
            ->assertHasNoErrors();

        $this->assertEquals(19, $item->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'item_id' => $item->id,
            'type' => 'opname',
            'qty' => 2,
        ]);
    }
}
