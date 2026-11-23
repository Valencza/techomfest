<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ReplaceIdMaterialWithIdUjianOnSesiTest extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('sesi_test', function (Blueprint $table) {
            // 1. Drop semua FK dulu — MySQL tidak bisa drop unique key
            //    selama ada FK yang bergantung pada index tersebut
            $table->dropForeign('sesi_test_id_user_foreign');
            $table->dropForeign('sesi_test_id_jenis_test_foreign');
            $table->dropForeign('sesi_test_id_material_foreign');
 
            // 2. Sekarang baru bisa drop unique key composite
            $table->dropUnique('sesi_test_id_user_id_jenis_test_id_materi_test_unique');
        });
 
        Schema::table('sesi_test', function (Blueprint $table) {
            // 3. Rename kolom
            $table->renameColumn('id_material', 'id_ujian');
        });
 
        Schema::table('sesi_test', function (Blueprint $table) {
            // 4. Buat ulang semua FK
            $table->foreign('id_user')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
 
            $table->foreign('id_jenis_test')
                  ->references('id')
                  ->on('jenis_test')
                  ->onDelete('cascade');
 
            $table->foreign('id_ujian')
                  ->references('id')
                  ->on('ujian')
                  ->onDelete('cascade');
 
            // 5. Buat ulang unique key composite dengan nama baru
            $table->unique(
                ['id_user', 'id_jenis_test', 'id_ujian'],
                'sesi_test_id_user_id_jenis_test_id_ujian_unique'
            );
        });
    }
 
    public function down(): void
    {
        Schema::table('sesi_test', function (Blueprint $table) {
            // Drop semua FK dulu sebelum drop unique key
            $table->dropForeign(['id_user']);
            $table->dropForeign(['id_jenis_test']);
            $table->dropForeign(['id_ujian']);
            $table->dropUnique('sesi_test_id_user_id_jenis_test_id_ujian_unique');
        });
 
        Schema::table('sesi_test', function (Blueprint $table) {
            $table->renameColumn('id_ujian', 'id_material');
        });
 
        Schema::table('sesi_test', function (Blueprint $table) {
            $table->foreign('id_user')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
 
            $table->foreign('id_jenis_test')
                  ->references('id')
                  ->on('jenis_test')
                  ->onDelete('cascade');
 
            $table->foreign('id_material')
                  ->references('id')
                  ->on('materials')
                  ->onDelete('cascade');
 
            $table->unique(
                ['id_user', 'id_jenis_test', 'id_material'],
                'sesi_test_id_user_id_jenis_test_id_materi_test_unique'
            );
        });
    }
}
