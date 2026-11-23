<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WarrantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now();

        $rows = [
            // Default format: 3 options, 1 correct
            [
                'id_lesson' => 1,
                'id_latihan' => 1,
                'id_material' => 1,
                'warrant' => 'Exposure to diverse vocabulary improves language proficiency',
                'is_correct' => 1,
                'feedback' => 'Correct! This connects vocabulary exposure to better exam performance.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 1,
                'id_material' => 1,
                'warrant' => 'Libraries should be open longer hours',
                'is_correct' => 0,
                'feedback' => 'This does not connect reading to language skills.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 1,
                'id_material' => 1,
                'warrant' => 'Popular hobbies are educational',
                'is_correct' => 0,
                'feedback' => 'This is too general and does not explain the specific benefit.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 1,
                'id_material' => 1,
                'warrant' => 'Reading alone always guarantees high exam scores',
                'is_correct' => 0,
                'feedback' => 'This is an overstatement and not a sound warrant.',
            ],

            // Normal format: 2 options, 1 correct
            [
                'id_lesson' => 1,
                'id_latihan' => 2,
                'id_material' => 1,
                'warrant' => 'A strong cardiovascular system prevents chronic diseases',
                'is_correct' => 1,
                'feedback' => 'Correct! This links exercise to disease prevention.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 2,
                'id_material' => 1,
                'warrant' => 'Cheaper memberships encourage more people to join gyms',
                'is_correct' => 0,
                'feedback' => 'This does not explain the health benefits.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 2,
                'id_material' => 1,
                'warrant' => 'Exercise is popular among students',
                'is_correct' => 0,
                'feedback' => 'Popularity does not explain disease prevention.',
            ],

            // Ideal format: 2 options, 1 correct
            [
                'id_lesson' => 1,
                'id_latihan' => 3,
                'id_material' => 1,
                'warrant' => 'Mental flexibility enhances problem-solving abilities',
                'is_correct' => 1,
                'feedback' => 'Correct! This connects language learning to cognitive improvement.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 3,
                'id_material' => 1,
                'warrant' => 'Dictionaries come in different sizes',
                'is_correct' => 0,
                'feedback' => 'Dictionary size is irrelevant to cognitive skills.',
            ],

            // Default format: 3 options, 1 correct
            [
                'id_lesson' => 1,
                'id_latihan' => 4,
                'id_material' => 1,
                'warrant' => 'Multimedia and interactive features increase student engagement',
                'is_correct' => 1,
                'feedback' => 'Correct! This explains why technology improves learning.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 4,
                'id_material' => 1,
                'warrant' => 'Lightweight devices are easier to carry',
                'is_correct' => 0,
                'feedback' => 'Portability does not explain engagement.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 4,
                'id_material' => 1,
                'warrant' => 'Wi-Fi access enables internet browsing',
                'is_correct' => 0,
                'feedback' => 'Internet access alone does not explain engagement.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 4,
                'id_material' => 1,
                'warrant' => 'Digital platforms can give instant feedback',
                'is_correct' => 0,
                'feedback' => 'Instant feedback is relevant, but this option is still not the best warrant.',
            ],

            // Normal format: 2 options, 1 correct
            [
                'id_lesson' => 1,
                'id_latihan' => 5,
                'id_material' => 1,
                'warrant' => 'Proper brain nutrition improves concentration and academic performance',
                'is_correct' => 1,
                'feedback' => 'Correct! This links breakfast to better school performance.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 5,
                'id_material' => 1,
                'warrant' => 'Cultural variety makes meals more interesting',
                'is_correct' => 0,
                'feedback' => 'Interest does not explain academic benefits.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 5,
                'id_material' => 1,
                'warrant' => 'Breakfast is served in the morning',
                'is_correct' => 0,
                'feedback' => 'Timing alone does not explain concentration benefits.',
            ],
        ];

        DB::table('warrants')->insert(array_map(function ($row) use ($now) {
            return $row + [
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }, $rows));
    }
}
