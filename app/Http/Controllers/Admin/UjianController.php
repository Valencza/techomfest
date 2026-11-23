<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AchievementMaterial;
use App\Models\Peserta;
use App\Models\Prompt;
use App\Models\Ujian;
use App\Models\UjianPeserta;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

class UjianController extends Controller
{

    public function index()
    {
        $cari = request('q');

        $getData = Ujian::orderBy('id', 'asc')
            ->select(
                'ujian.*',
            )->where('battle_exam', null);

        if (!empty($cari)) {
            $getData->where('nama_ujian', 'like', '%' . $cari . '%');
        }

        $getData = $getData->paginate(10);
        $data['datas'] = $getData;
        $data['menu_aktif'] = "admin.ujian";

        return view('page.admin.ujian.index', $data);
    }

    public function add()
    {
        $data['menu_aktif'] = "admin.ujian";
        $getProfilePrompts = Prompt::all();
        $data['profilePrompts'] = $getProfilePrompts;

        return view('page.admin.ujian.add', $data);
    }

    public function edit($id)
    {
        $getData = Ujian::whereId($id)->first();
        $getProfilePrompts = Prompt::all();
        $data['data'] = $getData;
        $data['profilePrompts'] = $getProfilePrompts;
        $data['menu_aktif'] = "admin.ujian";

        return view('page.admin.ujian.edit', $data);
    }

    public function insert()
    {
        $messages = [
            'attributes' => [
                'nama_ujian' => __('nama experiment'),
                'waktu' => __('waktu pengerjaan'),
                'latihan' => __('type latihan'),
                'chatbot' => __('chatbot'),
                'promptProfile' => __('profile prompt'),
            ],
        ];

        $validatedData = request()->validate([
            'nama_ujian' => 'required|max:255',
            'waktu' => 'numeric|max:120|min:0',
            'latihan' => 'required',
            'adaptive_learning' => 'required|boolean',
            'chatbot' => 'required|boolean',
            'adaptive_chatbot' => 'nullable|boolean',
            'gamification' => 'required|boolean',
            'profile_id' => 'nullable|required_if:chatbot,1|exists:prompts,id',
        ], [], $messages['attributes']);

        $pdata = [
            'nama_ujian' => $validatedData['nama_ujian'],
            'waktu' => request("waktu") ? $validatedData['waktu'] : 0,
            'status' => request('status'),
            'llm' => $validatedData['chatbot'],
            'adaptive_chatbot' => request()->chatbot === 1 ? request('adaptive_chatbot', 1) : 0,
            'gamification' => request('gamification', 0),
            'adaptive_learning' => request('adaptive_learning', 0),
            'profile_llm_id' => request()->chatbot === 1 ? $validatedData['profile_id'] : NULL,
            'battle_start' => request('battle_start', NULL),
            'type_latihan' => $validatedData['latihan'],
            'created_at' => Carbon::now()
        ];

        Ujian::create($pdata);

        return redirect()->route('admin.ujian.index')->with('notif', __("group experiment") . " " . __("notification")["saved successfully"]);
    }

    public function update()
    {
        $messages = [
            'attributes' => [
                'nama_ujian' => __('nama experiment'),
                'waktu' => __('waktu pengerjaan'),
                'latihan' => __('type latihan'),
                'chatbot' => __('chatbot'),
                'promptProfile' => __('prompt profile'),
            ],
        ];

        $validatedData = request()->validate([
            'id' => 'required',
            'nama_ujian' => 'required|max:255',
            'waktu' => 'numeric|max:120|min:0',
            'latihan' => 'required',
            'adaptive_learning' => 'required|boolean',
            'chatbot' => 'required|boolean',
            'adaptive_chatbot' => 'nullable|boolean',
            'gamification' => 'required|boolean',
            'profile_id' => 'nullable|required_if:chatbot,1|exists:prompts,id',
        ], [], $messages['attributes']);

        $update = [
            'nama_ujian' => $validatedData['nama_ujian'],
            'waktu' => request("waktu") ? $validatedData['waktu'] : 0,
            'status' => request('status'),
            'llm' => $validatedData['chatbot'],
            'gamification' => request('gamification', 0),
            'adaptive_learning' => request('adaptive_learning', 0),
            'profile_llm_id' => request()->chatbot === 1 ? $validatedData['profile_id'] : NULL,
            'battle_start' => request('battle_start', NULL),
            'type_latihan' => $validatedData['latihan'],
            'updated_at' => Carbon::now()
        ];

        if (Ujian::select('type_latihan')->find($validatedData['id']) !== $update['type_latihan']) {
            $pesertas = UjianPeserta::where('ujian_id', $validatedData['id'])->get();

            $typeMapping = [
                0 => 'viat_map',
                1 => 'scratch',
                2 => 'scratch1',
                4 => 'scratch3',
            ];

            $type_ujian = $typeMapping[$update['type_latihan']] ?? '';

            foreach ($pesertas as $peserta) {
                $findPeserta = UjianPeserta::where('user_id', $peserta->user_id)
                    ->where('ujian_id', $validatedData['id'])
                    ->where('type_ujian', $type_ujian)
                    ->first();

                if ($findPeserta === null) {
                    $newPeserta = new UjianPeserta;
                    $newPeserta->ujian_id = $validatedData['id'];
                    $newPeserta->user_id = $peserta->user_id;
                    $newPeserta->type_ujian = $type_ujian;
                    $newPeserta->save();
                }
            }
        }

        Ujian::whereId($validatedData['id'])->update($update);
        Artisan::call('cache:clear');

        return redirect()->route('admin.ujian.index')->with('notif', __("group experiment") . " " . __("notification")["edited successfully"]);
    }

    public function remove($id)
    {
        $remove = Ujian::whereId($id)->delete();
        return redirect()->route('admin.ujian.index')->with('notif', __("group experiment") . " " . __("notification")["removed successfully"]);
    }

    public function detil($id)
    {
        $getData = Ujian::whereId($id)->first();
        $data['data'] = $getData;
        $data['menu_aktif'] = "admin.ujian";

        return view('page.admin.ujian.detil', $data);
    }

    public function battleExamAddParticipant($ujianId)
    {
        $ujian = Ujian::findOrFail($ujianId);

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
                return redirect()->route('admin.ujian.index')->with('error', 'Battle Exam is Empty');
            }

            $battleExamClassParticipant = UjianPeserta::whereIn('ujian_id', $battleExams->pluck('id'))
                ->with('user')
                ->get()
                ->pluck('user.level')
                ->filter()
                ->unique();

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
                        return redirect()->route('admin.ujian.index')->with('error', 'Ranks is Empty');;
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

            return redirect()->route('admin.ujian.index')->with('notif', 'Successfully added participants to the battle exam.');
        } catch (\Exception $e) {
            \Log::error('Terjadi error saat menambahkan peserta Battle Exam: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->route('admin.ujian.index')->with('error', 'Failed to add participants: ' . $e->getMessage());
        }
    }
}
