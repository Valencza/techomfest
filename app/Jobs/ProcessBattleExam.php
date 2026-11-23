<?php

namespace App\Jobs;

use App\Models\AchievementMaterial;
use App\Models\Ujian;
use App\Models\UjianPeserta;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessBattleExam implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $ujianId;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($ujianId)
    {
        $this->ujianId = $ujianId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        \Log::info("Job ProcessBattleExam dipanggil untuk Ujian ID: " . $this->ujianId);

        $ujian = Ujian::find($this->ujianId);

        if (!$ujian) {
            return;
        }

        try {
            // Ambil daftar materials untuk ujian reguler
            $ujianMaterials = Ujian::where('ujian.id', $ujian->id)
                ->join('ujian_soal', 'ujian_soal.ujian_id', '=', 'ujian.id')
                ->join('materials', 'materials.id', '=', 'ujian_soal.id_material')
                ->select('ujian.id', 'materials.id as material_id', 'materials.name as material_name')
                ->get();

            $materials = $ujianMaterials->pluck('material_name');

            // Ambil ujian battle exam berdasarkan materials yang sama
            $battleExams = Ujian::select('ujian.*', 'materials.name as material_name')
                ->join('ujian_soal', 'ujian_soal.ujian_id', '=', 'ujian.id')
                ->join('materials', 'materials.id', '=', 'ujian_soal.id_material')
                ->whereIn('materials.name', $materials)
                ->whereNotNull('battle_exam')
                ->where('ujian.gamification', 1)
                ->where('status', 1)
                ->orderBy('battle_exam', 'desc')
                ->get();

            if ($battleExams->isEmpty()) {
                return;
            }

            $battleExamClassParticipant = UjianPeserta::whereIn('ujian_id', $battleExams->pluck('id'))
                ->with('user')
                ->get()
                ->pluck('user.level')
                ->filter()
                ->unique();


            \Log::info("Battle Exam dimulai untuk Ujian ID: {$ujian->id}");

            $ujianPesertaArray = [];

            // Proses data ujian reguler
            $ujianMaterials->each(function ($ujian) use ($battleExams, $battleExamClassParticipant, &$ujianPesertaArray) {
                $rank = AchievementMaterial::where('ujian_id', $ujian->id)
                ->where('material_id', $ujian->material_id)
                ->with('user')
                ->get()
                ->groupBy('user_id')
                ->map(function ($items) {
                    return $items->sortByDesc('star')
                                ->sortByDesc('point')
                                ->sortBy('session')
                                ->sortBy('steps')
                                ->sortBy('time_total')
                                ->sortBy('created_at')
                                ->first();
                })
                ->sortByDesc('star')
                ->sortByDesc('point')
                ->sortBy('session')
                ->sortBy('steps')
                ->sortBy('time_total')
                ->sortBy('created_at');

                // Group ranking berdasarkan level user
                $groupedRanks = $rank->groupBy(fn($item) => $item->user->level ?? 'No Level');

                // Ambil battle exam yang sesuai dengan material ujian reguler
                $battleExams->where('material_name', $ujian->material_name)->each(function ($exam) use ($groupedRanks, $battleExamClassParticipant, &$ujianPesertaArray) {
                    $required = explode('_', $exam->battle_exam);
                    $rankType = $required[0];
                    $count = (int) ($required[1] ?? 1);

                    $selectedRanks = collect();
                    $groupedRanks->each(function ($ranks, $level) use ($battleExamClassParticipant, $count, &$selectedRanks, $rankType) {
                        // Skip kalau kelas yang sudah ikut battle exam
                        if ($battleExamClassParticipant->contains($level)) {
                            return;
                        }

                        if ($rankType === 'top') {
                            $selectedRanks = $selectedRanks->merge($ranks->take($count));
                        } elseif ($rankType === 'bottom') {
                            $selectedRanks = $selectedRanks->merge($ranks->slice(-$count));
                        }
                    });

                    if ($selectedRanks->isEmpty()) {
                        return;
                    }

                    $selectedRanks->each(function ($rank) use ($exam, &$ujianPesertaArray) {
                        $key = $exam->material_name . '_user-' . $rank->user_id;

                        if (!in_array($key, array_column($ujianPesertaArray, 'key'))) {
                            $ujianPesertaArray[] = [
                                'key' => $key,
                                'ujian_id' => $exam->id,
                                'user_id' => $rank->user_id,
                            ];
                        }
                    });
                });
            });
            
            foreach ($ujianPesertaArray as $peserta) {
                UjianPeserta::updateOrCreate(
                    [
                        'ujian_id' => $peserta['ujian_id'],
                        'user_id' => $peserta['user_id']
                    ],
                    [
                        'type_ujian' => 'viat_map',
                        'update_at' => null,
                        'session' => 0,
                        'status' => 0,
                        'mulai_dikerjakan' => null,
                        'selesai_dikerjakan' => null,
                        'last_activity' => null,
                        'selesai_dikerjakan_sebenarnya' => null,
                    ]
                );
            }
        } catch (\Exception $e) {
            \Log::error('Terjadi error di job: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}
