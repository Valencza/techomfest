
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecommendationFeedbackTable extends Migration
{
    public function up()
    {
        Schema::create('recommendation_feedback', function (Blueprint $table) {
            $table->id();

            $table->foreignId('checkin_recommendation_id')
                ->constrained('checkin_recommendations')
                ->cascadeOnDelete();

            $table->string('rating');
            $table->text('comment')->nullable();

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('recommendation_feedback');
    }
}
