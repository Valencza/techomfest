<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableUjianPesertaJawabanChangeUserId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ujian_peserta_jawaban', function (Blueprint $table) {
            $table->dropForeign(['ujian_peserta_id']);
            $table->dropForeign(['soal_id']);
            
            $table->dropColumn(['ujian_peserta_id', 'soal_id', 'id_soal_opsi_kunci_jawaban']);
            
            $table->unsignedBigInteger('ujian_user_id')->after('id');
            $table->unsignedBigInteger('claims_id')->after('ujian_user_id');
            
            $table->foreign('ujian_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('claims_id')->references('id')->on('claims')->onDelete('cascade');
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
            $table->dropForeign(['ujian_user_id']);
            $table->dropForeign(['claims_id']);
            
            $table->dropColumn(['ujian_user_id', 'claims_id']);
            
            $table->unsignedBigInteger('ujian_peserta_id')->after('id');
            $table->unsignedBigInteger('soal_id')->after('ujian_peserta_id');
            $table->unsignedBigInteger('id_soal_opsi_kunci_jawaban')->after('soal_id');

            $table->foreign('ujian_peserta_id')->references('id')->on('ujian_peserta')->onDelete('cascade');
            $table->foreign('soal_id')->references('id')->on('soal')->onDelete('cascade');
        });
    }
}