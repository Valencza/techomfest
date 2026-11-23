<?php

namespace Database\Seeders;

use App\Models\Mission;
use Illuminate\Database\Seeder;

class MissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $missions = [
            ['level_id' => 1, 'mission_description' => 'Do practice questions with under 300 seconds (five minutes)', 'point' => 5],
            ['level_id' => 1, 'mission_description' => 'Do a practice problem with under 13 steps', 'point' => 5],
            ['level_id' => 2, 'mission_description' => 'Do practice questions with under 240 seconds (four minutes)', 'point' => 8],
            ['level_id' => 2, 'mission_description' => 'Do a practice problem with under 7 steps', 'point' => 8],
            ['level_id' => 3, 'mission_description' => 'Do practice questions with under 120 seconds (two minutes)', 'point' => 12],
            ['level_id' => 3, 'mission_description' => 'Do a practice problem with under 5 steps', 'point' => 12],
            ['level_id' => 4, 'mission_description' => 'Do practice questions with under 60 seconds (one minutes)', 'point' => 15],
            ['level_id' => 4, 'mission_description' => 'Do a practice problem with under 3 steps', 'point' => 15],
            ['level_id' => 5, 'mission_description' => 'Do practice questions with under 10 seconds', 'point' => 20],
            ['level_id' => 5, 'mission_description' => 'Do a practice problem with under 2 steps', 'point' => 20],
        ];

        foreach ($missions as $mission) {
            Mission::create($mission);
        }
    }
}
