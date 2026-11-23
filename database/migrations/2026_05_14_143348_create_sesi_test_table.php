<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSesiTestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sesi_test', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_jenis_test');
            $table->unsignedBigInteger('id_materi_test');
            $table->timestamp('waktu_mulai')->nullable();
            $table->timestamp('waktu_selesai')->nullable();
            $table->unsignedInteger('total_nilai')->default(0);
            // Status: ongoing, submitted, timeout
            $table->enum('status', ['ongoing', 'submitted', 'timeout'])->default('ongoing');
            $table->timestamps();
 
            $table->foreign('id_user')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('id_jenis_test')->references('id')->on('jenis_test')->onDelete('cascade');
            $table->foreign('id_materi_test')->references('id')->on('materi_test')->onDelete('cascade');
 
            // Satu peserta hanya bisa mengerjakan satu materi di satu jenis test sekali
            $table->unique(['id_user', 'id_jenis_test', 'id_materi_test']);
        });
    }
 
    public function down()
    {
        Schema::dropIfExists('sesi_test');
    }
}
