<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJawabanPesertaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jawaban_peserta', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_sesi');
            $table->unsignedBigInteger('id_soal');
            $table->unsignedBigInteger('id_opsi_dipilih')->nullable(); // NULL jika tidak sempat dijawab
            $table->unsignedInteger('nilai_didapat')->nullable();       // NULL jika tidak sempat dijawab
            $table->timestamps();
 
            $table->foreign('id_sesi')->references('id')->on('sesi_test')->onDelete('cascade');
            $table->foreign('id_soal')->references('id')->on('soal_test')->onDelete('cascade');
            $table->foreign('id_opsi_dipilih')->references('id')->on('opsi_jawaban')->onDelete('set null');
 
            // Satu soal hanya muncul sekali per sesi
            $table->unique(['id_sesi', 'id_soal']);
        });
    }
 
    public function down()
    {
        Schema::dropIfExists('jawaban_peserta');
    }
}
