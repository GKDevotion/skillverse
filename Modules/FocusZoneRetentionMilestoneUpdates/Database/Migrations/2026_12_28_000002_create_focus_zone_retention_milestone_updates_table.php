<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('focus_zone_retention_milestone_updates', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('milestone_id');
            $table->string('update_type', 30)->default('progress');
            $table->text('update_note');
            $table->timestamps();
            $table->index(['user_id', 'milestone_id'], 'fz_rmu_milestone_idx');
            $table->index(['user_id', 'created_at'], 'fz_rmu_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_milestone_updates');
    }
};
