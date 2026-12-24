<?php

namespace Modules\Gamification\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Gamification\Models\Badge;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            ['name' => 'First Steps', 'slug' => 'first-steps', 'description' => 'Earn your first 10 points.', 'icon' => 'award', 'points_threshold' => 10],
            ['name' => 'Curious Mind', 'slug' => 'curious-mind', 'description' => 'Earn 100 learning points.', 'icon' => 'lightbulb', 'points_threshold' => 100],
            ['name' => 'Knowledge Seeker', 'slug' => 'knowledge-seeker', 'description' => 'Earn 500 learning points.', 'icon' => 'graduation-cap', 'points_threshold' => 500],
            ['name' => 'Skill Champion', 'slug' => 'skill-champion', 'description' => 'Earn 1000 learning points.', 'icon' => 'trophy', 'points_threshold' => 1000],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(['slug' => $badge['slug']], $badge + ['is_active' => true]);
        }
    }
}
