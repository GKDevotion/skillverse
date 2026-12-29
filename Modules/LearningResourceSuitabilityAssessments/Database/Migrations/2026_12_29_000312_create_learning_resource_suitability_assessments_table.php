<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('learning_resource_suitability_assessments')) {
            return;
        }

        Schema::create('learning_resource_suitability_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 180);
            $table->string('reference_code', 80)->nullable();
            $table->string('status', 30)->default('pending');
            $table->date('reviewed_on')->nullable();
            $table->date('due_on')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('user_id', 'sv638_user_idx');
            $table->index('status', 'sv638_status_idx');
            $table->index('due_on', 'sv638_due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_resource_suitability_assessments');
    }
};
