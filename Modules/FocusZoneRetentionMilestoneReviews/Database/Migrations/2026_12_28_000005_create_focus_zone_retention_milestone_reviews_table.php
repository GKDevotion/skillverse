<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('focus_zone_retention_milestone_reviews',function(Blueprint $t){
  $t->bigIncrements('id'); $t->unsignedBigInteger('user_id'); $t->unsignedBigInteger('milestone_id');
  $t->string('review_outcome',25)->default('pending'); $t->text('review_notes')->nullable();
  $t->date('reviewed_on')->nullable(); $t->timestamps();
  $t->index(['user_id','milestone_id'],'fz_rmr_milestone_idx'); $t->index(['user_id','review_outcome'],'fz_rmr_outcome_idx');
 }); }
 public function down(): void { Schema::dropIfExists('focus_zone_retention_milestone_reviews'); }
};