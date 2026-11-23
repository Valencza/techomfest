<?php

namespace Database\Seeders;

use App\Models\Level;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use DB;

class LevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Schema::disableForeignKeyConstraints();

        DB::table('levels')->truncate();

        $levels = [
            ['title_id' => 1,'level_name' => 'Level 0', 'require_xp' => 50],
            ['title_id' => 2,'level_name' => 'Level 1', 'require_xp' => 100],
            ['title_id' => 3,'level_name' => 'Level 2', 'require_xp' => 150],
            ['title_id' => 4,'level_name' => 'Level 3', 'require_xp' => 200],
        ];

        foreach ($levels as $level) {
            Level::create($level);
        }

        Schema::enableForeignKeyConstraints();
    }
}
