<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if(Schema::hasTable('learning_support_effectiveness_assessments')) return;
  Schema::create('learning_support_effectiveness_assessments',function(Blueprint $table) {
   $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
   $table->string('title',180); $table->string('reference',100)->nullable();
   $table->string('status',24)->default('draft'); $table->date('due_date')->nullable();
   $table->text('notes')->nullable(); $table->timestamps(); $table->softDeletes();
   $table->index('user_id','sv564_user_idx'); $table->index('status','sv564_status_idx'); $table->index('due_date','sv564_due_idx');
  });
 }
 public function down(): void { Schema::dropIfExists('learning_support_effectiveness_assessments'); }
};
