<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('categories', function(Blueprint $t) {
  $t->id(); $t->string('name',120); $t->string('slug',191)->unique(); $t->string('short_description',255)->nullable();
  $t->text('description')->nullable(); $t->string('icon',80)->nullable(); $t->string('thumbnail_path')->nullable();
  $t->unsignedInteger('sort_order')->default(0); $t->boolean('is_active')->default(true)->index();
  $t->timestamps(); $t->softDeletes(); $t->index(['is_active','sort_order']);
 }); }
 public function down(): void { Schema::dropIfExists('categories'); }
};
