<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixSesiTestForeignKeyToMaterials extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sesi_test', function (Blueprint $table) {
            // Drop foreign key lama yang masih mereferensi materi_test
            $table->dropForeign('sesi_test_id_materi_test_foreign');
 
            // Buat foreign key baru ke tabel materials
            $table->foreign('id_material')
                  ->references('id')
                  ->on('materials')
                  ->onDelete('cascade');
        });
    }
 
    public function down()
    {
        Schema::table('sesi_test', function (Blueprint $table) {
            $table->dropForeign(['id_material']);
        });
    }
}
