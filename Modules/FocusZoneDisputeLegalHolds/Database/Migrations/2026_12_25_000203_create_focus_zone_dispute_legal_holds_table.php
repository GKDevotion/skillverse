<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_dispute_legal_holds')) return;

        Schema::create('focus_zone_dispute_legal_holds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('archive_id');
            $table->string('hold_reference', 80)->nullable();
            $table->string('hold_reason', 32);
            $table->text('details')->nullable();
            $table->date('started_on');
            $table->date('released_on')->nullable();
            $table->string('status', 16)->default('active');
            $table->timestamps();
            $table->index(['user_id', 'archive_id'], 'fz_legal_hold_owner_idx');
            $table->index(['user_id', 'status'], 'fz_legal_hold_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_dispute_legal_holds');
    }
};
