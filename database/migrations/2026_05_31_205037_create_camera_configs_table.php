<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('camera_configs', function (Blueprint $table) {
            $table->id();
            // $table->tinyInteger('type_latihan')->unique()->comment('0=Viat Map, 1=Scratch V1, 2=Scratch V2, 4=Scratch V3');
            $table->integer('interval_ms')->default(1000)->comment('Interval deteksi ekspresi (ms)');
            $table->float('score_threshold', 3, 2)->default(0.50)->comment('Min confidence face detector');
            $table->float('min_confidence', 3, 2)->default(0.60)->comment('Min confidence ekspresi VGG19');
            $table->integer('save_interval_ms')->default(3000)->comment('Jeda minimum antar save ke DB (ms)');
            $table->boolean('save_on_change_only')->default(true)->comment('Save hanya jika ekspresi berubah');
            $table->tinyInteger('max_retry')->default(3)->comment('Maksimal retry kamera gagal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('camera_configs');
    }
};
