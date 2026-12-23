<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\RequestItem;
use App\Models\StockMovement;
use App\Models\StockReceipt;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HospitalMasterSeeder extends Seeder
{
    /**
     * Populate realistic hospital ASPAK / loanable equipment and complete BMHP batch & stock baseline.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Clean up misplaced equipment or duplicate test rows in items if not referenced in transactions
            $cleanupNames = [
                'Syringe Pump Mindray BeneFusion SP3',
                'Infusion Pump Terumo TE-LM700',
                'Abocath 20G BD Insyte',
                'Kertas HVS A4 70gr Sinar Dunia',
            ];

            foreach ($cleanupNames as $name) {
                $item = Item::where('name', $name)->first();
                if ($item
                    && $item->stockMovements()->count() === 0
                    && $item->stockReceipts()->count() === 0
                    && RequestItem::where('item_id', $item->id)->count() === 0
                ) {
                    $item->delete();
                }
            }

            $misplacedCat = ItemCategory::where('name', 'Alat Medis & Inventaris')->first();
            if ($misplacedCat && $misplacedCat->items()->count() === 0) {
                $misplacedCat->delete();
            }

            // 2. Seed 12 real hospital ASPAK assets & loanable equipment
            $assets = [
                [
                    'seq_no' => 1,
                    'name' => 'Syringe Pump',
                    'inventory_no' => 'INV-ASPAK-RSMM-2026-0001',
                    'serial_no' => 'SN-SP3-889921',
                    'brand' => 'Mindray',
                    'model' => 'BeneFusion SP3',
                    'procurement_year' => 2025,
                    'vendor' => 'PT. Medika Rekanan Utama',
                    'kemenkes_permit_no' => 'KEMENKES RI AKL 20902913456',
                    'condition' => 'baik',
                    'loan_status' => 'tersedia',
                ],
                [
                    'seq_no' => 2,
                    'name' => 'Infusion Pump',
                    'inventory_no' => 'INV-ASPAK-RSMM-2026-0002',
                    'serial_no' => 'SN-TE-772109',
                    'brand' => 'Terumo',
                    'model' => 'TE-LM700',
                    'procurement_year' => 2025,
                    'vendor' => 'PT. Global Alkesindo',
                    'kemenkes_permit_no' => 'KEMENKES RI AKL 20902812001',
                    'condition' => 'baik',
                    'loan_status' => 'tersedia',
                ],
                [
                    'seq_no' => 3,
                    'name' => 'USG 4D Mobile',
                    'inventory_no' => 'INV-ASPAK-RSMM-2026-0003',
                    'serial_no' => 'SN-USG-441023',
                    'brand' => 'Mindray',
                    'model' => 'DC-30',
                    'procurement_year' => 2024,
                    'vendor' => 'PT. Sinar Medika Jaya',
                    'kemenkes_permit_no' => 'KEMENKES RI AKL 21501911223',
                    'condition' => 'baik',
                    'loan_status' => 'tersedia',
                ],
                [
                    'seq_no' => 4,
                    'name' => 'EKG 12 Channel Portable',
                    'inventory_no' => 'INV-ASPAK-RSMM-2026-0004',
                    'serial_no' => 'SN-EKG-112904',
                    'brand' => 'Mindray',
                    'model' => 'BeneHeart R12',
                    'procurement_year' => 2025,
                    'vendor' => 'PT. Sinar Medika Jaya',
                    'kemenkes_permit_no' => 'KEMENKES RI AKL 20502814510',
                    'condition' => 'baik',
                    'loan_status' => 'tersedia',
                ],
                [
                    'seq_no' => 5,
                    'name' => 'Patient Monitor 5 Parameter',
                    'inventory_no' => 'INV-ASPAK-RSMM-2026-0005',
                    'serial_no' => 'SN-PM-667310',
                    'brand' => 'Mindray',
                    'model' => 'uMEC 12',
                    'procurement_year' => 2025,
                    'vendor' => 'PT. Medika Rekanan Utama',
                    'kemenkes_permit_no' => 'KEMENKES RI AKL 20502918821',
                    'condition' => 'baik',
                    'loan_status' => 'tersedia',
                ],
                [
                    'seq_no' => 6,
                    'name' => 'Nebulizer Compressor',
                    'inventory_no' => 'INV-ASPAK-RSMM-2026-0006',
                    'serial_no' => 'SN-NEB-330419',
                    'brand' => 'Omron',
                    'model' => 'NE-C28',
                    'procurement_year' => 2024,
                    'vendor' => 'PT. Pharma Medika Nusantara',
                    'kemenkes_permit_no' => 'KEMENKES RI AKL 20403715602',
                    'condition' => 'baik',
                    'loan_status' => 'tersedia',
                ],
                [
                    'seq_no' => 7,
                    'name' => 'Pulse Oximeter Portable',
                    'inventory_no' => 'INV-ASPAK-RSMM-2026-0007',
                    'serial_no' => 'SN-OXI-550128',
                    'brand' => 'Mindray',
                    'model' => 'PM-60',
                    'procurement_year' => 2025,
                    'vendor' => 'PT. Medika Rekanan Utama',
                    'kemenkes_permit_no' => 'KEMENKES RI AKL 20502819904',
                    'condition' => 'baik',
                    'loan_status' => 'tersedia',
                ],
                [
                    'seq_no' => 8,
                    'name' => 'Tensimeter Digital Standing',
                    'inventory_no' => 'INV-ASPAK-RSMM-2026-0008',
                    'serial_no' => 'SN-TNS-778120',
                    'brand' => 'Omron',
                    'model' => 'HBP-1320',
                    'procurement_year' => 2024,
                    'vendor' => 'PT. Global Alkesindo',
                    'kemenkes_permit_no' => 'KEMENKES RI AKL 20501913311',
                    'condition' => 'baik',
                    'loan_status' => 'tersedia',
                ],
                [
                    'seq_no' => 9,
                    'name' => 'Suction Pump Portable',
                    'inventory_no' => 'INV-ASPAK-RSMM-2026-0009',
                    'serial_no' => 'SN-SUC-991042',
                    'brand' => 'Yuwell',
                    'model' => '7E-A',
                    'procurement_year' => 2024,
                    'vendor' => 'PT. Karya Alat Medis',
                    'kemenkes_permit_no' => 'KEMENKES RI AKL 20903811405',
                    'condition' => 'baik',
                    'loan_status' => 'tersedia',
                ],
                [
                    'seq_no' => 10,
                    'name' => 'Laryngoscope Set Dewasa & Anak',
                    'inventory_no' => 'INV-ASPAK-RSMM-2026-0010',
                    'serial_no' => 'SN-LAR-220481',
                    'brand' => 'Riester',
                    'model' => 'ri-integral',
                    'procurement_year' => 2023,
                    'vendor' => 'PT. Karya Alat Medis',
                    'kemenkes_permit_no' => 'KEMENKES RI AKL 20403910082',
                    'condition' => 'baik',
                    'loan_status' => 'tersedia',
                ],
                [
                    'seq_no' => 11,
                    'name' => 'Kursi Roda Standar Lipat',
                    'inventory_no' => 'INV-ASPAK-RSMM-2026-0011',
                    'serial_no' => 'SN-KR-882014',
                    'brand' => 'GEA Medical',
                    'model' => 'FS871',
                    'procurement_year' => 2024,
                    'vendor' => 'PT. Sarana Sehat Abadi',
                    'kemenkes_permit_no' => 'KEMENKES RI AKD 10903910214',
                    'condition' => 'baik',
                    'loan_status' => 'tersedia',
                ],
                [
                    'seq_no' => 12,
                    'name' => 'Brankar / Stretcher Dorong',
                    'inventory_no' => 'INV-ASPAK-RSMM-2026-0012',
                    'serial_no' => 'SN-BRK-619200',
                    'brand' => 'Paramount',
                    'model' => 'SC-700',
                    'procurement_year' => 2023,
                    'vendor' => 'PT. Sarana Sehat Abadi',
                    'kemenkes_permit_no' => 'KEMENKES RI AKD 10902814490',
                    'condition' => 'baik',
                    'loan_status' => 'tersedia',
                ],
            ];

            foreach ($assets as $assetData) {
                Asset::updateOrCreate(
                    ['inventory_no' => $assetData['inventory_no']],
                    $assetData
                );
            }

            // 3. Populate batch & expiry dates for BMHP items and ensure official opening stock receipts exist
            $bmhpBatchMap = [
                'Sarung Tangan (Gloves) S' => ['batch' => 'GLV-S-2601', 'exp' => '2028-06-30'],
                'Sarung Tangan (Gloves) M' => ['batch' => 'GLV-M-2602', 'exp' => '2028-06-30'],
                'Sarung Tangan (Gloves) L' => ['batch' => 'GLV-L-2603', 'exp' => '2028-06-30'],
                'Masker Medis 3 Ply' => ['batch' => 'MSK-2604', 'exp' => '2028-08-31'],
                'Kasa Steril 16x16' => ['batch' => 'KSA-2605', 'exp' => '2028-05-31'],
                'Kapas Alkohol' => ['batch' => 'ALC-2606', 'exp' => '2027-12-31'],
                'Plester / Hypafix' => ['batch' => 'PLS-2607', 'exp' => '2028-03-31'],
                'Spuit 3cc' => ['batch' => 'SPT3-2608', 'exp' => '2028-09-30'],
                'Spuit 5cc' => ['batch' => 'SPT5-2609', 'exp' => '2028-09-30'],
                'Spuit 10cc' => ['batch' => 'SPT10-2610', 'exp' => '2028-09-30'],
                'Abocath 18G' => ['batch' => 'ABC18-2611', 'exp' => '2028-10-31'],
                'Abocath 20G' => ['batch' => 'ABC20-2612', 'exp' => '2028-10-31'],
                'Infus Set Dewasa' => ['batch' => 'INF-D-2613', 'exp' => '2028-11-30'],
                'Infus Set Anak' => ['batch' => 'INF-A-2614', 'exp' => '2028-11-30'],
            ];

            $adminId = User::where('username', 'admin')->value('id') ?? User::first()?->id;

            foreach (Item::all() as $item) {
                if (isset($bmhpBatchMap[$item->name])) {
                    $meta = $bmhpBatchMap[$item->name];
                    $item->update([
                        'batch_no' => $item->batch_no ?: $meta['batch'],
                        'expired_at' => $item->expired_at ?: $meta['exp'],
                    ]);
                }

                // Record opening stock receipt & movement if item has stock and no receipt yet
                if ($item->stock > 0 && $item->stockReceipts()->count() === 0) {
                    StockReceipt::create([
                        'item_id' => $item->id,
                        'qty' => $item->stock,
                        'received_date' => now()->toDateString(),
                        'supplier' => 'Stok Awal Gudang Logistik RSMM',
                        'batch_no' => $item->batch_no,
                        'expired_at' => $item->expired_at,
                        'created_by' => $adminId,
                    ]);

                    if ($item->stockMovements()->where('type', 'in')->count() === 0) {
                        StockMovement::create([
                            'item_id' => $item->id,
                            'type' => 'in',
                            'qty' => $item->stock,
                            'unit_id' => null,
                            'request_id' => null,
                            'reference' => 'Saldo Awal Gudang Logistik RSMM',
                            'created_by' => $adminId,
                            'created_at' => now(),
                        ]);
                    }
                }
            }
        });
    }
}
