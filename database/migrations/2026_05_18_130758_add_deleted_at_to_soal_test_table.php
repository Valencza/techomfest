<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeletedAtToSoalTestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('soal_test', function (Blueprint $table) {
            $table->softDeletes(); // menambah kolom deleted_at
        });
    }

    public function down(): void
    {
        Schema::table('soal_test', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}
