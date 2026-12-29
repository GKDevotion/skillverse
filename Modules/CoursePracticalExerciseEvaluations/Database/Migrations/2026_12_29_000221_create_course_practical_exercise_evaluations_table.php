<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if(Schema::hasTable('course_practical_exercise_evaluations')) return;
  Schema::create('course_practical_exercise_evaluations',function(Blueprint $table) {
   $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
   $table->string('title',180); $table->string('reference',100)->nullable();
   $table->string('status',24)->default('draft'); $table->date('due_date')->nullable();
   $table->text('notes')->nullable(); $table->timestamps(); $table->softDeletes();
   $table->index('user_id','sv547_user_idx'); $table->index('status','sv547_status_idx'); $table->index('due_date','sv547_due_idx');
  });
 }
 public function down(): void { Schema::dropIfExists('course_practical_exercise_evaluations'); }
};
