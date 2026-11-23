<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ReplaceMateriTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. jenis_test_materi
        Schema::table('jenis_test_materi', function (Blueprint $table) {
            $table->renameColumn('id_materi_test', 'id_material');
        });
 
        // 2. soal_test
        Schema::table('soal_test', function (Blueprint $table) {
            $table->renameColumn('id_materi_test', 'id_material');
        });
 
        // 3. sesi_test
        Schema::table('sesi_test', function (Blueprint $table) {
            $table->renameColumn('id_materi_test', 'id_material');
        });
    }
 
    public function down()
    {
        Schema::table('jenis_test_materi', function (Blueprint $table) {
            $table->renameColumn('id_material', 'id_materi_test');
        });
 
        Schema::table('soal_test', function (Blueprint $table) {
            $table->renameColumn('id_material', 'id_materi_test');
        });
 
        Schema::table('sesi_test', function (Blueprint $table) {
            $table->renameColumn('id_material', 'id_materi_test');
        });
    }
}
