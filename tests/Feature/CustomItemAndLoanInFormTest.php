<?php

namespace Tests\Feature;

use App\Livewire\Gudang\LiveQueue;
use App\Livewire\Ruangan\FormPengajuan;
use App\Livewire\Ruangan\TrackingTiket;
use App\Models\Asset;
use App\Models\Request as RequestModel;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class CustomItemAndLoanInFormTest extends TestCase
{
    use DatabaseTransactions;

    public function test_ruangan_can_request_non_catalog_item_and_gudang_can_handover(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-07 09:00:00')); // Monday

        $unit = Unit::create([
            'name' => 'Unit Non Katalog Test',
            'group' => 'medis',
            'qr_token' => Str::random(32),
            'schedule_days' => [1],
            'is_active' => true,
        ]);

        Livewire::test(FormPengajuan::class, ['token' => $unit->qr_token])
            ->set('requester_name', 'Ns. Santi')
            ->set('requester_phone', '081234567890')
            ->call('openItemPicker', 'custom')
            ->set('custom_item_name', 'Kertas Thermal EKG 80mm')
            ->set('custom_unit', 'Roll')
            ->set('custom_notes', 'Ukuran lebar 80mm untuk ruang IGD')
            ->set('pickerQuantity', 3)
            ->call('addSelectedItem')
            ->assertHasNoErrors()
            ->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect();

        $req = RequestModel::with('items')->where('unit_id', $unit->id)->latest('id')->firstOrFail();
        $reqItem = $req->items->first();

        $this->assertNull($reqItem->item_id);
        $this->assertEquals('Kertas Thermal EKG 80mm', $reqItem->custom_item_name);
        $this->assertEquals('Roll', $reqItem->custom_unit);
        $this->assertEquals(3, $reqItem->qty);

        // Tracking page renders custom item cleanly
        Livewire::test(TrackingTiket::class, [
            'token' => $unit->qr_token,
            'ticketNo' => $req->ticket_no,
        ])
            ->assertSee('Kertas Thermal EKG 80mm')
            ->assertSee('Non-Katalog')
            ->assertSee('3 Roll');

        // Gudang can process and complete handover for custom item without stock error
        $gudang = User::factory()->create(['role' => 'gudang']);
        $this->actingAs($gudang);

        Livewire::test(LiveQueue::class)
            ->call('openDetail', $req->id)
            ->assertSee('Kertas Thermal EKG 80mm')
            ->call('completeHandover', $req->id);

        $this->assertEquals('selesai', $req->fresh()->status);
        $this->assertEquals(3, $reqItem->fresh()->qty_fulfilled);

        Carbon::setTestNow();
    }

    public function test_ruangan_can_submit_asset_loan_directly_inside_form_pengajuan(): void
    {
        $unit = Unit::create([
            'name' => 'Unit Pinjam Di Form',
            'group' => 'medis',
            'qr_token' => Str::random(32),
            'schedule_days' => [1],
            'is_active' => true,
        ]);

        $asset = Asset::create([
            'seq_no' => 9501,
            'name' => 'Nebulizer Portable Form Test',
            'inventory_no' => 'INV-FORM-9501',
            'condition' => 'baik',
            'loan_status' => 'tersedia',
        ]);

        $damagedAsset = Asset::create([
            'seq_no' => 9502,
            'name' => 'Alat Rusak Form Test',
            'inventory_no' => 'INV-FORM-9502',
            'condition' => 'rusak',
            'loan_status' => 'tersedia',
        ]);

        Livewire::test(FormPengajuan::class, ['token' => $unit->qr_token])
            ->call('setRequestMode', 'pinjam_alat')
            ->set('requester_name', 'Ns. Doni')
            ->set('requester_phone', '0812999888')
            ->set('loan_asset_id', $asset->id)
            ->set('loan_due_return_at', now()->addDays(2)->toDateString())
            ->set('loan_purpose', 'Terapi uap pasien asma')
            ->call('submitLoan')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('asset_loans', [
            'asset_id' => $asset->id,
            'unit_id' => $unit->id,
            'borrower_name' => 'Ns. Doni',
            'status' => 'diajukan',
        ]);

        // Damaged asset must be rejected if targeted directly
        Livewire::test(FormPengajuan::class, ['token' => $unit->qr_token])
            ->call('setRequestMode', 'pinjam_alat')
            ->set('requester_name', 'Ns. Doni')
            ->set('loan_asset_id', $damagedAsset->id)
            ->set('loan_due_return_at', now()->addDays(2)->toDateString())
            ->set('loan_purpose', 'Coba pinjam alat rusak')
            ->call('submitLoan')
            ->assertHasErrors('loan_asset_id');

        $this->assertDatabaseMissing('asset_loans', [
            'asset_id' => $damagedAsset->id,
        ]);
    }
}
