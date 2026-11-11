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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('item_categories')->cascadeOnDelete();
            $table->string('name');
            $table->string('unit_of_measure');
            $table->integer('stock')->default(0);
            $table->integer('min_stock')->default(0);
            $table->json('available_days')->nullable()->comment('JSON array of day numbers (1=Mon..7=Sun). Null means all days.');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
