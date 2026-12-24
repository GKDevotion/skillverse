<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('seo_metadata',function(Blueprint $table){
   $table->id(); $table->string('entity_type',80); $table->unsignedBigInteger('entity_id');
   $table->string('meta_title',191)->nullable(); $table->string('meta_description',320)->nullable();
   $table->string('canonical_url',2048)->nullable(); $table->string('robots',80)->default('index,follow');
   $table->timestamps(); $table->unique(['entity_type','entity_id'],'seo_entity_unique');
  });
 }
 public function down(): void { Schema::dropIfExists('seo_metadata'); }
};
