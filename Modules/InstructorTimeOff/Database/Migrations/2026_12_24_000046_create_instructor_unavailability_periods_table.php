<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('instructor_unavailability_periods')) {
            Schema::create('instructor_unavailability_periods', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('instructor_id')->index();
                $table->dateTime('starts_at');
                $table->dateTime('ends_at');
                $table->string('reason', 160)->nullable();
                $table->timestamps();
                $table->index(['instructor_id','starts_at'], 'iup_instructor_start_idx');
            });
        }
    }
    public function down(): void { Schema::dropIfExists('instructor_unavailability_periods'); }
};
