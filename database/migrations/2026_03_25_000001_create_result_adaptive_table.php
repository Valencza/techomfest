<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultAdaptiveTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('result_adaptive', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_ujian_peserta');
            $table->unsignedBigInteger('ujian_user_id');
            $table->unsignedBigInteger('id_material');
            $table->integer('session')->default(0);
            $table->tinyInteger('nilai')->default(0);
            $table->timestamps();

            $table->index(['id_ujian_peserta', 'session'], 'idx_result_adaptive_peserta_session');
            $table->index(['ujian_user_id', 'session'], 'idx_result_adaptive_user_session');
            $table->unique(
                ['id_ujian_peserta', 'ujian_user_id', 'id_material', 'session'],
                'uniq_result_adaptive_per_material_session'
            );
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('result_adaptive');
    }
}
