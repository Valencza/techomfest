<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSoalTestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('soal_test', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_materi_test');
            $table->text('pertanyaan');
            $table->unsignedInteger('urutan'); // 1 - 15
            $table->unsignedInteger('bobot');  // 1 (soal 1-10) atau 2 (soal 11-15)
            $table->timestamps();
 
            $table->foreign('id_materi_test')->references('id')->on('materi_test')->onDelete('cascade');
        });
    }
 
    public function down()
    {
        Schema::dropIfExists('soal_test');
    }
}
