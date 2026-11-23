<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableUjianSoalChangeClaims extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ujian_soal', function (Blueprint $table) {
            // Hapus foreign key constraint pada soal_id
            $table->dropForeign(['soal_id']);
            // Hapus kolom soal_id setelah foreign key dihapus
            $table->dropColumn('soal_id');

            // Tambahkan kolom claims_id dan foreign key-nya
            $table->unsignedBigInteger('claims_id')->after('ujian_id');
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
        Schema::table('ujian_soal', function (Blueprint $table) {
            // Hapus foreign key pada claims_id
            $table->dropForeign(['claims_id']);
            // Hapus kolom claims_id
            $table->dropColumn('claims_id');

            // Kembalikan kolom soal_id dan tambahkan foreign key-nya
            $table->unsignedBigInteger('soal_id')->after('ujian_id');
            $table->foreign('soal_id')->references('id')->on('soal')->onDelete('cascade');
        });
    }
}