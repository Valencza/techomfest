<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class BacaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Bacaan untuk latihan 1 - Reading Books
        DB::table('bacaan')->insert([
            'id_bacaan' => 1,
            'id_lesson' => 1,
            'lesson' => 'Argumentasi Dasar',
            'id_material' => 1,
            'id_latihan' => 1,
            'soal_bacaan' => 'Reading books is one of the most effective ways to improve language skills. When you read regularly, you encounter a wide variety of words and sentence structures that you might not use in everyday conversation. This exposure helps expand your vocabulary and understanding of grammar. Research shows that students who read more books tend to score higher on language exams and have better comprehension abilities.',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Bacaan untuk latihan 2 - Exercise
        DB::table('bacaan')->insert([
            'id_bacaan' => 2,
            'id_lesson' => 1,
            'lesson' => 'Argumentasi Dasar',
            'id_material' => 1,
            'id_latihan' => 2,
            'soal_bacaan' => 'Physical exercise plays a crucial role in maintaining overall health and fitness. Regular physical activity strengthens the cardiovascular system, improves muscle tone, and boosts the immune system. Medical studies have consistently shown that people who exercise regularly are less likely to develop chronic diseases such as heart disease, diabetes, and obesity. The benefits of exercise extend beyond physical health to mental well-being.',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Bacaan untuk latihan 3 - Second Language
        DB::table('bacaan')->insert([
            'id_bacaan' => 3,
            'id_lesson' => 1,
            'lesson' => 'Argumentasi Dasar',
            'id_material' => 1,
            'id_latihan' => 3,
            'soal_bacaan' => 'Learning a second language has been proven to enhance cognitive abilities in various ways. The process of learning and switching between languages requires mental flexibility and adaptability. Bilingual individuals often demonstrate superior problem-solving skills and creative thinking abilities. Neuroscience research indicates that bilingualism can even delay the onset of age-related cognitive decline.',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Bacaan untuk latihan 4 - Technology in Education
        DB::table('bacaan')->insert([
            'id_bacaan' => 4,
            'id_lesson' => 1,
            'lesson' => 'Argumentasi Dasar',
            'id_material' => 1,
            'id_latihan' => 4,
            'soal_bacaan' => 'The integration of technology in classrooms has transformed the learning experience for students. Educational apps and digital platforms provide multimedia content, interactive simulations, and instant feedback that traditional teaching methods cannot match. Studies show that students who use educational technology demonstrate higher levels of engagement and participation in lessons. Technology makes abstract concepts more concrete and accessible.',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Bacaan untuk latihan 5 - Breakfast
        DB::table('bacaan')->insert([
            'id_bacaan' => 5,
            'id_lesson' => 1,
            'lesson' => 'Argumentasi Dasar',
            'id_material' => 1,
            'id_latihan' => 5,
            'soal_bacaan' => 'Eating breakfast is often called the most important meal of the day, and for good reason. Breakfast provides essential nutrients and glucose that fuel brain function and energy levels throughout the morning. Students who eat breakfast regularly show improved concentration, better memory retention, and enhanced academic performance. Skipping breakfast can lead to fatigue, difficulty focusing, and lower productivity.',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
