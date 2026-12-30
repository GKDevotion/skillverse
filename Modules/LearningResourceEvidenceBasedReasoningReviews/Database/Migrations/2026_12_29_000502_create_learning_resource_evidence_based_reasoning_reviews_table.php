<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('learning_resource_evidence_based_reasoning_reviews')) {
            Schema::create('learning_resource_evidence_based_reasoning_reviews', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('title', 180)->nullable();
                $table->text('description')->nullable();
                $table->string('status', 30)->default('pending');
                $table->unsignedTinyInteger('score')->nullable();
                $table->text('review_notes')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->index('user_id', 'sv828_user_idx');
                $table->index('status', 'sv828_status_idx');
                $table->index('created_at', 'sv828_created_idx');
            });
        }
        if (Schema::hasTable('learning_resource_evidence_based_reasoning_reviews') && Schema::hasColumn('learning_resource_evidence_based_reasoning_reviews', 'user_id') && Schema::hasTable('users')) {
            $exists = DB::table('information_schema.TABLE_CONSTRAINTS')
                ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', 'learning_resource_evidence_based_reasoning_reviews')
                ->where('CONSTRAINT_NAME', 'sv828_user_fk')
                ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')->exists();
            if (!$exists) {
                Schema::table('learning_resource_evidence_based_reasoning_reviews', function (Blueprint $table) {
                    $table->foreign('user_id', 'sv828_user_fk')
                        ->references('id')->on('users')->nullOnDelete();
                });
            }
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('learning_resource_evidence_based_reasoning_reviews');
    }
};
