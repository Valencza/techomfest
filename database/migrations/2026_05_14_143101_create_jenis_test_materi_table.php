<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJenisTestMateriTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jenis_test_materi', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_jenis_test');
            $table->unsignedBigInteger('id_materi_test');
            $table->unsignedInteger('durasi_menit')->default(7);
 
            $table->foreign('id_jenis_test')->references('id')->on('jenis_test')->onDelete('cascade');
            $table->foreign('id_materi_test')->references('id')->on('materi_test')->onDelete('cascade');
 
            // Mencegah duplikasi kombinasi jenis + materi
            $table->unique(['id_jenis_test', 'id_materi_test']);
        });
    }
 
    public function down()
    {
        Schema::dropIfExists('jenis_test_materi');
    }
}
