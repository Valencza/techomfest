<?php

namespace Database\Seeders;

use App\Models\Title;
use DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class TitleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Schema::disableForeignKeyConstraints();

        DB::table('titles')->truncate();

        $titles = [
            ['title_name' => 'Beginner'],
            ['title_name' => 'Medium'],
            ['title_name' => 'Intermediate'],
            ['title_name' => 'Expert'],
        ];

        foreach ($titles as $title) {
            Title::create([
                'title_name' => $title['title_name'],
            ]);
        }

        Schema::enableForeignKeyConstraints();
    }
}
