<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SoalOpsiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('soal_opsi')->insert([
            [
                'id' => 1,
                'soal_id' => 1,
                'ground' => 'The lion immediately ate the rabbit',
                'warrant' => 'The lion paying attention to the deer.',
                'notifikasi_ground' => 'the lion actually let the rabbit go to chase the deer.',
                'notifikasi_warrant' => 'lions prefer to chase smaller animals',
                'file_media' => null,
                'file_media_type' => null,
                'is_kunci' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => null,
            ],
            [
                'id' => 2,
                'soal_id' => 1,
                'ground' => 'The lion became greedy',
                'warrant' => 'The lion decided to chase the deer instead of eating the rabbit.',
                'notifikasi_ground' => 'TRUE',
                'notifikasi_warrant' => 'TRUE',
                'file_media' => null,
                'file_media_type' => null,
                'is_kunci' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => null,
            ],
            [
                'id' => 3,
                'soal_id' => 1,
                'ground' => 'managed to catch the deer',
                'warrant' => 'The lion eat it.',
                'notifikasi_ground' => 'the deer managed to escape into the forest',
                'notifikasi_warrant' => 'the lion was unable to catch it.',
                'file_media' => null,
                'file_media_type' => null,
                'is_kunci' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => null,
            ]
        ]);
    }
}
