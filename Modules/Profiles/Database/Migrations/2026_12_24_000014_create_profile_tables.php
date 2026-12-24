
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('user_profiles', 'headline')) {
                $table->string('headline', 160)->nullable();
            }

            if (!Schema::hasColumn('user_profiles', 'website_url')) {
                $table->string('website_url', 2048)->nullable();
            }

            if (!Schema::hasColumn('user_profiles', 'location_label')) {
                $table->string('location_label', 120)->nullable();
            }

            if (!Schema::hasColumn('user_profiles', 'is_public')) {
                $table->boolean('is_public')->default(true);
            }
        });
    }

    public function down(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            $columns = [];

            foreach ([
                'headline',
                'website_url',
                'location_label',
                'is_public',
            ] as $column) {
                if (Schema::hasColumn('user_profiles', $column)) {
                    $columns[] = $column;
                }
            }

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
