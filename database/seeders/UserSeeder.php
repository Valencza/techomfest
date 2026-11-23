<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            'nama' => 'admin',
            'email' => 'admin@gmail.com',
            'nomor_induk' => 123,
            'password' => Hash::make('admin1'),
            'level' => 1, // Level 1 untuk admin
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('users')->insert([
            'nama' => 'admin',
            'email' => 'superadmin@gmail.com',
            'nomor_induk' => 111,
            'password' => Hash::make('superadmin'),
            'level' => 1, // Level 1 untuk superadmin
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('users')->insert([
            'nama' => 'asesor',
            'email' => 'asesor@gmail.com',
            'nomor_induk' => 121,
            'password' => Hash::make('asesor'),
            'level' => 2, // Level 2 untuk asesor
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        $pesertaId = DB::table('users')->insertGetId([
            'nama' => 'murid1',
            'email' => 'murid1@gmail.com',
            'nomor_induk' => 1941720112,
            'password' => Hash::make('murid1'),
            'level' => 3, // Level 3 untuk peserta
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('profiles')->insert([
            'user_id' => $pesertaId,
            'level_id' => 1,
            'avatar_id'=> 1,
        ]);

        $pesertaId2 = DB::table('users')->insertGetId([
            'nama' => 'murid2',
            'email' => 'murid2@gmail.com',
            'nomor_induk' => 1941720113,
            'password' => Hash::make('murid2'),
            'level' => 3, // Level 3 untuk peserta
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('profiles')->insert([
            'user_id' => $pesertaId2,
            'level_id' => 1,
            'avatar_id'=> 1,
        ]);

        $pesertaId3 = DB::table('users')->insertGetId([
            'nama' => 'murid3',
            'email' => 'murid3@gmail.com',
            'nomor_induk' => 1941720114,
            'password' => Hash::make('murid3'),
            'level' => 3, // Level 3 untuk peserta
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('profiles')->insert([
            'user_id' => $pesertaId3,
            'level_id' => 1,
            'avatar_id'=> 1,
        ]);
    }
}
