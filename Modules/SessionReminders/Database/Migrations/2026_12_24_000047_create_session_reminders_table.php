<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('session_reminders')) {
            Schema::create('session_reminders', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('booking_id')->index();
                $table->unsignedBigInteger('recipient_id')->index();
                $table->string('reminder_key', 40);
                $table->dateTime('send_at')->index();
                $table->string('status', 20)->default('pending')->index();
                $table->timestamp('sent_at')->nullable();
                $table->text('error_message')->nullable();
                $table->timestamps();
                $table->unique(['booking_id','recipient_id','reminder_key'], 'sr_booking_recipient_key_uq');
            });
        }
    }
    public function down(): void { Schema::dropIfExists('session_reminders'); }
};
