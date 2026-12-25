<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('zone_checklist_completions')) return;
        Schema::create('zone_checklist_completions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('zone_checklist_item_id')->index();
            $table->date('completed_on');
            $table->timestamps();
            $table->unique(['user_id', 'zone_checklist_item_id', 'completed_on'], 'zcc_user_item_day_uq');
        });
    }
    public function down(): void { Schema::dropIfExists('zone_checklist_completions'); }
};
