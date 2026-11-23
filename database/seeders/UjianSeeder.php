<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UjianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('ujian')->insert([
            'nama_ujian' => 'Group Eksperimen Viat Map',
            'status' => 1,
            'waktu' => 10,
            'type_latihan' => 0,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
        DB::table('ujian')->insert([
            'nama_ujian' => 'Group Eksperimen Scratch Viat Map V1',
            'status' => 1,
            'waktu' => 10,
            'type_latihan' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
        DB::table('ujian')->insert([
            'nama_ujian' => 'Group Eksperimen Scratch Viat Map V2',
            'status' => 1,
            'waktu' => 10,
            'type_latihan' => 2,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
