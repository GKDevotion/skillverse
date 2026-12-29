<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('learning_content_update_suggestions')) {
            return;
        }

        Schema::create('learning_content_update_suggestions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('title', 180);
            $table->string('reference_code', 80)->nullable();
            $table->string('status', 40)->default('pending');
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('user_id', 'sv498_user_idx');
            $table->index('status', 'sv498_status_idx');
            $table->index('due_date', 'sv498_due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_content_update_suggestions');
    }
};
