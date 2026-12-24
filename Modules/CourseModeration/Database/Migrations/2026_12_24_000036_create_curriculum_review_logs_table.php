<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { if(!Schema::hasTable('curriculum_review_logs')) Schema::create('curriculum_review_logs',function(Blueprint $table){$table->id();$table->unsignedBigInteger('curriculum_draft_id')->index('crl_draft_idx');$table->unsignedBigInteger('reviewer_id')->index('crl_reviewer_idx');$table->string('decision',24);$table->text('feedback')->nullable();$table->timestamps();}); }
 public function down(): void { Schema::dropIfExists('curriculum_review_logs'); }
};
