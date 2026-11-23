<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarsiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('marsi')) {
            Schema::create('marsi', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('nomor_induk');
                $table->string('email');
                $table->string('kelas');
                $table->decimal('marsi', 3, 1)->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('marsi');
    }
}
