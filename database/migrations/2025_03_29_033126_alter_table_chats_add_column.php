<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableChatsAddColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('chats', function (Blueprint $table) {
            $table->bigInteger('id_lesson')->nullable()->after('id');
            $table->bigInteger('id_material')->nullable()->after('id_lesson');
            $table->bigInteger('id_latihan')->nullable()->after('id_material');
            $table->bigInteger('id_ujian')->nullable()->after('id_latihan');
            $table->bigInteger('id_ujian_peserta')->nullable()->after('id_ujian');
            $table->float('time_duration')->nullable()->after('id_ujian_peserta');
            $table->integer('session')->nullable()->after('time_duration');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('chats', function (Blueprint $table) {
            $table->dropColumn('id_lesson');
            $table->dropColumn('id_material');
            $table->dropColumn('id_latihan');
            $table->dropColumn('id_ujian');
        });
    }
}
