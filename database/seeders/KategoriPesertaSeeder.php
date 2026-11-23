<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KategoriPesertaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Ideal
        DB::table('kategori_peserta')->insert([
            [
                'nama' => 'Ideal',
                'step' => 4,
                'waktu' => 58, // menyimpan waktu dalam detik
                'poin' => 8,
                'deleted_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // Normal
        DB::table('kategori_peserta')->insert([
            [
                'nama' => 'Normal',
                'step' => 5,
                'waktu' => 81, // waktu lebih dari 81 detik
                'poin' => 6,
                'deleted_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // Gaming
        DB::table('kategori_peserta')->insert([
            [
                'nama' => 'Gaming',
                'step' => 5,
                'waktu' => 80, // waktu kurang dari 80 detik
                'poin' => 4,
                'deleted_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // Struggling
        DB::table('kategori_peserta')->insert([
            [
                'nama' => 'Struggling',
                'step' => 4,
                'waktu' => 90, // waktu lebih dari 58 detik
                'poin' => 2,
                'deleted_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
