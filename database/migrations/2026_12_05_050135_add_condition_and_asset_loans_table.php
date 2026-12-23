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
            $table->string('condition', 20)->default('baik')->after('is_active');
        });

        Schema::table('assets', function (Blueprint $table) {
            $table->string('condition', 20)->default('baik')->after('kemenkes_permit_no');
            $table->string('loan_status', 20)->default('tersedia')->after('condition');
            $table->foreignId('borrowed_by_unit_id')->nullable()->after('loan_status')->constrained('units')->nullOnDelete();
            $table->timestamp('borrowed_at')->nullable()->after('borrowed_by_unit_id');
        });

        Schema::create('asset_loans', function (Blueprint $table) {
            $table->id();
            $table->string('loan_no', 25)->unique();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('borrower_name', 100);
            $table->string('borrower_phone', 20)->nullable();
            $table->string('purpose', 255)->nullable();
            $table->string('status', 25)->default('diajukan'); // diajukan, dipinjam, dikembalikan, ditolak
            $table->timestamp('requested_at')->useCurrent();
            $table->timestamp('borrowed_at')->nullable();
            $table->date('due_return_at')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->string('condition_on_return', 20)->nullable();
            $table->string('return_notes', 255)->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_loans');

        Schema::table('assets', function (Blueprint $table) {
            $table->dropForeign(['borrowed_by_unit_id']);
            $table->dropColumn(['condition', 'loan_status', 'borrowed_by_unit_id', 'borrowed_at']);
        });

        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('condition');
        });
    }
};
