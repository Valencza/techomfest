<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSessionToUjianPesertaJawaban extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ujian_peserta_jawaban', function (Blueprint $table) {
            $table->integer('session')->default(1)->after('id_soal_opsi_jawaban');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ujian_peserta_jawaban', function (Blueprint $table) {
            $table->dropColumn('session');
        });
    }
}
