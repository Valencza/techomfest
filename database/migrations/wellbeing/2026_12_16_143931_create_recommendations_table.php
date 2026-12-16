
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecommendationsTable extends Migration
{
    public function up()
    {
        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained('recommendation_categories')
                ->cascadeOnDelete();

            $table->string('title');
            $table->text('description');
            $table->jsonb('instructions');
            $table->smallInteger('duration_minutes');
            $table->jsonb('target_conditions');
            $table->text('safety_notes');
            $table->boolean('is_active')->default(true);
        });
    }

    public function down()
    {
        Schema::dropIfExists('recommendations');
    }
}
    