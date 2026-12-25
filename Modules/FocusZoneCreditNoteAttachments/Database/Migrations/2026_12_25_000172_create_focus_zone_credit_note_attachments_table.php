<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (Schema::hasTable('focus_zone_credit_note_attachments')) return;
  Schema::create('focus_zone_credit_note_attachments',function(Blueprint $table){
   $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
   $table->unsignedBigInteger('credit_note_id')->index('fz_cna2_credit_idx');
   $table->string('original_name',180); $table->string('stored_path',500);
   $table->string('mime_type',100); $table->unsignedInteger('file_size');
   $table->timestamps(); $table->index(['user_id','credit_note_id'],'fz_cna2_owner_idx');
  });
 }
 public function down(): void { Schema::dropIfExists('focus_zone_credit_note_attachments'); }
};
