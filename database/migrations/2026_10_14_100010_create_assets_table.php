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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->integer('seq_no');
            $table->string('name');
            $table->string('inventory_no')->unique();
            $table->string('serial_no')->unique()->nullable();
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->year('procurement_year')->nullable();
            $table->string('vendor')->nullable();
            $table->string('kemenkes_permit_no')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
