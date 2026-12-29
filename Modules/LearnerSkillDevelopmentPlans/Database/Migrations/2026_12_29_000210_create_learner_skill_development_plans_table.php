<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('learner_skill_development_plans')) {
            return;
        }

        Schema::create('learner_skill_development_plans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('title', 180);
            $table->string('reference_code', 80)->nullable();
            $table->string('status', 40)->default('pending');
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('user_id', 'sv516_user_idx');
            $table->index('status', 'sv516_status_idx');
            $table->index('due_date', 'sv516_due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learner_skill_development_plans');
    }
};
