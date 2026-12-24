<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('platform_daily_metrics', function (Blueprint $table) {
            $table->id();
            $table->date('metric_date');
            $table->string('metric_key', 80);
            $table->unsignedBigInteger('metric_value')->default(0);
            $table->timestamps();
            $table->unique(['metric_date', 'metric_key'], 'platform_metric_date_key_unique');
        });
        Schema::create('analytics_page_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event_name', 80);
            $table->string('page_path', 500)->nullable();
            $table->date('event_date');
            $table->string('session_hash', 64)->nullable();
            $table->timestamps();
            $table->index(['event_date', 'event_name']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('analytics_page_events');
        Schema::dropIfExists('platform_daily_metrics');
    }
};
