<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('item_quotas', function (Blueprint $table) {
            $table->boolean('show_to_unit')->default(true)->after('period');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('item_quotas', function (Blueprint $table) {
            $table->dropColumn('show_to_unit');
        });
    }
};
