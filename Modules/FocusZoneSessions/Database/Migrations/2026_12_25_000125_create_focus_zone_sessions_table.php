<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('focus_zone_sessions')) return;
        Schema::create('focus_zone_sessions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('focus_zone_id')->nullable()->index();
            $table->date('session_date');
            $table->unsignedSmallInteger('prepared_minutes')->default(0);
            $table->unsignedTinyInteger('readiness_rating')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'session_date', 'focus_zone_id'], 'fz_session_user_date_zone_uq');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_sessions'); }
};
