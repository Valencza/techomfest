<?php

namespace Database\Seeders;

use App\Models\Claims;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ClaimsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now();

        DB::table('claims')->insert([
            // Latihan 1 - default format
            [
                'id_lesson' => 1,
                'id_latihan' => 1,
                'id_material' => 1,
                'claim' => 'Reading books regularly improves vocabulary and comprehension skills',
                'format_type' => Claims::FORMAT_DEFAULT,
                'is_additional_question' => 0,
                'is_correct' => 0,
                'feedback' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // Latihan 2 - normal format
            [
                'id_lesson' => 1,
                'id_latihan' => 2,
                'id_material' => 1,
                'claim' => 'Exercise helps maintain physical fitness',
                'format_type' => Claims::FORMAT_NORMAL,
                'is_additional_question' => 0,
                'is_correct' => 0,
                'feedback' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // Latihan 3 - ideal format (main claim)
            [
                'id_lesson' => 1,
                'id_latihan' => 3,
                'id_material' => 1,
                'claim' => 'Learning a second language enhances cognitive abilities',
                'format_type' => Claims::FORMAT_IDEAL,
                'is_additional_question' => 0,
                'is_correct' => 1,
                'feedback' => 'Correct. This is the best main argument for the passage.',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // Latihan 3 - ideal format (single claim option)
            [
                'id_lesson' => 0,
                'id_latihan' => 3,
                'id_material' => 1,
                'claim' => 'Bilingual practice trains working memory and flexible thinking',
                'format_type' => Claims::FORMAT_IDEAL,
                'is_additional_question' => 1,
                'is_correct' => 1,
                'feedback' => 'Correct. This argument supports the claim with a cognitive mechanism.',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // Latihan 4 - default format
            [
                'id_lesson' => 1,
                'id_latihan' => 4,
                'id_material' => 1,
                'claim' => 'Using technology in classrooms makes learning more interactive',
                'format_type' => Claims::FORMAT_DEFAULT,
                'is_additional_question' => 0,
                'is_correct' => 0,
                'feedback' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // Latihan 5 - normal format
            [
                'id_lesson' => 1,
                'id_latihan' => 5,
                'id_material' => 1,
                'claim' => 'Eating breakfast daily improves concentration and energy levels',
                'format_type' => Claims::FORMAT_NORMAL,
                'is_additional_question' => 0,
                'is_correct' => 0,
                'feedback' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
