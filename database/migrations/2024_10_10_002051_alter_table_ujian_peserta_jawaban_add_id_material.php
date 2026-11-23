<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableUjianPesertaJawabanAddIdMaterial extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ujian_peserta_jawaban', function (Blueprint $table) {
            $table->bigInteger('id_material')->after('claims_id');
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
            $table->dropColumn('id_material');
        });
    }
}
