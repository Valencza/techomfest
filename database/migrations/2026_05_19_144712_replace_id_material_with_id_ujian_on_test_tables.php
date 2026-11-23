<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ReplaceIdMaterialWithIdUjianOnTestTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        // ── 1. jenis_test_materi ─────────────────────────────────────────────
        Schema::table('jenis_test_materi', function (Blueprint $table) {
            // Drop both foreign keys first because MySQL keeps an implicit index
            // for each FK. That index must be removed only after the FK is gone.
            $table->dropForeign('jenis_test_materi_id_jenis_test_foreign');
            $table->dropForeign('jenis_test_materi_id_materi_test_foreign');

            // Sekarang baru bisa drop unique key
            $table->dropUnique('jenis_test_materi_id_jenis_test_id_materi_test_unique');
        });

        Schema::table('jenis_test_materi', function (Blueprint $table) {
            $table->renameColumn('id_material', 'id_ujian');
        });

        Schema::table('jenis_test_materi', function (Blueprint $table) {
            // Buat ulang FK id_jenis_test
            $table->foreign('id_jenis_test')
                ->references('id')
                ->on('jenis_test')
                ->onDelete('cascade');

            // Buat FK baru ke ujian
            $table->foreign('id_ujian')
                ->references('id')
                ->on('ujian')
                ->onDelete('cascade');

            // Buat ulang unique key dengan kolom baru
            $table->unique(
                ['id_jenis_test', 'id_ujian'],
                'jenis_test_materi_id_jenis_test_id_ujian_unique'
            );
        });

        // ── 2. soal_test ─────────────────────────────────────────────────────
        Schema::table('soal_test', function (Blueprint $table) {
            // Drop the FK first; MySQL will not let us remove the backing index
            // while the constraint still exists.
            $table->dropForeign('soal_test_id_materi_test_foreign');
        });

        Schema::table('soal_test', function (Blueprint $table) {
            $table->renameColumn('id_material', 'id_ujian');
        });

        Schema::table('soal_test', function (Blueprint $table) {
            // Buat FK baru ke ujian
            $table->foreign('id_ujian')
                ->references('id')
                ->on('ujian')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        // ── Rollback soal_test ───────────────────────────────────────────────
        Schema::table('soal_test', function (Blueprint $table) {
            $table->dropForeign(['id_ujian']);
        });

        Schema::table('soal_test', function (Blueprint $table) {
            $table->renameColumn('id_ujian', 'id_material');
        });

        Schema::table('soal_test', function (Blueprint $table) {
            $table->foreign('id_material')
                ->references('id')
                ->on('materi_test')
                ->onDelete('cascade');
        });

        // ── Rollback jenis_test_materi ───────────────────────────────────────
        Schema::table('jenis_test_materi', function (Blueprint $table) {
            $table->dropForeign(['id_ujian']);
            $table->dropForeign(['id_jenis_test']);
            $table->dropUnique('jenis_test_materi_id_jenis_test_id_ujian_unique');
        });

        Schema::table('jenis_test_materi', function (Blueprint $table) {
            $table->renameColumn('id_ujian', 'id_material');
        });

        Schema::table('jenis_test_materi', function (Blueprint $table) {
            $table->foreign('id_material')
                ->references('id')
                ->on('materi_test')
                ->onDelete('cascade');

            $table->foreign('id_jenis_test')
                ->references('id')
                ->on('jenis_test')
                ->onDelete('cascade');

            $table->unique(
                ['id_jenis_test', 'id_material'],
                'jenis_test_materi_id_jenis_test_id_materi_test_unique'
            );
        });
    }
}
