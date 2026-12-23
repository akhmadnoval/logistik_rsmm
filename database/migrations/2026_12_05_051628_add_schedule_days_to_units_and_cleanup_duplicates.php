<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->json('schedule_days')->nullable()->after('qr_token');
        });

        DB::transaction(function () {
            // 1. Clean up duplicate units safely without losing accounts or history
            $duplicates = [
                'VK (Kamar Bersalin)' => 'VK',
                'IBS (Bedah Sentral)' => 'IBS',
                'Laboratorium' => 'Laborat',
                'SDI (HRD)' => 'SDI',
            ];

            foreach ($duplicates as $keepName => $dupName) {
                $keep = DB::table('units')->where('name', $keepName)->first();
                $dup = DB::table('units')->where('name', $dupName)->first();

                if ($keep && $dup) {
                    DB::table('users')->where('unit_id', $dup->id)->update(['unit_id' => $keep->id]);
                    DB::table('requests')->where('unit_id', $dup->id)->update(['unit_id' => $keep->id]);
                    DB::table('stock_movements')->where('unit_id', $dup->id)->update(['unit_id' => $keep->id]);
                    DB::table('assets')->where('borrowed_by_unit_id', $dup->id)->update(['borrowed_by_unit_id' => $keep->id]);
                    DB::table('asset_loans')->where('unit_id', $dup->id)->update(['unit_id' => $keep->id]);

                    $dupQuotas = DB::table('item_quotas')->where('unit_id', $dup->id)->get();
                    foreach ($dupQuotas as $dq) {
                        $exists = DB::table('item_quotas')
                            ->where('item_id', $dq->item_id)
                            ->where('unit_id', $keep->id)
                            ->exists();

                        if ($exists) {
                            DB::table('item_quotas')->where('id', $dq->id)->delete();
                        } else {
                            DB::table('item_quotas')->where('id', $dq->id)->update(['unit_id' => $keep->id]);
                        }
                    }

                    DB::table('units')->where('id', $dup->id)->delete();
                }
            }

            // 2. Assign balanced default 6-day workweek schedule (Senin=1..Sabtu=6) for 31 units
            $scheduleMap = [
                // Senin (5 unit)
                1 => ['IGD', 'ICU', 'VK (Kamar Bersalin)', 'IBS (Bedah Sentral)', 'Perinatologi'],
                // Selasa (6 unit)
                2 => ['Marwah', 'Arrohmah', 'Roudhoh', 'Arafah 1', 'Arafah 2', 'Prima'],
                // Rabu (5 unit)
                3 => ['Radiologi', 'Laboratorium', 'Farmasi', 'Gizi', 'CSSD'],
                // Kamis (5 unit)
                4 => ['Rekam Medis', 'Poliklinik', 'Kesling', 'PPI', 'Laundry'],
                // Jumat (5 unit)
                5 => ['Keuangan', 'Kasir', 'SDI (HRD)', 'Casemix', 'AIK'],
                // Sabtu (5 unit)
                6 => ['Fastco', 'IT', 'Teknisi', 'Elektromedis', 'Logistik'],
            ];

            foreach ($scheduleMap as $day => $unitNames) {
                DB::table('units')
                    ->whereIn('name', $unitNames)
                    ->update(['schedule_days' => json_encode([$day])]);
            }

            // 3. Adjust Tisu rule: follow each unit's own scheduled routine day (quota 1/week)
            $tisu = DB::table('items')->where('name', 'Tisu')->first();
            if ($tisu) {
                DB::table('items')->where('id', $tisu->id)->update(['available_days' => null]);
                DB::table('item_quotas')
                    ->where('item_id', $tisu->id)
                    ->whereNull('unit_id')
                    ->update(['period' => 'per_week']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->dropColumn('schedule_days');
        });
    }
};
