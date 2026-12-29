<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('content_metadata_quality_checks')) {
            return;
        }

        Schema::create('content_metadata_quality_checks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index('idx_content_metadata_q_user');
            $table->string('title', 180);
            $table->string('reference_code', 80)->nullable();
            $table->string('status', 40)->default('open');
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'status'], 'idx_content_metadat_usr_status');
            $table->index('due_date', 'idx_content_metadata_q_due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_metadata_quality_checks');
    }
};
