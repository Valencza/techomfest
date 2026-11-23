<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJenisTestPesertaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('jenis_test_peserta', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_jenis_test');
            $table->unsignedBigInteger('id_ujian');
            $table->unsignedBigInteger('user_id');
            $table->timestamps();

            $table->foreign('id_jenis_test')->references('id')->on('jenis_test')->onDelete('cascade');
            $table->foreign('id_ujian')->references('id')->on('ujian')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->unique(['id_jenis_test', 'id_ujian', 'user_id'], 'unique_jenis_test_peserta');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_test_peserta');
    }
}
