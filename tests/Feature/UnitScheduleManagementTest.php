<?php

namespace Tests\Feature;

use App\Livewire\Admin\MasterUnit;
use App\Livewire\Ruangan\FormPengajuan;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\ItemQuota;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class UnitScheduleManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_move_unit_schedule_day_in_master_unit(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin);

        $unit = Unit::create([
            'name' => 'Unit Pindah Jadwal Test',
            'group' => 'medis',
            'qr_token' => Str::random(32),
            'schedule_days' => [1], // Senin
            'is_active' => true,
        ]);

        // Test Edit (Pencil) modal flow to move day and ensure QR Meja button is removed
        Livewire::test(MasterUnit::class)
            ->assertDontSee('QR Meja')
            ->call('openEditModal', $unit->id)
            ->call('selectScheduleDay', 3) // Pindah ke Rabu
            ->call('save')
            ->assertHasNoErrors();

        $this->assertEquals([3], $unit->fresh()->schedule_days);
        $this->assertEquals('Rabu', $unit->fresh()->formattedScheduleDays());
    }

    public function test_unit_can_submit_routine_order_and_tisu_on_its_own_scheduled_day(): void
    {
        // Simulate Tuesday (ISO day 2)
        Carbon::setTestNow(Carbon::parse('2026-12-08 10:00:00'));

        $unitSelasa = Unit::create([
            'name' => 'Unit Jadwal Selasa Test',
            'group' => 'medis',
            'qr_token' => Str::random(32),
            'schedule_days' => [2], // Selasa
            'is_active' => true,
        ]);

        $unitRabu = Unit::create([
            'name' => 'Unit Jadwal Rabu Test',
            'group' => 'penunjang',
            'qr_token' => Str::random(32),
            'schedule_days' => [3], // Rabu
            'is_active' => true,
        ]);

        $cat = ItemCategory::firstOrCreate(['name' => 'Rumah Tangga']);
        $tisu = Item::firstOrCreate(
            ['name' => 'Tisu'],
            [
                'category_id' => $cat->id,
                'unit_of_measure' => 'Pcs',
                'stock' => 100,
                'min_stock' => 10,
                'available_days' => null,
                'condition' => 'baik',
                'is_active' => true,
            ]
        );
        $tisu->update(['available_days' => null, 'stock' => 100, 'condition' => 'baik']);

        ItemQuota::updateOrCreate(
            ['item_id' => $tisu->id, 'unit_id' => null],
            ['max_qty' => 1, 'period' => 'per_week']
        );

        // Unit Selasa CAN order 1 Tisu routinely on Tuesday
        Livewire::test(FormPengajuan::class, ['token' => $unitSelasa->qr_token])
            ->set('requester_name', 'Ns. Ani')
            ->set('requester_phone', '081234567890')
            ->set('pickerItemId', $tisu->id)
            ->set('pickerQuantity', 1)
            ->call('addSelectedItem')
            ->assertHasNoErrors('picker')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect();

        // Unit Selasa CANNOT order a 2nd Tisu in the same week routinely
        Livewire::test(FormPengajuan::class, ['token' => $unitSelasa->qr_token])
            ->set('pickerItemId', $tisu->id)
            ->set('pickerQuantity', 1)
            ->call('addSelectedItem')
            ->assertHasErrors('picker');

        // Unit Rabu CANNOT submit routinely on Tuesday (must use CITO)
        Livewire::test(FormPengajuan::class, ['token' => $unitRabu->qr_token])
            ->set('requester_name', 'Staf Budi')
            ->set('cart', [
                [
                    'item_id' => $tisu->id,
                    'item_name' => 'Tisu',
                    'category_name' => 'Rumah Tangga',
                    'unit_of_measure' => 'Pcs',
                    'quantity' => 1,
                ],
            ])
            ->call('submit')
            ->assertHasErrors('cart');

        Carbon::setTestNow();
    }

    public function test_duplicate_units_were_cleaned_to_31_units(): void
    {
        $this->assertEquals(31, Unit::count());
        $this->assertDatabaseMissing('units', ['name' => 'VK']);
        $this->assertDatabaseMissing('units', ['name' => 'IBS']);
        $this->assertDatabaseMissing('units', ['name' => 'Laborat']);
        $this->assertDatabaseMissing('units', ['name' => 'SDI']);
    }
}
