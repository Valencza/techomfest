<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ReplaceIdUjianWithIdMaterial extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        // ----------------------------------------------------------------
        // 1. pretest — rename ujian_id → id_material, ganti FK ke materials
        // ----------------------------------------------------------------
        Schema::table('pretest', function (Blueprint $table) {
            $table->dropForeign('pretest_ujian_id_foreign');
        });

        Schema::table('pretest', function (Blueprint $table) {
            $table->renameColumn('ujian_id', 'id_material');
        });

        DB::statement('
            UPDATE pretest
            SET id_material = NULL
            WHERE id_material IS NOT NULL
              AND id_material NOT IN (SELECT id FROM materials)
        ');

        Schema::table('pretest', function (Blueprint $table) {
            $table->foreign('id_material')
                ->references('id')
                ->on('materials')
                ->onDelete('SET NULL');
        });

        // ----------------------------------------------------------------
        // 2. posttest — rename ujian_id → id_material, ganti FK ke materials
        // ----------------------------------------------------------------
        Schema::table('posttest', function (Blueprint $table) {
            $table->dropForeign('posttest_ujian_id_foreign');
        });

        Schema::table('posttest', function (Blueprint $table) {
            $table->renameColumn('ujian_id', 'id_material');
        });

        DB::statement('
            UPDATE posttest
            SET id_material = NULL
            WHERE id_material IS NOT NULL
              AND id_material NOT IN (SELECT id FROM materials)
        ');

        Schema::table('posttest', function (Blueprint $table) {
            $table->foreign('id_material')
                ->references('id')
                ->on('materials')
                ->onDelete('SET NULL');
        });

        // ----------------------------------------------------------------
        // 3. jenis_test_peserta — rename id_ujian → id_material, ganti FK
        // ----------------------------------------------------------------
        Schema::table('jenis_test_peserta', function (Blueprint $table) {
            $table->dropForeign('jenis_test_peserta_id_ujian_foreign');
        });

        Schema::table('jenis_test_peserta', function (Blueprint $table) {
            $table->renameColumn('id_ujian', 'id_material');
        });

        Schema::table('jenis_test_peserta', function (Blueprint $table) {
            $table->unsignedBigInteger('id_material')->nullable()->change();
        });

        DB::statement('
            UPDATE jenis_test_peserta
            SET id_material = NULL
            WHERE id_material IS NOT NULL
              AND id_material NOT IN (SELECT id FROM materials)
        ');

        Schema::table('jenis_test_peserta', function (Blueprint $table) {
            $table->foreign('id_material')
                ->references('id')
                ->on('materials')
                ->onDelete('CASCADE');
        });

        // ----------------------------------------------------------------
        // 4. sesi_test — rename id_ujian → id_material, ganti FK
        // ----------------------------------------------------------------
        Schema::table('sesi_test', function (Blueprint $table) {
            $table->dropForeign('sesi_test_id_ujian_foreign');
        });

        Schema::table('sesi_test', function (Blueprint $table) {
            $table->renameColumn('id_ujian', 'id_material');
        });

        Schema::table('sesi_test', function (Blueprint $table) {
            $table->unsignedBigInteger('id_material')->nullable()->change();
        });

        DB::statement('
            UPDATE sesi_test
            SET id_material = NULL
            WHERE id_material IS NOT NULL
              AND id_material NOT IN (SELECT id FROM materials)
        ');

        Schema::table('sesi_test', function (Blueprint $table) {
            $table->foreign('id_material')
                ->references('id')
                ->on('materials')
                ->onDelete('CASCADE');
        });

        // ----------------------------------------------------------------
        // 5. soal_test — rename id_ujian → id_material, ganti FK
        // ----------------------------------------------------------------
        Schema::table('soal_test', function (Blueprint $table) {
            $table->dropForeign('soal_test_id_ujian_foreign');
        });

        Schema::table('soal_test', function (Blueprint $table) {
            $table->renameColumn('id_ujian', 'id_material');
        });

        Schema::table('soal_test', function (Blueprint $table) {
            $table->unsignedBigInteger('id_material')->nullable()->change();
        });

        DB::statement('
            UPDATE soal_test
            SET id_material = NULL
            WHERE id_material IS NOT NULL
              AND id_material NOT IN (SELECT id FROM materials)
        ');

        Schema::table('soal_test', function (Blueprint $table) {
            $table->foreign('id_material')
                ->references('id')
                ->on('materials')
                ->onDelete('CASCADE');
        });
    }

    public function down(): void
    {
        // ----------------------------------------------------------------
        // 1. pretest — rollback
        // ----------------------------------------------------------------
        Schema::table('pretest', function (Blueprint $table) {
            $table->dropForeign(['id_material']);
            $table->renameColumn('id_material', 'ujian_id');
        });

        Schema::table('pretest', function (Blueprint $table) {
            $table->foreign('ujian_id')
                ->references('id')
                ->on('ujian')
                ->onDelete('SET NULL');
        });

        // ----------------------------------------------------------------
        // 2. posttest — rollback
        // ----------------------------------------------------------------
        Schema::table('posttest', function (Blueprint $table) {
            $table->dropForeign(['id_material']);
            $table->renameColumn('id_material', 'ujian_id');
        });

        Schema::table('posttest', function (Blueprint $table) {
            $table->foreign('ujian_id')
                ->references('id')
                ->on('ujian')
                ->onDelete('SET NULL');
        });

        // ----------------------------------------------------------------
        // 3. jenis_test_peserta — rollback
        // ----------------------------------------------------------------
        Schema::table('jenis_test_peserta', function (Blueprint $table) {
            $table->dropForeign(['id_material']);
            $table->renameColumn('id_material', 'id_ujian');
        });

        Schema::table('jenis_test_peserta', function (Blueprint $table) {
            $table->unsignedBigInteger('id_ujian')->nullable(false)->change();

            $table->foreign('id_ujian')
                ->references('id')
                ->on('ujian')
                ->onDelete('CASCADE');
        });

        // ----------------------------------------------------------------
        // 4. sesi_test — rollback
        // ----------------------------------------------------------------
        Schema::table('sesi_test', function (Blueprint $table) {
            $table->dropForeign(['id_material']);
            $table->renameColumn('id_material', 'id_ujian');
        });

        Schema::table('sesi_test', function (Blueprint $table) {
            $table->unsignedBigInteger('id_ujian')->nullable(false)->change();

            $table->foreign('id_ujian')
                ->references('id')
                ->on('ujian')
                ->onDelete('CASCADE');
        });

        // ----------------------------------------------------------------
        // 5. soal_test — rollback
        // ----------------------------------------------------------------
        Schema::table('soal_test', function (Blueprint $table) {
            $table->dropForeign(['id_material']);
            $table->renameColumn('id_material', 'id_ujian');
        });

        Schema::table('soal_test', function (Blueprint $table) {
            $table->unsignedBigInteger('id_ujian')->nullable(false)->change();

            $table->foreign('id_ujian')
                ->references('id')
                ->on('ujian')
                ->onDelete('CASCADE');
        });
    }
}
