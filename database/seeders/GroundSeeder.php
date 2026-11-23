<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GroundSeeder extends Seeder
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
                'ground' => 'Books contain a wide variety of words and sentence structures',
                'is_correct' => 1,
                'feedback' => 'Correct! Books expose readers to diverse vocabulary and grammar.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 1,
                'id_material' => 1,
                'ground' => 'Books are available in libraries',
                'is_correct' => 0,
                'feedback' => 'This is irrelevant to vocabulary improvement.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 1,
                'id_material' => 1,
                'ground' => 'Reading is a popular hobby',
                'is_correct' => 0,
                'feedback' => 'Popularity does not explain the vocabulary benefit.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 1,
                'id_material' => 1,
                'ground' => 'Reading happens mostly at home',
                'is_correct' => 0,
                'feedback' => 'Location does not explain vocabulary improvement.',
            ],

            // Normal format: 2 options, 1 correct
            [
                'id_lesson' => 1,
                'id_latihan' => 2,
                'id_material' => 1,
                'ground' => 'Exercise strengthens the cardiovascular system',
                'is_correct' => 1,
                'feedback' => 'Correct! Regular exercise improves heart health and reduces disease risk.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 2,
                'id_material' => 1,
                'ground' => 'Exercise clothes are fashionable',
                'is_correct' => 0,
                'feedback' => 'Fashion is not related to health outcomes.',
            ],

            // Ideal format: 2 options, 1 correct
            [
                'id_lesson' => 1,
                'id_latihan' => 3,
                'id_material' => 1,
                'ground' => 'Learning multiple languages requires mental flexibility',
                'is_correct' => 1,
                'feedback' => 'Correct! Bilingualism enhances brain function and adaptability.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 3,
                'id_material' => 1,
                'ground' => 'Dictionaries come in different sizes',
                'is_correct' => 0,
                'feedback' => 'Dictionary size is irrelevant to cognitive skills.',
            ],

            // Default format: 3 options, 1 correct
            [
                'id_lesson' => 1,
                'id_latihan' => 4,
                'id_material' => 1,
                'ground' => 'Technology provides multimedia and interactive features',
                'is_correct' => 1,
                'feedback' => 'Correct! Interactive technology makes learning more engaging.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 4,
                'id_material' => 1,
                'ground' => 'Tablets are lightweight',
                'is_correct' => 0,
                'feedback' => 'Weight does not explain engagement.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 4,
                'id_material' => 1,
                'ground' => 'Schools have Wi-Fi',
                'is_correct' => 0,
                'feedback' => 'Wi-Fi availability does not explain educational engagement.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 4,
                'id_material' => 1,
                'ground' => 'Students use laptops in class',
                'is_correct' => 0,
                'feedback' => 'Device usage alone does not explain interactivity.',
            ],

            // Normal format: 2 options, 1 correct
            [
                'id_lesson' => 1,
                'id_latihan' => 5,
                'id_material' => 1,
                'ground' => 'Breakfast provides essential nutrients and glucose for brain function',
                'is_correct' => 1,
                'feedback' => 'Correct! Breakfast fuels the brain for better focus and performance.',
            ],
            [
                'id_lesson' => 1,
                'id_latihan' => 5,
                'id_material' => 1,
                'ground' => 'Breakfast menus vary by culture',
                'is_correct' => 0,
                'feedback' => 'Cultural variety does not explain cognitive benefits.',
            ],
        ];

        DB::table('grounds')->insert(array_map(function ($row) use ($now) {
            return $row + [
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }, $rows));
    }
}
