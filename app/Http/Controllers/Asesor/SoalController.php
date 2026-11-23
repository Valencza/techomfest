<?php

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\Materials;
use App\Models\Bacaan;
use App\Models\Soal;
use App\Models\Grounds;
use App\Models\Warrants;
use App\Models\Claims;
use App\Models\Feedback;
use App\Models\Lesson;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class SoalController extends Controller
{

    public function index()
    {
        $cari = request('q');

        $getData = Claims::join('materials', 'claims.id_material', '=', 'materials.id')
            ->whereNull('materials.deleted_at')
            ->where('claims.id_lesson', '>', 0)
            ->orderBy('materials.name', 'desc')
            ->select(
                'claims.*',
                'materials.name',
                'materials.type_challenge',
                'materials.created_at'
            );

        if (!empty($cari)) {
            $getData->where(function ($query) use ($cari) {
                $query->where('claims.claim', 'like', '%' . $cari . '%')
                    ->orWhere('materials.name', 'like', '%' . $cari . '%');
            });
        }

        $getData = $getData->paginate(10);

        $data['datas'] = $getData;
        $data['menu_aktif'] = "asesor.soal";

        return view('page.asesor.soal.index', $data);
    }

    public function getMaterialByLesson($idLesson)
    {
        $data = Materials::where('id_lesson', $idLesson)
            ->select('id', 'name')
            ->get();

        return response()->json($data);
    }

    public function getBacaanByMaterial($id)
    {
        $bacaan = Bacaan::where('id_material', $id)
            ->select(DB::raw('MIN(id_bacaan) as id'), 'soal_bacaan')
            ->groupBy('soal_bacaan')
            ->get();

        return response()->json($bacaan);
    }

    public function add()
    {
        $data['menu_aktif'] = "asesor.soal";
        $data['pMaterial'] = $this->getAsesorMaterialOptions();
        $data['pBacaan'] = DB::table('bacaan')
            ->pluck('soal_bacaan', 'id_bacaan')
            ->toArray();
        $data['lessons'] = Lesson::pluck('name_lesson', 'id')->toArray();
        // $data['lessons'] = $this->getAsesorLessonMapByMaterial();

        return view('page.asesor.soal.add', $data);
    }

    public function edit($idSoal)
    {
        $getDataSoal = Claims::join('materials', 'claims.id_material', '=', 'materials.id')
            ->where('claims.id', $idSoal)
            ->where('claims.id_lesson', '>', 0)
            ->whereNull('materials.deleted_at')
            ->select('claims.*')
            ->firstOrFail();
        $data['dataSoal'] = $getDataSoal;
        $data['pMaterial'] = $this->getAsesorMaterialOptions();
        $data['lessons'] = Lesson::pluck('name_lesson', 'id')->toArray();
        // $data['lessons'] = $this->getAsesorLessonMapByMaterial();

        $bacaanData = DB::table('bacaan')->where('id_latihan', $getDataSoal->id_latihan)->first();

        $argumentData = DB::table('claims')
            ->where('id_latihan', $getDataSoal->id_latihan)
            ->where('format_type', 'ideal')
            ->where('id_lesson', 0)
            ->whereNull('deleted_at')
            ->get();

        $groundData = DB::table('grounds')
            ->where('id_latihan', $getDataSoal->id_latihan)
            ->whereNull('deleted_at')
            ->get();

        $warrantData = DB::table('warrants')
            ->where('id_latihan', $getDataSoal->id_latihan)
            ->whereNull('deleted_at')
            ->get();

        $feedbackData = DB::table('feedback')
            ->where('id_latihan', $getDataSoal->id_latihan)
            ->whereNull('deleted_at')
            ->get();

        $combinedData = [];

        foreach ($groundData as $index => $groundItem) {
            $warrantItem = $warrantData[$index] ?? null;
            $feedbackItem = $feedbackData[$index] ?? null;
            $combinedData[] = [
                'ground' => $groundItem,
                'warrant' => $warrantItem,
                // Use grounds/warrants feedback as source of truth to avoid stale feedback row-order issues.
                'feedback' => (object) [
                    'id' => $feedbackItem->id ?? null,
                    'ground_feed' => $groundItem->feedback ?? ($feedbackItem->ground_feed ?? ''),
                    'warrant_feed' => $warrantItem->feedback ?? ($feedbackItem->warrant_feed ?? ''),
                ],
            ];
        }

        $data['combinedData'] = $combinedData;
        $data['claimsData'] = $getDataSoal;
        $data['argumentData'] = $argumentData;
        $data['groundData'] = $groundData;
        $data['warrantData'] = $warrantData;
        $data['bacaanData'] = $bacaanData;
        $data['menu_aktif'] = "asesor.soal";

        return view('page.asesor.soal.edit', $data);
    }

    public function insert(Request $request)
    {
        $formatType = $request->input('format_type', 'default');

        // Base validation rules
        $rules = [
            'bacaan' => 'required',
            'id_material' => 'required|exists:materials,id,deleted_at,NULL',
            'format_type' => 'required|in:default,normal,ideal',
        ];

        if ($formatType === 'default') {
            $rules['claim'] = 'required|string|max:255';
            $rules['ground'] = 'required|array|size:4';
            $rules['warrant'] = 'required|array|size:4';
            $rules['ground_feed'] = 'required|array|size:4';
            $rules['warrant_feed'] = 'required|array|size:4';
            $rules['ground.*'] = 'required|string|max:255';
            $rules['warrant.*'] = 'required|string|max:255';
            $rules['ground_feed.*'] = 'required|string';
            $rules['warrant_feed.*'] = 'required|string';
            $rules['kunci'] = 'required';
        } elseif ($formatType === 'normal') {
            // Normal format: 5 items total (ground + warrant)
            $rules['claim_normal'] = 'required|string|max:255';
            $rules['ground_normal'] = 'required|array|max:5';
            $rules['warrant_normal'] = 'required|array|max:5';
            $rules['ground_feed_normal'] = 'required|array|max:5';
            $rules['warrant_feed_normal'] = 'required|array|max:5';
            $rules['ground_normal.*'] = 'required|string|max:255';
            $rules['warrant_normal.*'] = 'required|string|max:255';
            $rules['ground_feed_normal.*'] = 'required|string';
            $rules['warrant_feed_normal.*'] = 'required|string';
            $rules['kunci_ground_normal'] = 'required|integer|min:0';
            $rules['kunci_warrant_normal'] = 'required|integer|min:0';
        } elseif ($formatType === 'ideal') {
            // Ideal format: 5 items total (argument + ground + warrant)
            $rules['argument_ideal'] = 'required|array|max:5';
            $rules['ground_ideal'] = 'required|array|max:5';
            $rules['warrant_ideal'] = 'required|array|max:5';
            $rules['argument_feed_ideal'] = 'required|array|max:5';
            $rules['ground_feed_ideal'] = 'required|array|max:5';
            $rules['warrant_feed_ideal'] = 'required|array|max:5';
            $rules['argument_ideal.*'] = 'required|string|max:255';
            $rules['ground_ideal.*'] = 'required|string|max:255';
            $rules['warrant_ideal.*'] = 'required|string|max:255';
            $rules['argument_feed_ideal.*'] = 'required|string';
            $rules['ground_feed_ideal.*'] = 'required|string';
            $rules['warrant_feed_ideal.*'] = 'required|string';
            $rules['kunci_argument_ideal'] = 'required|integer|min:0';
            $rules['kunci_ground_ideal'] = 'required|integer|min:0';
            $rules['kunci_warrant_ideal'] = 'required|integer|min:0';
        }

        $attributes = [
            'bacaan' => 'Bahan bacaan',
            'id_material' => 'Material',
            'claim' => 'Argumen',
            'claim_normal' => 'Argumen',
        ];

        if ($formatType === 'default') {
            foreach ($request->input('ground', []) as $index => $value) {
                $attributes["ground.$index"] = 'Ground ' . $index;
            }
            foreach ($request->input('warrant', []) as $index => $value) {
                $attributes["warrant.$index"] = 'Warrant ' . $index;
            }
        } elseif ($formatType === 'normal') {
            foreach ($request->input('ground_normal', []) as $index => $value) {
                $attributes["ground_normal.$index"] = 'Ground ' . $index;
            }
            foreach ($request->input('warrant_normal', []) as $index => $value) {
                $attributes["warrant_normal.$index"] = 'Warrant ' . $index;
            }
        } elseif ($formatType === 'ideal') {
            foreach ($request->input('argument_ideal', []) as $index => $value) {
                $attributes["argument_ideal.$index"] = 'Argumen ' . $index;
            }
            foreach ($request->input('ground_ideal', []) as $index => $value) {
                $attributes["ground_ideal.$index"] = 'Ground ' . $index;
            }
            foreach ($request->input('warrant_ideal', []) as $index => $value) {
                $attributes["warrant_ideal.$index"] = 'Warrant ' . $index;
            }
        }

        $validatedData = Validator::make($request->all(), $rules, [
            '*.max' => ':attribute maksimal 255 karakter.',
        ], $attributes);

        $validatedData->after(function ($validator) use ($request, $formatType) {
            if ($formatType === 'normal') {
                $ground = $request->input('ground_normal', []);
                $warrant = $request->input('warrant_normal', []);
                $total = count($ground) + count($warrant);
                if ($total !== 5) {
                    $validator->errors()->add('ground_normal', 'Total Ground + Warrant harus 5.');
                }
                if (count($ground) < 1) {
                    $validator->errors()->add('ground_normal', 'Minimal 1 Ground.');
                }
                if (count($warrant) < 1) {
                    $validator->errors()->add('warrant_normal', 'Minimal 1 Warrant.');
                }
                $kunciGround = $request->input('kunci_ground_normal');
                $kunciWarrant = $request->input('kunci_warrant_normal');
                if ($kunciGround === null || $kunciGround < 0 || $kunciGround >= count($ground)) {
                    $validator->errors()->add('kunci_ground_normal', 'Kunci Ground tidak valid.');
                }
                if ($kunciWarrant === null || $kunciWarrant < 0 || $kunciWarrant >= count($warrant)) {
                    $validator->errors()->add('kunci_warrant_normal', 'Kunci Warrant tidak valid.');
                }
            }

            if ($formatType === 'ideal') {
                $argument = $request->input('argument_ideal', []);
                $ground = $request->input('ground_ideal', []);
                $warrant = $request->input('warrant_ideal', []);
                $total = count($argument) + count($ground) + count($warrant);
                if ($total !== 5) {
                    $validator->errors()->add('argument_ideal', 'Total Argument + Ground + Warrant harus 5.');
                }
                if (count($argument) < 1) {
                    $validator->errors()->add('argument_ideal', 'Minimal 1 Argument.');
                }
                if (count($ground) < 1) {
                    $validator->errors()->add('ground_ideal', 'Minimal 1 Ground.');
                }
                if (count($warrant) < 1) {
                    $validator->errors()->add('warrant_ideal', 'Minimal 1 Warrant.');
                }
                $kunciArgument = $request->input('kunci_argument_ideal');
                $kunciGround = $request->input('kunci_ground_ideal');
                $kunciWarrant = $request->input('kunci_warrant_ideal');
                if ($kunciArgument === null || $kunciArgument < 0 || $kunciArgument >= count($argument)) {
                    $validator->errors()->add('kunci_argument_ideal', 'Kunci Argument tidak valid.');
                }
                if ($kunciGround === null || $kunciGround < 0 || $kunciGround >= count($ground)) {
                    $validator->errors()->add('kunci_ground_ideal', 'Kunci Ground tidak valid.');
                }
                if ($kunciWarrant === null || $kunciWarrant < 0 || $kunciWarrant >= count($warrant)) {
                    $validator->errors()->add('kunci_warrant_ideal', 'Kunci Warrant tidak valid.');
                }
            }
        });

        if ($validatedData->fails()) {
            return redirect()->back()->withErrors($validatedData)->withInput();
        }

        $material = $this->getActiveMaterialWithLesson((int) $request['id_material']);
        $lesson = (object) [
            'id' => (int) $material->id_lesson,
            'name_lesson' => $material->lesson_name,
        ];

        // Get claim text based on format
        if ($formatType === 'ideal') {
            // For ideal format, use the first argument as the main claim or use a placeholder
            $arguments = $request['argument_ideal'] ?? [];
            $claimText = !empty($arguments) ? $arguments[0] : 'Argument';
        } elseif ($formatType === 'normal') {
            $claimText = $request['claim_normal'];
        } else {
            $claimText = $request['claim'];
        }

        $insertSoalId = Soal::insertGetId([
            'lesson_id' => $material->id_lesson,
            'soal' => $claimText,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        $existingBacaan = DB::table('bacaan')
            ->where('soal_bacaan', $request['bacaan'])
            ->whereNull('id_latihan')
            ->first();

        if ($existingBacaan) {
            DB::table('bacaan')
                ->where('id_bacaan', $existingBacaan->id_bacaan)
                ->where('id_lesson', $material->id_lesson)
                ->update([
                    'id_latihan' => $insertSoalId,
                    'updated_at' => now()
                ]);
        } else {
            $existingBacaanAny = DB::table('bacaan')
                ->where('soal_bacaan', $request['bacaan'])
                ->orderByDesc('id_bacaan')
                ->first();

            $duration = $existingBacaanAny ? $existingBacaanAny->duration : null;

            DB::table('bacaan')->insert([
                'id_lesson' => $lesson->id,
                'id_material' => $request['id_material'],
                'lesson' => $lesson->name_lesson,
                'id_latihan' => $insertSoalId,
                'soal_bacaan' => $request['bacaan'],
                'duration' => $duration,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }

        // Insert first claim
        DB::table('claims')->insert([
            'id_lesson' => $lesson->id,
            'id_material' => $request['id_material'],
            'id_latihan' => $insertSoalId,
            'claim' => $claimText,
            'format_type' => $formatType,
            'is_correct' => ($formatType === 'ideal' ? 1 : 0), // is_correct = 1 for ideal (draggable option)
            'created_at' => Carbon::now(),
        ]);

        if ($formatType === 'default') {
            $ground = $request['ground'];
            $warrant = $request['warrant'];
            $ground_feed = $request['ground_feed'];
            $warrant_feed = $request['warrant_feed'];
            $kunci = $request['kunci'];

            for ($i = 0; $i < count($ground); $i++) {
                $isKunci = in_array($i, (array)$kunci) ? 1 : 0;

                DB::table('grounds')->insert([
                    'id_lesson' => $lesson->id,
                    'id_material' => $request['id_material'],
                    'id_latihan' => $insertSoalId,
                    'ground' => $ground[$i],
                    'feedback' => $ground_feed[$i],
                    'is_correct' => $isKunci,
                    'created_at' => Carbon::now(),
                ]);

                DB::table('warrants')->insert([
                    'id_lesson' => $lesson->id,
                    'id_material' => $request['id_material'],
                    'id_latihan' => $insertSoalId,
                    'warrant' => $warrant[$i],
                    'feedback' => $warrant_feed[$i],
                    'is_correct' => $isKunci,
                    'created_at' => Carbon::now(),
                ]);
            }

            $correctIndex = is_array($kunci) ? $kunci[0] : $kunci;
            DB::table('feedback')->insert([
                'id_lesson' => $lesson->id,
                'id_material' => $request['id_material'],
                'id_latihan' => $insertSoalId,
                'ground_feed' => $ground_feed[$correctIndex],
                'warrant_feed' => $warrant_feed[$correctIndex],
                'created_at' => Carbon::now(),
            ]);
        } elseif ($formatType === 'normal') {
            // Normal format: items without pairing (ground + warrant)
            $ground = $request['ground_normal'];
            $warrant = $request['warrant_normal'];
            $ground_feed = $request['ground_feed_normal'];
            $warrant_feed = $request['warrant_feed_normal'];
            $kunciGround = $request->input('kunci_ground_normal');
            $kunciWarrant = $request->input('kunci_warrant_normal');

            foreach ($ground as $i => $value) {
                $isKunci = ((int) $i === (int) $kunciGround) ? 1 : 0;

                DB::table('grounds')->insert([
                    'id_lesson' => $lesson->id,
                    'id_material' => $request['id_material'],
                    'id_latihan' => $insertSoalId,
                    'ground' => $value,
                    'feedback' => $ground_feed[$i],
                    'is_correct' => $isKunci,
                    'created_at' => Carbon::now(),
                ]);
            }

            foreach ($warrant as $i => $value) {
                $isKunci = ((int) $i === (int) $kunciWarrant) ? 1 : 0;

                DB::table('warrants')->insert([
                    'id_lesson' => $lesson->id,
                    'id_material' => $request['id_material'],
                    'id_latihan' => $insertSoalId,
                    'warrant' => $value,
                    'feedback' => $warrant_feed[$i],
                    'is_correct' => $isKunci,
                    'created_at' => Carbon::now(),
                ]);
            }

            DB::table('feedback')->insert([
                'id_lesson' => $lesson->id,
                'id_material' => $request['id_material'],
                'id_latihan' => $insertSoalId,
                'ground_feed' => $ground_feed[$kunciGround] ?? '',
                'warrant_feed' => $warrant_feed[$kunciWarrant] ?? '',
                'created_at' => Carbon::now(),
            ]);
        } elseif ($formatType === 'ideal') {
            // Ideal format: items without pairing (argument + ground + warrant)
            $argument = $request['argument_ideal'];
            $ground = $request['ground_ideal'];
            $warrant = $request['warrant_ideal'];
            $argument_feed = $request['argument_feed_ideal'];
            $ground_feed = $request['ground_feed_ideal'];
            $warrant_feed = $request['warrant_feed_ideal'];
            $kunciArgument = $request->input('kunci_argument_ideal');
            $kunciGround = $request->input('kunci_ground_ideal');
            $kunciWarrant = $request->input('kunci_warrant_ideal');

            foreach ($argument as $i => $value) {
                $isKunci = ((int) $i === (int) $kunciArgument) ? 1 : 0;

                DB::table('claims')->insert([
                    'id_lesson' => 0,
                    'id_material' => $request['id_material'],
                    'id_latihan' => $insertSoalId,
                    'claim' => $value,
                    'feedback' => $argument_feed[$i],
                    'is_correct' => $isKunci,
                    'format_type' => 'ideal',
                    'created_at' => Carbon::now(),
                ]);
            }

            foreach ($ground as $i => $value) {
                $isKunci = ((int) $i === (int) $kunciGround) ? 1 : 0;

                DB::table('grounds')->insert([
                    'id_lesson' => $lesson->id,
                    'id_material' => $request['id_material'],
                    'id_latihan' => $insertSoalId,
                    'ground' => $value,
                    'feedback' => $ground_feed[$i],
                    'is_correct' => $isKunci,
                    'created_at' => Carbon::now(),
                ]);
            }

            foreach ($warrant as $i => $value) {
                $isKunci = ((int) $i === (int) $kunciWarrant) ? 1 : 0;

                DB::table('warrants')->insert([
                    'id_lesson' => $lesson->id,
                    'id_material' => $request['id_material'],
                    'id_latihan' => $insertSoalId,
                    'warrant' => $value,
                    'feedback' => $warrant_feed[$i],
                    'is_correct' => $isKunci,
                    'created_at' => Carbon::now(),
                ]);
            }

            DB::table('feedback')->insert([
                'id_lesson' => $lesson->id,
                'id_material' => $request['id_material'],
                'id_latihan' => $insertSoalId,
                'ground_feed' => $ground_feed[$kunciGround] ?? '',
                'warrant_feed' => $warrant_feed[$kunciWarrant] ?? '',
                'created_at' => Carbon::now(),
            ]);
        }

        return redirect()->route('asesor.soal.index')->with('notif', __("claim") . " " . __("notification")["saved successfully"]);
    }

    public function update()
    {
        $formatType = Claims::where('id', request('id'))->first()?->format_type ?? 'default';

        $rules = [
            'id' => 'required',
            'id_lesson' => 'required|exists:lesson,id',
            'id_material' => 'required|exists:materials,id,deleted_at,NULL',
            'bacaan' => 'required'
        ];

        // Claim only required for default and normal formats
        if ($formatType !== 'ideal') {
            $rules['claim'] = 'required|string|max:255';
        }

        if ($formatType === 'normal') {
            $rules['ground_normal'] = 'required|array|max:5';
            $rules['warrant_normal'] = 'required|array|max:5';
            $rules['ground_feed_normal'] = 'required|array|max:5';
            $rules['warrant_feed_normal'] = 'required|array|max:5';
            $rules['ground_normal.*'] = 'required|string|max:255';
            $rules['warrant_normal.*'] = 'required|string|max:255';
            $rules['ground_feed_normal.*'] = 'required|string';
            $rules['warrant_feed_normal.*'] = 'required|string';
            $rules['kunci_ground_normal'] = 'required|integer|min:0';
            $rules['kunci_warrant_normal'] = 'required|integer|min:0';
        }

        if ($formatType === 'default') {
            $rules['ground'] = 'required|array';
            $rules['warrant'] = 'required|array';
            $rules['ground_feed'] = 'required|array';
            $rules['warrant_feed'] = 'required|array';
            $rules['ground.*'] = 'required|string|max:255';
            $rules['warrant.*'] = 'required|string|max:255';
            $rules['ground_feed.*'] = 'required|string|max:255';
            $rules['warrant_feed.*'] = 'required|string|max:255';
            $rules['kunci'] = 'required';
        }

        if ($formatType === 'ideal') {
            $rules['argument_ideal'] = 'required|array|max:5';
            $rules['ground_ideal'] = 'required|array|max:5';
            $rules['warrant_ideal'] = 'required|array|max:5';
            $rules['argument_feed_ideal'] = 'required|array|max:5';
            $rules['ground_feed_ideal'] = 'required|array|max:5';
            $rules['warrant_feed_ideal'] = 'required|array|max:5';
            $rules['argument_ideal.*'] = 'required|string|max:255';
            $rules['ground_ideal.*'] = 'required|string|max:255';
            $rules['warrant_ideal.*'] = 'required|string|max:255';
            $rules['argument_feed_ideal.*'] = 'required|string';
            $rules['ground_feed_ideal.*'] = 'required|string';
            $rules['warrant_feed_ideal.*'] = 'required|string';
            $rules['kunci_argument_ideal'] = 'required|integer|min:0';
            $rules['kunci_ground_ideal'] = 'required|integer|min:0';
            $rules['kunci_warrant_ideal'] = 'required|integer|min:0';
        }

        $attributes = [
            'bacaan' => 'Bahan bacaan',
            'id_material' => 'Material',
            'claim' => 'Argumen',
        ];

        if ($formatType === 'normal') {
            foreach (request('ground_normal', []) as $index => $value) {
                $attributes["ground_normal.$index"] = 'Ground ' . $index;
            }
            foreach (request('warrant_normal', []) as $index => $value) {
                $attributes["warrant_normal.$index"] = 'Warrant ' . $index;
            }
        }

        if ($formatType === 'default') {
            foreach (request('ground', []) as $index => $value) {
                $attributes["ground.$index"] = 'Ground ' . $index;
            }
            foreach (request('warrant', []) as $index => $value) {
                $attributes["warrant.$index"] = 'Warrant ' . $index;
            }
            foreach (request('ground_feed', []) as $index => $value) {
                $attributes["ground_feed.$index"] = 'Feedback Ground ' . $index;
            }
            foreach (request('warrant_feed', []) as $index => $value) {
                $attributes["warrant_feed.$index"] = 'Feedback Warrant ' . $index;
            }
        }

        if ($formatType === 'ideal') {
            foreach (request('argument_ideal', []) as $index => $value) {
                $attributes["argument_ideal.$index"] = 'Argumen ' . $index;
            }
            foreach (request('ground_ideal', []) as $index => $value) {
                $attributes["ground_ideal.$index"] = 'Ground ' . $index;
            }
            foreach (request('warrant_ideal', []) as $index => $value) {
                $attributes["warrant_ideal.$index"] = 'Warrant ' . $index;
            }
        }

        $validated = Validator::make(request()->all(), $rules, [
            '*.max' => ':attribute maksimal 255 karakter.',
        ], $attributes);
        $validated->after(function ($validator) use ($formatType) {
            if ($formatType === 'normal') {
                $ground = request('ground_normal', []);
                $warrant = request('warrant_normal', []);
                $total = count($ground) + count($warrant);
                if ($total !== 5) {
                    $validator->errors()->add('ground_normal', 'Total Ground + Warrant harus 5.');
                }
                if (count($ground) < 1) {
                    $validator->errors()->add('ground_normal', 'Minimal 1 Ground.');
                }
                if (count($warrant) < 1) {
                    $validator->errors()->add('warrant_normal', 'Minimal 1 Warrant.');
                }
                $kunciGround = request('kunci_ground_normal');
                $kunciWarrant = request('kunci_warrant_normal');
                if ($kunciGround === null || $kunciGround < 0 || $kunciGround >= count($ground)) {
                    $validator->errors()->add('kunci_ground_normal', 'Kunci Ground tidak valid.');
                }
                if ($kunciWarrant === null || $kunciWarrant < 0 || $kunciWarrant >= count($warrant)) {
                    $validator->errors()->add('kunci_warrant_normal', 'Kunci Warrant tidak valid.');
                }
            }

            if ($formatType === 'ideal') {
                $argument = request('argument_ideal', []);
                $ground = request('ground_ideal', []);
                $warrant = request('warrant_ideal', []);
                $total = count($argument) + count($ground) + count($warrant);
                if ($total !== 5) {
                    $validator->errors()->add('argument_ideal', 'Total Argument + Ground + Warrant harus 5.');
                }
                if (count($argument) < 1) {
                    $validator->errors()->add('argument_ideal', 'Minimal 1 Argument.');
                }
                if (count($ground) < 1) {
                    $validator->errors()->add('ground_ideal', 'Minimal 1 Ground.');
                }
                if (count($warrant) < 1) {
                    $validator->errors()->add('warrant_ideal', 'Minimal 1 Warrant.');
                }
                $kunciArgument = request('kunci_argument_ideal');
                $kunciGround = request('kunci_ground_ideal');
                $kunciWarrant = request('kunci_warrant_ideal');
                if ($kunciArgument === null || $kunciArgument < 0 || $kunciArgument >= count($argument)) {
                    $validator->errors()->add('kunci_argument_ideal', 'Kunci Argument tidak valid.');
                }
                if ($kunciGround === null || $kunciGround < 0 || $kunciGround >= count($ground)) {
                    $validator->errors()->add('kunci_ground_ideal', 'Kunci Ground tidak valid.');
                }
                if ($kunciWarrant === null || $kunciWarrant < 0 || $kunciWarrant >= count($warrant)) {
                    $validator->errors()->add('kunci_warrant_ideal', 'Kunci Warrant tidak valid.');
                }
            }
        });

        if ($validated->fails()) {
            return redirect()->back()->withErrors($validated)->withInput();
        }

        $validatedData = $validated->validated();

        $id = request('id');
        $claims = Claims::where('id', $id)->firstOrFail();
        $material = $this->getActiveMaterialWithLesson((int) $validatedData['id_material']);
        $lesson = (object) [
            'id' => (int) $material->id_lesson,
            'name_lesson' => $material->lesson_name,
        ];
        $formatType = $claims->format_type ?? 'default';

        // Get claim text based on format
        if ($formatType === 'ideal') {
            // For ideal format, use the first argument as the main claim
            $arguments = request('argument_ideal', []);
            $claimText = !empty($arguments) ? $arguments[0] : $claims->claim;
        } elseif ($formatType === 'normal') {
            $claimText = request('claim');
        } else {
            $claimText = request('claim');
        }

        $claims->update([
            'id_material' => request('id_material'),
            'id_lesson' => $lesson->id,
            'claim' => $claimText,
            'updated_at' => Carbon::now()
        ]);

        Soal::query()
            ->where('id', $claims->id_latihan)
            ->update([
                'lesson_id' => $lesson->id,
                'soal' => $claimText,
                'updated_at' => Carbon::now(),
            ]);

        $existingBacaan = Bacaan::where('id_lesson', $lesson->id)
            ->where('id_material', $validatedData['id_material'])
            ->whereNotNull('duration')
            ->latest('id_bacaan')
            ->first();

        Bacaan::updateOrCreate(
            ['id_latihan' => $claims->id_latihan],
            [
                'id_material' => $validatedData['id_material'],
                'id_lesson' => $lesson->id,
                'lesson' => $lesson->name_lesson,
                'id_latihan' => $claims->id_latihan,
                'soal_bacaan' => request('bacaan'),
                'duration' => $existingBacaan?->duration ?? null,
                'updated_at' => Carbon::now()
            ]
        );

        $existingGroundFeed = Grounds::where('id_latihan', $claims->id_latihan)->pluck('feedback', 'id');
        $existingWarrantFeed = Warrants::where('id_latihan', $claims->id_latihan)->pluck('feedback', 'id');

        if ($formatType === 'default') {
            $rowIds = request('row_ids', []);
            $groundIds = request('ground_ids', []);
            $warrantIds = request('warrant_ids', []);
            $ground = request('ground', []);
            $warrant = request('warrant', []);
            $groundFeed = request('ground_feed', []);
            $warrantFeed = request('warrant_feed', []);
            $kunci = request('kunci');

            // Delete all existing feedback records to avoid stale/duplicate rows
            Feedback::where('id_latihan', $claims->id_latihan)->delete();

            foreach ($rowIds as $rowId) {
                $rowId = (string) $rowId;
                $isKunci = ((string) $kunci === $rowId) ? 1 : 0;
                $groundId = $groundIds[$rowId] ?? null;
                $warrantId = $warrantIds[$rowId] ?? null;

                if ($groundId) {
                    Grounds::updateOrCreate(
                        ['id_latihan' => $claims->id_latihan, 'id' => $groundId],
                        [
                            'id_material' => $validatedData['id_material'],
                            'id_lesson' => $lesson->id,
                            'ground' => $ground[$rowId] ?? '',
                            'is_correct' => $isKunci,
                            'feedback' => $groundFeed[$rowId] ?? '',
                            'updated_at' => Carbon::now()
                        ]
                    );
                }

                if ($warrantId) {
                    Warrants::updateOrCreate(
                        ['id_latihan' => $claims->id_latihan, 'id' => $warrantId],
                        [
                            'id_material' => $validatedData['id_material'],
                            'id_lesson' => $lesson->id,
                            'warrant' => $warrant[$rowId] ?? '',
                            'is_correct' => $isKunci,
                            'feedback' => $warrantFeed[$rowId] ?? '',
                            'updated_at' => Carbon::now()
                        ]
                    );
                }

                Feedback::create([
                    'id_latihan' => $claims->id_latihan,
                    'id_material' => $validatedData['id_material'],
                    'id_lesson' => $lesson->id,
                    'ground_feed' => $groundFeed[$rowId] ?? '',
                    'warrant_feed' => $warrantFeed[$rowId] ?? '',
                ]);
            }
        } elseif ($formatType === 'normal' || $formatType === 'ideal') {
            $prefix = $formatType === 'normal' ? 'normal' : 'ideal';

            // For ideal format, also delete additional argument claims (reconstruction items with id_lesson = 0)
            if ($formatType === 'ideal') {
                Claims::where('id_latihan', $claims->id_latihan)
                    ->where('id_lesson', 0)
                    ->delete();
            }

            Grounds::where('id_latihan', $claims->id_latihan)->delete();
            Warrants::where('id_latihan', $claims->id_latihan)->delete();
            Feedback::where('id_latihan', $claims->id_latihan)->delete();

            // Handle arguments for ideal format
            if ($formatType === 'ideal') {
                $argument = request("argument_{$prefix}", []);
                $argumentFeed = request("argument_feed_{$prefix}", []);
                $kunciArgument = request("kunci_argument_{$prefix}");

                foreach ($argument as $i => $value) {
                    $isKunci = ((int) $i === (int) $kunciArgument) ? 1 : 0;

                    Claims::insert([
                        'id_lesson' => 0,
                        'id_material' => $validatedData['id_material'],
                        'id_latihan' => $claims->id_latihan,
                        'claim' => $value,
                        'feedback' => $argumentFeed[$i] ?? '',
                        'is_correct' => $isKunci,
                        'format_type' => 'ideal',
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ]);
                }
            }

            $ground = request("ground_{$prefix}", []);
            $warrant = request("warrant_{$prefix}", []);
            $groundFeed = request("ground_feed_{$prefix}", []);
            $warrantFeed = request("warrant_feed_{$prefix}", []);
            $kunciGround = request("kunci_ground_{$prefix}");
            $kunciWarrant = request("kunci_warrant_{$prefix}");

            foreach ($ground as $i => $value) {
                $isKunci = ((int) $i === (int) $kunciGround) ? 1 : 0;

                Grounds::insert([
                    'id_lesson' => $lesson->id,
                    'id_material' => $validatedData['id_material'],
                    'id_latihan' => $claims->id_latihan,
                    'ground' => $value,
                    'feedback' => $groundFeed[$i] ?? '',
                    'is_correct' => $isKunci,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]);
            }

            foreach ($warrant as $i => $value) {
                $isKunci = ((int) $i === (int) $kunciWarrant) ? 1 : 0;

                Warrants::insert([
                    'id_lesson' => $lesson->id,
                    'id_material' => $validatedData['id_material'],
                    'id_latihan' => $claims->id_latihan,
                    'warrant' => $value,
                    'feedback' => $warrantFeed[$i] ?? '',
                    'is_correct' => $isKunci,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]);
            }

            Feedback::insert([
                'id_lesson' => $lesson->id,
                'id_material' => $validatedData['id_material'],
                'id_latihan' => $claims->id_latihan,
                'ground_feed' => $groundFeed[$kunciGround] ?? '',
                'warrant_feed' => $warrantFeed[$kunciWarrant] ?? '',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }

        return redirect()->route('asesor.soal.index')->with('notif', __("claim") . " " . __("notification")["edited successfully"]);
    }

    public function remove($idSoal)
    {
        $claim = Claims::where('id', $idSoal)->first();

        if (!$claim) {
            return redirect()->route('asesor.soal.index')->withErrors(__('claim' . ' ' . __('notification')['not found'] . '.'));
        }

        $idMaterial = $claim->id_material;
        $idLatihan = $claim->id_latihan;

        // Delete reconstruction arguments for ideal format (if any)
        Claims::where('id_latihan', $idLatihan)->where('id_lesson', 0)->delete();

        Feedback::where('id_material', $idMaterial)->where('id_latihan', $idLatihan)->delete();
        Grounds::where('id_material', $idMaterial)->where('id_latihan', $idLatihan)->delete();
        Warrants::where('id_material', $idMaterial)->where('id_latihan', $idLatihan)->delete();
        Bacaan::where('id_material', $idMaterial)->where('id_latihan', $idLatihan)->delete();

        // UjianSoal::where('id_material', $idMaterial)->delete();
        Soal::where('id', $idLatihan)->delete();
        $claim->delete();

        return redirect()->route('asesor.soal.index')->with('notif', __("claim") . " " . __("notification")["removed successfully"]);
    }

    private function getAsesorMaterialOptions()
    {
        return Materials::query()
            ->join('lesson', 'materials.id_lesson', '=', 'lesson.id')
            ->whereNull('lesson.deleted_at')
            ->select(
                'materials.id as id',
                DB::raw("
                    CASE
                        WHEN materials.type_challenge = 'peak_challenge' THEN CONCAT(materials.name, ' (Peak Challenge)')
                        WHEN materials.type_challenge = 'comeback_challenge' THEN CONCAT(materials.name, ' (Comeback Challenge)')
                        ELSE materials.name
                    END AS name
                ")
            )
            ->orderBy('materials.name', 'asc')
            ->pluck('name', 'id')
            ->toArray();
    }

    private function getAsesorLessonMapByMaterial()
    {
        return Materials::query()
            ->join('lesson', 'materials.id_lesson', '=', 'lesson.id')
            ->whereNull('lesson.deleted_at')
            ->select('materials.id as material_id', 'lesson.name_lesson')
            ->orderBy('materials.name', 'asc')
            ->pluck('name_lesson', 'material_id')
            ->toArray();
    }

    private function getActiveMaterialWithLesson(int $materialId)
    {
        return Materials::query()
            ->join('lesson', 'materials.id_lesson', '=', 'lesson.id')
            ->where('materials.id', $materialId)
            ->whereNull('lesson.deleted_at')
            ->select('materials.*', 'lesson.name_lesson as lesson_name')
            ->firstOrFail();
    }

    public function renderAnalyze(Request $request)
    {
        $messages = [
            'attributes' => [
                'bacaan' => __('bahan bacaan'),
            ],
        ];

        $validator = Validator::make($request->all(), [
            'bacaan' => 'required',
        ], [], $messages['attributes']);

        if ($validator->fails()) {
            $errors = $validator->errors()->get('bacaan');
            return response()->json(['errors' => $errors], 400);
        }

        $bacaan = $request->input('bacaan');
        $bacaan = preg_replace('/[^\w\s.,]/', '', $bacaan);

        // $client = new Client([
        //     'verify' => false,
        // ]);

        $data = [
            'text' => $bacaan,
            'top' => 2
        ];

        $client = new Client();
        $url = config('channel.viatmap.api') . '/analyze/';

        try {
            $response = $client->request('POST', $url, [
                'json' => $data
            ]);

            $responseBody = json_decode($response->getBody()->getContents(), true);
            Log::info('API Response:', $responseBody);

            if ($response->getStatusCode() == 200 && isset($responseBody['data'][0]['id'])) {
                $logId = $responseBody['data'][0]['id'];
                $resultData = $responseBody['data'][0]['result_data'];

                $collectedTexts = array_map(function ($item) {
                    return $item['text'];
                }, $resultData);

                session([
                    'logId' => $logId,
                    'bacaan' => $bacaan,
                    'result_data_texts' => $collectedTexts,
                ]);

                Log::info('Session data Analyze:', session()->all());

                return response()->json([
                    'bacaan' => $bacaan,
                    'result_data_texts' => $collectedTexts,
                ]);
            } else {
                return response()->json(['error' => 'Error mismatch with ID lesson'], 400);
            }
        } catch (\GuzzleHttp\Exception\GuzzleException $e) {
            Log::error('API Request failed:', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'API Failed: ' . $e->getMessage()], 500);
        }
    }
}
