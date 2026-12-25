<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('focus_zone_maintenance_tasks')) Schema::create('focus_zone_maintenance_tasks', function(Blueprint $t){
   $t->id(); $t->unsignedBigInteger('user_id')->index(); $t->unsignedBigInteger('focus_zone_id')->nullable()->index();
   $t->string('title',150); $t->string('maintenance_type',30)->default('cleaning'); $t->string('frequency',20)->default('weekly');
   $t->date('next_due_on')->nullable(); $t->boolean('is_active')->default(true); $t->timestamps(); $t->index(['user_id','is_active'],'fzmt_user_active_idx');
  });
  if (!Schema::hasTable('focus_zone_maintenance_logs')) Schema::create('focus_zone_maintenance_logs', function(Blueprint $t){
   $t->id(); $t->unsignedBigInteger('user_id')->index(); $t->unsignedBigInteger('maintenance_task_id')->index();
   $t->date('completed_on'); $t->unsignedSmallInteger('duration_minutes')->default(0); $t->text('notes')->nullable(); $t->timestamps();
   $t->index(['user_id','completed_on'],'fzml_user_day_idx');
  });
 }
 public function down(): void { Schema::dropIfExists('focus_zone_maintenance_logs'); Schema::dropIfExists('focus_zone_maintenance_tasks'); }
};
