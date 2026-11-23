<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SoalArgumentasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Soal 1
        DB::table('soal')->insert([
            'id' => 1,
            'lesson_id' => 1,
            'soal' => 'Reading books regularly improves vocabulary and comprehension skills. Therefore, students who read more books tend to perform better in language exams.',
            'bobot' => 10,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Soal 2
        DB::table('soal')->insert([
            'id' => 2,
            'lesson_id' => 1,
            'soal' => 'Exercise helps maintain physical fitness. People who exercise regularly are less likely to develop chronic diseases.',
            'bobot' => 10,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Soal 3
        DB::table('soal')->insert([
            'id' => 3,
            'lesson_id' => 1,
            'soal' => 'Learning a second language enhances cognitive abilities. Bilingual individuals often show improved problem-solving skills.',
            'bobot' => 10,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Soal 4
        DB::table('soal')->insert([
            'id' => 4,
            'lesson_id' => 1,
            'soal' => 'Using technology in classrooms makes learning more interactive. Students who use educational apps show better engagement in lessons.',
            'bobot' => 10,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Soal 5
        DB::table('soal')->insert([
            'id' => 5,
            'lesson_id' => 1,
            'soal' => 'Eating breakfast daily improves concentration and energy levels. Students who eat breakfast regularly tend to have better academic performance.',
            'bobot' => 10,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
