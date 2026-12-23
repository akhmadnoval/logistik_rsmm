<?php

namespace Tests\Feature;

use App\Livewire\Admin\KapasitasUnit;
use App\Livewire\Ruangan\FormPengajuan;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\ItemQuota;
use App\Models\Setting;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class KapasitasUnitTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_manage_unit_stock_capacity_and_it_resets_weekly(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-07 09:00:00')); // Monday

        $admin = User::create([
            'name' => 'Admin Kapasitas',
            'username' => 'admin_kapasitas_'.Str::random(5),
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $unit = Unit::create([
            'name' => 'IGD Kapasitas Test',
            'group' => 'medis',
            'qr_token' => Str::random(32),
            'schedule_days' => [1], // Monday
            'is_active' => true,
        ]);

        $category = ItemCategory::firstOrCreate(['name' => 'BMHP Kapasitas Test']);
        $item = Item::create([
            'category_id' => $category->id,
            'name' => 'Jarum Suntik Kapasitas Test',
            'unit_of_measure' => 'Pcs',
            'stock' => 200,
            'min_stock' => 10,
            'condition' => 'baik',
            'is_active' => true,
        ]);

        // 1. Admin opens /admin/kapasitas-unit and sets 20 Pcs / week for IGD
        $this->actingAs($admin)->get('/admin/kapasitas-unit')->assertStatus(200);

        Livewire::actingAs($admin)
            ->test(KapasitasUnit::class)
            ->set('selectedUnitId', $unit->id)
            ->set("maxQtyInputs.{$item->id}", '20')
            ->set("periodInputs.{$item->id}", 'per_week')
            ->call('saveUnitCapacities')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('item_quotas', [
            'item_id' => $item->id,
            'unit_id' => $unit->id,
            'max_qty' => 20,
            'period' => 'per_week',
        ]);

        // Unit requests 15 Pcs on Monday -> allowed; 6 more Pcs in same week -> rejected (> 20)
        Livewire::test(FormPengajuan::class, ['token' => $unit->qr_token])
            ->set('requester_name', 'Ns. IGD')
            ->set('requester_phone', '081234567890')
            ->set('pickerItemId', $item->id)
            ->set('pickerQuantity', 15)
            ->call('addSelectedItem')
            ->assertHasNoErrors('picker')
            ->call('submit')
            ->assertHasNoErrors();

        // Second time opening FormPengajuan for the same unit auto-fills requester_phone
        Livewire::test(FormPengajuan::class, ['token' => $unit->qr_token])
            ->assertSet('requester_phone', '081234567890')
            ->set('pickerItemId', $item->id)
            ->set('pickerQuantity', 6)
            ->call('addSelectedItem')
            ->assertHasErrors('picker');

        // 3. Next week (Monday next week) -> quota resets cleanly, can request 20 Pcs again
        Carbon::setTestNow(Carbon::parse('2026-12-14 09:00:00'));

        Livewire::test(FormPengajuan::class, ['token' => $unit->qr_token])
            ->set('requester_name', 'Ns. IGD')
            ->set('requester_phone', '081234567890')
            ->set('pickerItemId', $item->id)
            ->set('pickerQuantity', 20)
            ->call('addSelectedItem')
            ->assertHasNoErrors('picker')
            ->call('submit')
            ->assertHasNoErrors();

        // 4. Admin can clear the quota
        Livewire::actingAs($admin)
            ->test(KapasitasUnit::class)
            ->set('selectedUnitId', $unit->id)
            ->call('clearItemQuota', $item->id);

        $this->assertSame(0, ItemQuota::where('item_id', $item->id)->where('unit_id', $unit->id)->count());

        Carbon::setTestNow();
    }

    public function test_unit_can_multi_select_items_and_admin_can_toggle_quota_visibility(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-07 09:00:00')); // Monday
        Setting::setValue('show_quota_to_unit', '1');

        $admin = User::create([
            'name' => 'Admin Toggle Test',
            'username' => 'admin_toggle_'.Str::random(5),
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $unit = Unit::create([
            'name' => 'IGD Multi Select Test',
            'group' => 'medis',
            'qr_token' => Str::random(32),
            'schedule_days' => [1],
            'is_active' => true,
        ]);

        $category = ItemCategory::firstOrCreate(['name' => 'BMHP Multi Test']);
        $itemA = Item::create([
            'category_id' => $category->id,
            'name' => 'AAA Spuit Multi Test',
            'unit_of_measure' => 'Pcs',
            'stock' => 777,
            'min_stock' => 10,
            'condition' => 'baik',
            'is_active' => true,
        ]);
        $itemB = Item::create([
            'category_id' => $category->id,
            'name' => 'AAA Kasa Multi Test',
            'unit_of_measure' => 'Box',
            'stock' => 888,
            'min_stock' => 5,
            'condition' => 'baik',
            'is_active' => true,
        ]);

        ItemQuota::create([
            'item_id' => $itemA->id,
            'unit_id' => $unit->id,
            'max_qty' => 20,
            'period' => 'per_week',
        ]);

        // Visible by default -> shows Jatah/minggu and exact stock
        Livewire::test(FormPengajuan::class, ['token' => $unit->qr_token])
            ->call('openItemPicker', 'catalog')
            ->assertSee('Jatah/minggu: 20')
            ->assertSee('Stok: 777 Pcs')
            ->call('toggleSelectItem', $itemA->id)
            ->call('toggleSelectItem', $itemB->id)
            ->set("selectedQuantities.{$itemA->id}", 5)
            ->set("selectedQuantities.{$itemB->id}", 3)
            ->call('addSelectedItem')
            ->assertHasNoErrors()
            ->assertCount('cart', 2)
            ->call('incrementQuantity', 0)
            ->assertSet('cart.0.quantity', 6)
            ->call('decrementQuantity', 0)
            ->assertSet('cart.0.quantity', 5);

        // Per-item visibility toggle hides only Item A while global stays ON
        Livewire::actingAs($admin)
            ->test(KapasitasUnit::class)
            ->set('selectedUnitId', $unit->id)
            ->call('toggleItemVisibility', $itemA->id);

        $this->assertFalse(
            ItemQuota::where('item_id', $itemA->id)->where('unit_id', $unit->id)->firstOrFail()->show_to_unit
        );

        Livewire::test(FormPengajuan::class, ['token' => $unit->qr_token])
            ->call('openItemPicker', 'catalog')
            ->assertDontSee('Jatah/minggu: 20')
            ->assertDontSee('Stok: 777 Pcs')
            ->assertSee('Stok: 888 Box')
            ->assertSee('Tersedia');

        // Re-enable per-item visibility -> shows again, then global toggle hides all
        Livewire::actingAs($admin)
            ->test(KapasitasUnit::class)
            ->set('selectedUnitId', $unit->id)
            ->call('toggleItemVisibility', $itemA->id)
            ->call('toggleShowQuotaToUnit')
            ->assertSet('showQuotaToUnit', false);

        Livewire::test(FormPengajuan::class, ['token' => $unit->qr_token])
            ->call('openItemPicker', 'catalog')
            ->assertDontSee('Jatah/minggu: 20')
            ->assertDontSee('Stok: 777 Pcs')
            ->assertDontSee('Stok: 888 Box')
            ->assertSee('Tersedia')
            ->call('toggleSelectItem', $itemA->id)
            ->set("selectedQuantities.{$itemA->id}", 25)
            ->call('addSelectedItem')
            ->assertHasErrors('picker');

        Carbon::setTestNow();
    }
}
