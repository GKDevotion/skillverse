<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('instructor_session_bookings')) {
            return;
        }

        Schema::table('instructor_session_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('instructor_session_bookings', 'checkin_code_hash')) {
                $table->string('checkin_code_hash', 64)->nullable();
            }
            if (!Schema::hasColumn('instructor_session_bookings', 'checkin_expires_at')) {
                $table->timestamp('checkin_expires_at')->nullable();
            }
            if (!Schema::hasColumn('instructor_session_bookings', 'checked_in_at')) {
                $table->timestamp('checked_in_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Shared booking table: intentionally do not drop columns during rollback.
    }
};
