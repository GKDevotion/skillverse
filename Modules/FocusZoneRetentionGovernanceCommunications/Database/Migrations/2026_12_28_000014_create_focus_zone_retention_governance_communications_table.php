<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_communications')) return;
        Schema::create('focus_zone_retention_governance_communications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('subject', 180)->nullable();
            $table->string('audience', 180)->nullable();
            $table->string('channel', 180)->nullable();
            $table->date('sent_date')->nullable();
            $table->text('message_summary')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'sv96_05_user_created_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_retention_governance_communications'); }
};
