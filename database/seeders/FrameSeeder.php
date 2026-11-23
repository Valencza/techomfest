<?php

namespace Database\Seeders;

use App\Models\Frame;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FrameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('frames')->delete();

        $frames = [
            ['frame_picture' => 'frames/frame-1.png', 'require_star' => 1],
            ['frame_picture' => 'frames/frame-2.png', 'require_star' => 2],
            ['frame_picture' => 'frames/frame-3.png', 'require_star' => 3],
            ['frame_picture' => 'frames/frame-4.png', 'require_star' => 4],
            ['frame_picture' => 'frames/frame-5.png', 'require_star' => 5],
            ['frame_picture' => 'frames/frame-6.png', 'require_star' => 7],
            ['frame_picture' => 'frames/frame-7.png', 'require_star' => 7],
        ];

        foreach ($frames as $frame) {
            Frame::create([
                'frame_picture' => $frame['frame_picture'],
                'require_star' => $frame['require_star'],
            ]);
        }
    }
}
