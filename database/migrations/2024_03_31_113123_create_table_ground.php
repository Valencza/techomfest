<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableGround extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('grounds', function (Blueprint $table) {
            $table->bigIncrements('id');  
            $table->foreignId('id_lesson')->index()
            ->unsigned('lesson')
            ->onUpdate('cascade')
            ->onDelete('cascade');         
            $table->string('ground');            
            $table->integer('is_correct');
            $table->text('feedback');
            $table->timestamps();
            $table->softDeletes();            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('grounds');
    }
}
