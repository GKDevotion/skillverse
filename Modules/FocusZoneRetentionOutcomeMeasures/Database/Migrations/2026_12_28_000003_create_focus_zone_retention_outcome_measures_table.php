<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_outcome_measures')) {
            return;
        }

        Schema::create('focus_zone_retention_outcome_measures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('measure_name', 180);
            $table->string('unit', 40)->nullable();
            $table->decimal('baseline_value', 14, 3)->nullable();
            $table->decimal('target_value', 14, 3)->nullable();
            $table->decimal('actual_value', 14, 3)->nullable();
            $table->date('measured_on');
            $table->string('status', 24)->default('tracking');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('user_id', 'fzrom_user_idx');
            $table->index('measured_on', 'fzrom_date_idx');
            $table->index('status', 'fzrom_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_outcome_measures');
    }
};
