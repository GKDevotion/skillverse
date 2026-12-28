<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('focus_zone_retention_milestone_acknowledgements')) {
            Schema::create('focus_zone_retention_milestone_acknowledgements', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('milestone_id');
                $table->string('participant_name', 160);
                $table->string('participant_role', 100)->nullable();
                $table->string('acknowledgement_type', 30)->default('reviewed');
                $table->text('comment')->nullable();
                $table->date('acknowledged_on');
                $table->string('reference_code', 80)->nullable();
                $table->timestamps();
            });
        }

        // Short, explicit names avoid MySQL's 64-character identifier limit.
        // This also repairs the index set if the previous migration created
        // the table before failing while adding automatically named indexes.
        $indexes = collect(Schema::getIndexes('focus_zone_retention_milestone_acknowledgements'))->pluck('name')->all();
        Schema::table('focus_zone_retention_milestone_acknowledgements', function (Blueprint $table) use ($indexes) {
            if (!in_array('fz_ma_user_idx', $indexes, true)) {
                $table->index('user_id', 'fz_ma_user_idx');
            }
            if (!in_array('fz_ma_milestone_idx', $indexes, true)) {
                $table->index('milestone_id', 'fz_ma_milestone_idx');
            }
            if (!in_array('fz_ma_user_date_idx', $indexes, true)) {
                $table->index(['user_id', 'acknowledged_on'], 'fz_ma_user_date_idx');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_milestone_acknowledgements');
    }
};
