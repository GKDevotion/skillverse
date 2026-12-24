<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('content_view_events')) return;
        Schema::create('content_view_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index('cve_user_idx');
            $table->string('content_type', 40);
            $table->unsignedBigInteger('content_id');
            $table->timestamp('viewed_at')->useCurrent();
            $table->timestamps();
            $table->index(['content_type', 'content_id'], 'cve_content_idx');
            $table->index(['user_id', 'viewed_at'], 'cve_user_viewed_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('content_view_events'); }
};
