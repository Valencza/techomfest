<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            TitleSeeder::class,
            LevelSeeder::class,
            BadgeSeeder::class,
            AvatarSeeder::class,
                // MissionSeeder::class,
            UserSeeder::class,
            LessonSeeder::class,
            MaterialSeeder::class,
            ClaimsSeeder::class,
            BacaanSeeder::class,
            SoalArgumentasiSeeder::class,
            GroundSeeder::class,
            WarrantSeeder::class,
            UjianArgumentasiSeeder::class,
            UjianSeeder::class,
            KategoriPesertaSeeder::class,

            FrameSeeder::class,
            // TaskSeeder::class,
        ]);
    }
}
