<?php

namespace App\Listeners;

use App\Events\BattleExamScheduled;
use App\Jobs\ProcessBattleExam;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class ScheduleBattleExam
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(BattleExamScheduled $event)
    {
        \Log::info("Listener ScheduleBattleExamJob dipanggil untuk Ujian ID: " . $event->ujian->id);

        $battleTime = Carbon::parse($event->ujian->battle_start);

        if ($battleTime->isFuture()) {
            ProcessBattleExam::dispatch($event->ujian->id)->delay($battleTime);
        } else {
            ProcessBattleExam::dispatch($event->ujian->id);
        }
    }
}
