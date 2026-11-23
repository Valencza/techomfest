<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UjianArgumentasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create ujian
        $ujianId = DB::table('ujian')->insertGetId([
            'nama_ujian' => 'Ujian Argumentasi - Material Dasar',
            'status' => 1,
            'adaptive_learning' => 1,
            'waktu' => 30, // 30 menit
            'type_latihan' => 0,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Link ujian dengan material 1 (yang berisi 5 latihan)
        DB::table('ujian_soal')->insert([
            'ujian_id' => $ujianId,
            'id_material' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Get user_id murid1 and murid2 from users table
        $muridIds = DB::table('users')
            ->whereIn('email', ['murid1@gmail.com', 'murid2@gmail.com', 'murid3@gmail.com'])
            ->pluck('id');

        // Assign ujian to both murid (user_id)
        foreach ($muridIds as $muridId) {
            DB::table('ujian_peserta')->insert([
                'ujian_id' => $ujianId,
                'user_id' => $muridId,
                'type_ujian' => 'viat_map',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
