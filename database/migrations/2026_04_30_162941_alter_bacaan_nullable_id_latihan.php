<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AlterBacaanNullableIdLatihan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('ALTER TABLE bacaan MODIFY id_latihan INT NULL');
    }

    public function down()
    {
        DB::statement('ALTER TABLE bacaan MODIFY id_latihan INT NOT NULL');
    }
}
