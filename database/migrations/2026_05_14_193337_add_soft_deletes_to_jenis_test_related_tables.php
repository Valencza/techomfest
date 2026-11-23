<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSoftDeletesToJenisTestRelatedTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        // 1. jenis_test_materi
        if (Schema::hasTable('jenis_test_materi') && !Schema::hasColumn('jenis_test_materi', 'deleted_at')) {
            Schema::table('jenis_test_materi', function (Blueprint $table) {
                $table->softDeletes()->after('durasi_menit');
            });
        }
 
        // 2. sesi_test
        if (Schema::hasTable('sesi_test') && !Schema::hasColumn('sesi_test', 'deleted_at')) {
            Schema::table('sesi_test', function (Blueprint $table) {
                $table->softDeletes()->after('updated_at');
            });
        }
 
        // 3. jawaban_peserta
        if (Schema::hasTable('jawaban_peserta') && !Schema::hasColumn('jawaban_peserta', 'deleted_at')) {
            Schema::table('jawaban_peserta', function (Blueprint $table) {
                $table->softDeletes()->after('updated_at');
            });
        }
    }
 
    /**
     * Rollback: hapus kolom deleted_at dari semua tabel di atas.
     */
    public function down(): void
    {
        if (Schema::hasTable('jenis_test_materi') && Schema::hasColumn('jenis_test_materi', 'deleted_at')) {
            Schema::table('jenis_test_materi', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
 
        if (Schema::hasTable('sesi_test') && Schema::hasColumn('sesi_test', 'deleted_at')) {
            Schema::table('sesi_test', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
 
        if (Schema::hasTable('jawaban_peserta') && Schema::hasColumn('jawaban_peserta', 'deleted_at')) {
            Schema::table('jawaban_peserta', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
}
