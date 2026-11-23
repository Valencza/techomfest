<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdJenisTestToSoalTestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('soal_test', function (Blueprint $table) {
            $table->unsignedBigInteger('id_jenis_test')->nullable()->after('id');
 
            $table->foreign('id_jenis_test')
                  ->references('id')
                  ->on('jenis_test')
                  ->onDelete('cascade');
        });
    }
 
    public function down()
    {
        Schema::table('soal_test', function (Blueprint $table) {
            $table->dropForeign(['id_jenis_test']);
            $table->dropColumn('id_jenis_test');
        });
    }
}
