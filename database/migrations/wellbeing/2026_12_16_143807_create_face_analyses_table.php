
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFaceAnalysesTable extends Migration
{
    public function up()
    {
        Schema::create('face_analyses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('checkin_id')
                ->unique()
                ->constrained('wellbeing_checkins')
                ->cascadeOnDelete();

            $table->string('dominant_expression');
            $table->decimal('confidence', 8, 6);
            $table->jsonb('expression_scores');
            $table->smallInteger('sample_count');
            $table->string('model_version');
            $table->timestamp('analyzed_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('face_analyses');
    }
}
