<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpsiJawabanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('opsi_jawaban', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_soal');
            $table->string('teks_opsi');
            $table->boolean('is_correct')->default(false);
            $table->timestamps();
 
            $table->foreign('id_soal')->references('id')->on('soal_test')->onDelete('cascade');
        });
    }
 
    public function down()
    {
        Schema::dropIfExists('opsi_jawaban');
    }
}
