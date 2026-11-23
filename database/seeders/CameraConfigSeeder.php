<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CameraConfig;

class CameraConfigSeeder extends Seeder
{
    public function run(): void
    {
        /*$defaults = [
            ['type_latihan' => 0],
            ['type_latihan' => 1],
            ['type_latihan' => 2],
            ['type_latihan' => 4],
        ];

        foreach ($defaults as $item) {
            CameraConfig::firstOrCreate(
                ['type_latihan' => $item['type_latihan']],
                [
                    'interval_ms'        => 1000,
                    'score_threshold'    => 0.50,
                    'min_confidence'     => 0,
                    'save_interval_ms'   => 1000,
                    'save_on_change_only' => true,
                    'max_retry'          => 3,
                ]
            );
        }*/
        CameraConfig::firstOrCreate(
            ['id' => 1],
            [
                'interval_ms'         => 1000,
                'score_threshold'     => 0.50,
                'min_confidence'      => 0,
                'save_interval_ms'    => 1000,
                'save_on_change_only' => true,
                'save_expression_image' => false,
                'max_retry'           => 3,
            ]
        );
    }
}
