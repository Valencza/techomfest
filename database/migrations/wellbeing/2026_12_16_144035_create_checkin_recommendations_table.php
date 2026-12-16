
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCheckinRecommendationsTable extends Migration
{
    public function up()
    {
        Schema::create('checkin_recommendations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('checkin_id')
                ->constrained('wellbeing_checkins')
                ->cascadeOnDelete();

            $table->foreignId('recommendation_id')
                ->constrained('recommendations')
                ->cascadeOnDelete();

            $table->text('explanation');
            $table->smallInteger('rank');
            $table->timestamp('generated_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('checkin_recommendations');
    }
}
