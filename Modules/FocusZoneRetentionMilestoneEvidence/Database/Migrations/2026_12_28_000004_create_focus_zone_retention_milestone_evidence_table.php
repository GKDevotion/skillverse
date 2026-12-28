<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('focus_zone_retention_milestone_evidence', function(Blueprint $t) {
  $t->bigIncrements('id'); $t->unsignedBigInteger('user_id'); $t->unsignedBigInteger('milestone_id');
  $t->string('original_name',255); $t->string('stored_path',500); $t->string('mime_type',120);
  $t->unsignedBigInteger('file_size'); $t->string('disk',40)->default('local'); $t->timestamps();
  $t->index(['user_id','milestone_id'],'fz_rme_milestone_idx');
 }); }
 public function down(): void { Schema::dropIfExists('focus_zone_retention_milestone_evidence'); }
};