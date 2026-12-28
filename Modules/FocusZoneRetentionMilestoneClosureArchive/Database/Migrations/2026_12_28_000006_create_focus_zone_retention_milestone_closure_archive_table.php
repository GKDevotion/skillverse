<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_milestone_closure_archive')) {
            return;
        }

        Schema::create('focus_zone_retention_milestone_closure_archive', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('milestone_id');
            $table->string('archive_reference', 100);
            $table->string('archive_title', 180);
            $table->string('archive_location', 500)->nullable();
            $table->string('record_category', 60)->default('closure_summary');
            $table->date('archived_on')->nullable();
            $table->date('review_due_on')->nullable();
            $table->string('retention_status', 30)->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique('archive_reference', 'fzcmca_ref_uq');
            $table->index('user_id', 'fzcmca2_user_idx');
            $table->index('milestone_id', 'fzcmca2_mile_idx');
            $table->index('retention_status', 'fzcmca2_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_milestone_closure_archive');
    }
};
