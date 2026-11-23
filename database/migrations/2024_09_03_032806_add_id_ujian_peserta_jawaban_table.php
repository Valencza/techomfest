<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdUjianPesertaJawabanTable extends Migration
{
    /**
     * Jalankan migrasi untuk menambahkan kolom.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ujian_peserta_jawaban', function (Blueprint $table) {
            $table->bigInteger('id_ujian_peserta')
                  ->nullable(false) 
                  ->after('id');   
        });
    }

    /**
     * Membalikkan migrasi dengan menghapus kolom.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ujian_peserta_jawaban', function (Blueprint $table) {
            $table->dropColumn('id_ujian_peserta');
        });
    }
}

