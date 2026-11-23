<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $tasks = [
            ['level_id' => 1, 'task_description' => 'Do a practice problem with under 16 steps', 'xp_value' => 2],
            ['level_id' => 1, 'task_description' => 'Do practice questions with under 420 seconds (seven minutes)', 'xp_value' => 2],
            ['level_id' => 1, 'task_description' => 'Do a practice problem with under 14 steps', 'xp_value' => 4],
            ['level_id' => 1, 'task_description' => 'Do practice questions with under 360 seconds (six minutes)', 'xp_value' => 4],
            ['level_id' => 2, 'task_description' => 'Do a practice problem with under 12 steps', 'xp_value' => 6],
            ['level_id' => 2, 'task_description' => 'Do practice questions with under 270 seconds (four and half minutes)', 'xp_value' => 6],
            ['level_id' => 2, 'task_description' => 'Do a practice problem with under 10 steps', 'xp_value' => 8],
            ['level_id' => 3, 'task_description' => 'Do practice questions with under 180 seconds (three and half minutes)', 'xp_value' => 8],
            ['level_id' => 3, 'task_description' => 'Do a practice problem with under 9 steps', 'xp_value' => 10],
            ['level_id' => 3, 'task_description' => 'Do practice questions with under 150 seconds (two minutes)', 'xp_value' => 12],
            ['level_id' => 4, 'task_description' => 'Do a practice problem with under 8 steps', 'xp_value' => 12],
            ['level_id' => 4, 'task_description' => 'Do practice questions with under 90 seconds (one and half minutes)', 'xp_value' => 14],
            ['level_id' => 4, 'task_description' => 'Do a practice problem with under 6 steps', 'xp_value' => 14],
            ['level_id' => 5, 'task_description' => 'Do a practice problem with under 4 steps', 'xp_value' => 20],
            ['level_id' => 5, 'task_description' => 'Do practice questions with under 30 seconds', 'xp_value' => 20],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }

    }
}
