<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AlterTableUjianPesertaJawabanAddToulmin extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ujian_peserta_jawaban', function (Blueprint $table) {
            // Menambahkan kolom 'toulmin'
            $table->text('toulmin')->nullable()->after('id_soal_opsi_jawaban');
        });

        // Mengubah tipe data kolom 'idSoalOpsiJawaban' menjadi 'text' dengan DB::statement
        DB::statement('ALTER TABLE ujian_peserta_jawaban MODIFY COLUMN id_soal_opsi_jawaban TEXT');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Mengembalikan perubahan pada tipe data kolom 'idSoalOpsiJawaban' menjadi 'integer' dengan DB::statement
        DB::statement('ALTER TABLE ujian_peserta_jawaban MODIFY COLUMN id_soal_opsi_jawaban INTEGER');

        Schema::table('ujian_peserta_jawaban', function (Blueprint $table) {
            // Menghapus kolom 'toulmin'
            $table->dropColumn('toulmin');
        });
    }
}
