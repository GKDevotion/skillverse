<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('email_templates',function(Blueprint $table){
   $table->id(); $table->string('key',100)->unique(); $table->string('subject',191);
   $table->longText('html_body'); $table->boolean('is_active')->default(true); $table->timestamps();
  });
  Schema::create('user_notification_preferences',function(Blueprint $table){
   $table->id(); $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
   $table->boolean('email_product_updates')->default(true);
   $table->boolean('email_learning_reminders')->default(true);
   $table->boolean('email_community_activity')->default(true);
   $table->timestamps();
  });
 }
 public function down(): void {
  Schema::dropIfExists('user_notification_preferences');
  Schema::dropIfExists('email_templates');
 }
};
