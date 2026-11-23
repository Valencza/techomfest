<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SoalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('soal')->insert([
            'soal' => 'What happens when a lion sees a deer',
            'file_media' => null,
            'file_media_type' => null,
            'id_soal_kunci_jawaban' => 2,
            'bobot' => 1,
            'mapel_id' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
