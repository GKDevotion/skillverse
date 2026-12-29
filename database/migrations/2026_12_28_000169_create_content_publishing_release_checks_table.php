<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('content_publishing_release_checks')) {
            return;
        }

        Schema::create('content_publishing_release_checks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index('idx_content_publishing_user');
            $table->string('title', 180);
            $table->string('reference_code', 80)->nullable();
            $table->string('status', 40)->default('open');
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'status'], 'idx_content_publish_usr_status');
            $table->index('due_date', 'idx_content_publishing_due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_publishing_release_checks');
    }
};
