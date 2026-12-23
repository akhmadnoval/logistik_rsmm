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
        Schema::table('request_items', function (Blueprint $table) {
            $table->foreignId('item_id')->nullable()->change();
            $table->string('custom_item_name', 150)->nullable()->after('item_id');
            $table->string('custom_unit', 50)->nullable()->after('custom_item_name');
            $table->string('custom_notes', 255)->nullable()->after('custom_unit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('request_items', function (Blueprint $table) {
            $table->dropColumn(['custom_item_name', 'custom_unit', 'custom_notes']);
        });
    }
};
