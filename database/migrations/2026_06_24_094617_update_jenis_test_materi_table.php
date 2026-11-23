<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Hapus semua foreign key dulu (termasuk yang duplikat)
        Schema::table('jenis_test_materi', function (Blueprint $table) {
            $table->dropForeign('jenis_test_materi_id_ujian_foreign');
            $table->dropForeign('jenis_test_materi_id_jenis_test_foreign');
        });

        // 2. Hapus unique index
        Schema::table('jenis_test_materi', function (Blueprint $table) {
            $table->dropIndex('jenis_test_materi_id_jenis_test_id_ujian_unique');
        });

        // 3. Drop kolom id_ujian, tambah id_material
        Schema::table('jenis_test_materi', function (Blueprint $table) {
            $table->dropColumn('id_ujian');
            $table->unsignedBigInteger('id_material')->nullable()->after('id_jenis_test');
        });

        // 4. Tambah kembali foreign key id_jenis_test
        Schema::table('jenis_test_materi', function (Blueprint $table) {
            $table->foreign('id_jenis_test')->references('id')->on('jenis_test')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('jenis_test_materi', function (Blueprint $table) {
            $table->dropColumn('id_material');
        });

        Schema::table('jenis_test_materi', function (Blueprint $table) {
            $table->unsignedBigInteger('id_ujian')->nullable()->after('id_jenis_test');
            $table->foreign('id_ujian')->references('id')->on('ujian');
            $table->unique(['id_jenis_test', 'id_ujian']);
        });
    }
};
