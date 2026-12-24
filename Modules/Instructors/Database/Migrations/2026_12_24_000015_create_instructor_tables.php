
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [];

        if (!Schema::hasColumn('instructor_profiles', 'public_name')) {
            $columns[] = 'public_name';
        }

        if (!Schema::hasColumn('instructor_profiles', 'website_url')) {
            $columns[] = 'website_url';
        }

        if (!empty($columns)) {
            Schema::table('instructor_profiles', function (Blueprint $table) use ($columns) {
                if (in_array('public_name', $columns, true)) {
                    $table->string('public_name', 120)->nullable();
                }

                if (in_array('website_url', $columns, true)) {
                    $table->string('website_url', 2048)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        $columns = [];

        foreach (['public_name', 'website_url'] as $column) {
            if (Schema::hasColumn('instructor_profiles', $column)) {
                $columns[] = $column;
            }
        }

        if (!empty($columns)) {
            Schema::table('instructor_profiles', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
