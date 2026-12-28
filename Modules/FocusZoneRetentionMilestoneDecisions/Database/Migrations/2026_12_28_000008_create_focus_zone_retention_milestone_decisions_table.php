<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('focus_zone_retention_milestone_decisions')) {
            Schema::create('focus_zone_retention_milestone_decisions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('milestone_id');
                $table->string('decision_title', 180);
                $table->string('decision_type', 30)->default('other');
                $table->text('decision_details')->nullable();
                $table->text('rationale')->nullable();
                $table->date('decided_on');
                $table->string('status', 20)->default('active');
                $table->timestamps();
            });
        }

        $indexes = collect(Schema::getIndexes('focus_zone_retention_milestone_decisions'))->pluck('name')->all();
        Schema::table('focus_zone_retention_milestone_decisions', function (Blueprint $table) use ($indexes) {
            if (!in_array('fz_md_user_idx', $indexes, true)) {
                $table->index('user_id', 'fz_md_user_idx');
            }
            if (!in_array('fz_md_milestone_idx', $indexes, true)) {
                $table->index('milestone_id', 'fz_md_milestone_idx');
            }
            if (!in_array('fz_md_user_date_idx', $indexes, true)) {
                $table->index(['user_id', 'decided_on'], 'fz_md_user_date_idx');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_milestone_decisions');
    }
};
