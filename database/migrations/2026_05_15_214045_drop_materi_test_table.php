<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class DropMateriTestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Disable foreign key checks sementara
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Schema::dropIfExists('materi_test');

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    public function down()
    {
        // Recreate materi_test dulu, baru tambah foreign key lagi
        Schema::create('materi_test', function (Blueprint $table) {
            $table->id();
            // ... kolom-kolom aslinya
            $table->timestamps();
        });

        Schema::table('soal_test', function (Blueprint $table) {
            $table->foreign('id_materi_test')->references('id')->on('materi_test');
        });
    }
}
