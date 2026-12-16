
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSelfAssessmentsTable extends Migration
{
    public function up()
    {
        Schema::create('self_assessments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('checkin_id')
                ->unique()
                ->constrained('wellbeing_checkins')
                ->cascadeOnDelete();

            $table->smallInteger('stress_rating');
            $table->smallInteger('energy_rating');
            $table->smallInteger('sleep_quality');
            $table->smallInteger('mood_rating');

            $table->text('notes')->nullable();

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('self_assessments');
    }
}
