<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_closure_communications')) {
            return;
        }

        Schema::create('focus_zone_retention_closure_communications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('milestone_id')->nullable();
            $table->string('subject', 180);
            $table->string('audience', 160)->nullable();
            $table->string('channel', 40)->default('other');
            $table->date('communication_date')->nullable();
            $table->string('status', 30)->default('planned');
            $table->text('summary')->nullable();
            $table->text('follow_up_note')->nullable();
            $table->timestamps();
            $table->index('user_id', 'fzrcc_user_idx');
            $table->index('milestone_id', 'fzrcc_milestone_idx');
            $table->index('status', 'fzrcc_status_idx');
            $table->index('communication_date', 'fzrcc_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_closure_communications');
    }
};
