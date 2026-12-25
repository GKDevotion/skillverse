<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('focus_zone_payment_reconciliations')) return;
        Schema::create('focus_zone_payment_reconciliations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('payment_id')->index('fz_pr_payment_idx');
            $table->string('reconciliation_status', 24)->default('pending');
            $table->string('statement_reference', 120)->nullable();
            $table->date('statement_date')->nullable();
            $table->text('note')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'reconciliation_status'], 'fz_pr_user_status_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_payment_reconciliations'); }
};
