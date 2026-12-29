<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('learning_resource_accessibility_checks')) {
            return;
        }

        Schema::create('learning_resource_accessibility_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 180);
            $table->string('reference', 100)->nullable();
            $table->string('status', 24)->default('draft');
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('user_id', 'sv538_user_idx');
            $table->index('status', 'sv538_status_idx');
            $table->index('due_date', 'sv538_due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_resource_accessibility_checks');
    }
};
