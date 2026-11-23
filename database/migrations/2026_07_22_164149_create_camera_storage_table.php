<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('camera_storage', function (Blueprint $table) {
            $table->id();
            $table->string('client_id')->nullable();
            $table->string('client_secret')->nullable();
            $table->string('redirect_uri')->nullable();
            $table->text('refresh_token')->nullable();
            $table->string('folder_happy')->nullable();
            $table->string('folder_sad')->nullable();
            $table->string('folder_angry')->nullable();
            $table->string('folder_fear')->nullable();
            $table->string('folder_surprise')->nullable();
            $table->string('folder_disgust')->nullable();
            $table->string('folder_neutral')->nullable();
            $table->string('folder_default')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('camera_storage');
    }
};