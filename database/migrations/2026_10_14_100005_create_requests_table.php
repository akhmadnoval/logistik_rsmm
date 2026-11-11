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
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_no', 20)->unique();
            $table->foreignId('unit_id')->constrained('units');
            $table->string('requester_name');
            $table->string('requester_phone', 20);
            $table->boolean('is_cito')->default(false);
            $table->boolean('is_off_schedule')->default(false);
            $table->text('cito_reason')->nullable();
            $table->string('approved_by_karu')->nullable();
            $table->enum('status', ['diajukan', 'diproses', 'siap_diambil', 'selesai'])->default('diajukan');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('sla_due_at')->nullable();
            $table->timestamp('ready_at')->nullable();
            $table->timestamp('handed_over_at')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
