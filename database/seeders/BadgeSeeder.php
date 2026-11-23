<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;
use Str;
class BadgeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $badges = [
            ['badge_name' => 'Level 1 Badge', 'type' => 'level', 'value' => 1, 'badge_picture' => 'badges/Level-1.png'],
            ['badge_name' => 'Level 2 Badge', 'type' => 'level', 'value' => 2, 'badge_picture' => 'badges/Level-2.png'],
            ['badge_name' => 'Level 3 Badge', 'type' => 'level', 'value' => 3, 'badge_picture' => 'badges/Level-3.png'],
            ['badge_name' => 'Mission Time Badge', 'type' => 'mission', 'value' => 1, 'badge_picture' => 'badges/Mission-Time.png'],
            ['badge_name' => 'Mission Step Badge', 'type' => 'mission', 'value' => 1, 'badge_picture' => 'badges/Mission-Step.png'],
            ['badge_name' => 'Task Time Badge', 'type' => 'task', 'value' => 1, 'badge_picture' => 'badges/Task-Time.png'],
            ['badge_name' => 'Task Step Badge', 'type' => 'task', 'value' => 1, 'badge_picture' => 'badges/Task-Step.png'],
            ['badge_name' => '6 Star Badge', 'type' => 'star', 'value' => 6, 'badge_picture' => 'badges/Star-6.png'],
            ['badge_name' => '12 Star Badge', 'type' => 'star', 'value' => 12, 'badge_picture' => 'badges/Star-12.png'],
            ['badge_name' => '18 Star Badge', 'type' => 'star', 'value' => 18, 'badge_picture' => 'badges/Star-18.png'],
        ];

        foreach ($badges as $badge) {
            Badge::create([
                'type' => $badge['type'],
                'value' => $badge['value'],
                'badge_name' => $badge['badge_name'],
                'badge_picture' => $badge['badge_picture'],
            ]);
        }
    }
}
