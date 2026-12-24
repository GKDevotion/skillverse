<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('subcategories', function(Blueprint $t) {
  $t->id(); $t->foreignId('category_id')->constrained()->cascadeOnDelete(); $t->string('name',120);
  $t->string('slug',191)->unique(); $t->string('short_description',255)->nullable(); $t->unsignedInteger('sort_order')->default(0);
  $t->boolean('is_active')->default(true)->index(); $t->timestamps(); $t->softDeletes();
  $t->index(['category_id','is_active','sort_order'],'subcat_category_active_order_idx');
 }); }
 public function down(): void { Schema::dropIfExists('subcategories'); }
};
