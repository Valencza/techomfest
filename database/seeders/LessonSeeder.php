<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('lesson')->insert([
            [
                'name_lesson' => 'Bahasa Inggris',
                'created_at' => Carbon::now(),
            ],
            [
                'name_lesson' => 'Bahasa Indonesia',
                'created_at' => Carbon::now(),
            ],
            [
                'name_lesson' => 'Bahasa Jawa',
                'created_at' => Carbon::now(),
            ]
        ]);
    }
}
