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
        Schema::table('items', function (Blueprint $table) {
            $table->string('batch_no')->nullable()->after('min_stock');
            $table->date('expired_at')->nullable()->after('batch_no');
        });

        Schema::table('stock_receipts', function (Blueprint $table) {
            $table->string('batch_no')->nullable()->after('supplier');
            $table->date('expired_at')->nullable()->after('batch_no');
        });

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->string('type', 30)->change();
        });

        Schema::table('request_items', function (Blueprint $table) {
            $table->integer('qty_fulfilled')->nullable()->after('qty');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['batch_no', 'expired_at']);
        });

        Schema::table('stock_receipts', function (Blueprint $table) {
            $table->dropColumn(['batch_no', 'expired_at']);
        });

        Schema::table('request_items', function (Blueprint $table) {
            $table->dropColumn('qty_fulfilled');
        });
    }
};
