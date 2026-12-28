<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_sustainment_evidence')) {
            return;
        }

        Schema::create('focus_zone_retention_sustainment_evidence', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('title', 180);
            $table->string('evidence_type', 60)->default('document');
            $table->string('reference', 500)->nullable();
            $table->text('description')->nullable();
            $table->date('recorded_on')->nullable();
            $table->string('status', 24)->default('active');
            $table->timestamps();

            $table->index('user_id', 'fzs_ev_user_idx');
            $table->index('status', 'fzs_ev_status_idx');
            $table->index('recorded_on', 'fzs_ev_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_sustainment_evidence');
    }
};
