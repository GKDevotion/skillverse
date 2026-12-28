<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_meeting_minutes')) return;
        Schema::create('focus_zone_retention_governance_meeting_minutes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('meeting_title', 180)->nullable();
            $table->date('meeting_date')->nullable();
            $table->text('attendees')->nullable();
            $table->text('decisions')->nullable();
            $table->text('follow_up')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'sv96_06_user_created_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_retention_governance_meeting_minutes'); }
};
