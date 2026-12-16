
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecommendationCategoriesTable extends Migration
{
    public function up()
    {
        Schema::create('recommendation_categories', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
        });
    }

    public function down()
    {
        Schema::dropIfExists('recommendation_categories');
    }
}
