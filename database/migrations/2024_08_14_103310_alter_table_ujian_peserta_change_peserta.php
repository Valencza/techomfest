<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableUjianPesertaChangePeserta extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ujian_peserta', function (Blueprint $table) {            
            $table->dropForeign(['peserta_id']);
            $table->dropIndex(['peserta_id']);
            $table->dropColumn('peserta_id');
            $table->unsignedBigInteger('user_id')->after('ujian_id')->nullable(false);
            
            $table->index(['user_id']);
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onUpdate('restrict')
                ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ujian_peserta', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropIndex(['user_id']);
            
            $table->dropColumn('user_id');
            $table->unsignedBigInteger('peserta_id')->after('ujian_id');

            $table->index(['peserta_id']);
            $table->foreign('peserta_id')
                ->references('id')
                ->on('peserta')
                ->onUpdate('restrict')
                ->onDelete('restrict');
        });
    }
}