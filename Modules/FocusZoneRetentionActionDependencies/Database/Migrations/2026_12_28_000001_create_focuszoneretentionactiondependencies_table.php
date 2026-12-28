<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('focus_zone_retention_action_dependencies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('action_id');
            $table->unsignedBigInteger('depends_on_action_id');
            $table->string('dependency_note', 500)->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamps();
            $table->unique(['user_id', 'action_id', 'depends_on_action_id'], 'fz_rad_unique');
            $table->index(['user_id', 'action_id'], 'fz_rad_action_idx');
            $table->index(['user_id', 'depends_on_action_id'], 'fz_rad_parent_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_action_dependencies');
    }
};
