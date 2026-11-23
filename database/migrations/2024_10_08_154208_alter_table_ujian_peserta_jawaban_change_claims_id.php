<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableUjianPesertaJawabanChangeClaimsId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ujian_peserta_jawaban', function (Blueprint $table) {
            $table->integer('claims_id')->after('ujian_user_id');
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
            if (Schema::hasColumn('ujian_peserta_jawaban', 'claims_id')) {
                $table->dropColumn('claims_id');
            }
        });
    }
}
