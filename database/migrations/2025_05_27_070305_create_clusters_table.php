<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClustersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clusters', function (Blueprint $table) {
            $table->id()->unique();

            $table->unsignedBigInteger('user_id');
            $table->string('nama');
            $table->string('email');
            $table->string('kelas');
            $table->unsignedBigInteger('ujian_id');
            $table->string('nama_ujian');
            $table->string('session')->nullable();

            $table->integer('totalStep');
            $table->integer('waktu');
            $table->float('Confident_Score');
            $table->float('conf_score')->nullable();
            $table->float('und_score')->nullable();

            $table->integer('war_true_correct');
            $table->integer('war_true_incorrect');
            $table->integer('war_false_correct');
            $table->integer('war_false_incorrect');

            $table->integer('gnd_true_correct');
            $table->integer('gnd_true_incorrect');
            $table->integer('gnd_false_correct');
            $table->integer('gnd_false_incorrect');

            $table->string('warrantFirst')->nullable();
            $table->string('groundFirst')->nullable();
            $table->string('cluster_label')->nullable();

            $table->date('tanggal');

            $table->timestamps();

            // Foreign Key
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('clusters');
    }
}
