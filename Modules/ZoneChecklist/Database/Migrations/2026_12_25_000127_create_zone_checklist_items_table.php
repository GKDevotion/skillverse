<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('zone_checklist_items')) return;
        Schema::create('zone_checklist_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('focus_zone_id')->nullable()->index();
            $table->string('label', 150);
            $table->string('check_group', 30)->default('workspace');
            $table->boolean('is_essential')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['user_id', 'is_active'], 'zci_user_active_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('zone_checklist_items'); }
};
