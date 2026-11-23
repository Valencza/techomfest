<?php

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\JenisTest;
use App\Models\JenisTestMateri;
use App\Models\JenisTestPeserta;
use App\Models\User;
use App\Models\SesiTest;
use App\Models\JawabanPeserta;
use App\Models\Materials;
use App\Models\SoalTest;
use App\Models\OpsiJawaban;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JenisTestController extends Controller
{

    public function index()
    {
        $cari = request('q');

        $getData = JenisTest::withTrashed()->orderBy('id', 'asc');

        if (!empty($cari)) {
            $getData->where('nama', 'like', '%' . $cari . '%');
        }

        $getData = $getData->paginate(10);

        $data['datas']      = $getData;
        $data['menu_aktif'] = 'asesor.jenisTest';

        return view('page.asesor.jenisTest.index', $data);
    }

    public function add()
    {
        $data['menu_aktif'] = 'asesor.jenisTest';

        return view('page.asesor.jenisTest.add', $data);
    }

    public function edit($idJenisTest)
    {
        $getData = JenisTest::withTrashed()->findOrFail($idJenisTest);

        $data['data']       = $getData;
        $data['menu_aktif'] = 'asesor.jenisTest';

        return view('page.asesor.jenisTest.edit', $data);
    }

    public function insert()
    {
        $validatedData = request()->validate([
            'name' => 'required|max:255',
        ], [], [
            'name' => 'nama jenis test',
        ]);

        JenisTest::create([
            'nama'       => $validatedData['name'],
            'created_at' => Carbon::now(),
        ]);

        return redirect()->route('asesor.jenisTest.index')
            ->with('notif', __('Tipe Tes') . ' ' . __('notification')['saved successfully']);
    }

    public function update()
    {
        $validatedData = request()->validate([
            'id'   => 'required',
            'name' => 'required|max:255',
        ], [], [
            'name' => 'nama jenis test',
        ]);

        JenisTest::findOrFail($validatedData['id'])->update([
            'nama'       => $validatedData['name'],
            'updated_at' => Carbon::now(),
        ]);

        return redirect()->route('asesor.jenisTest.index')
            ->with('notif', __('Tipe Tes') . ' ' . __('notification')['edited successfully']);
    }

    public function toggleActive($idJenisTest)
    {
        $jenisTest = JenisTest::withTrashed()->findOrFail($idJenisTest);

        if ($jenisTest->trashed()) {
            $jenisTest->restore();

            return redirect()->route('asesor.jenisTest.index')
                ->with('notif', __('Tipe Tes') . __('notification')['restored successfully']);
        }

        $jenisTest->delete();

        return redirect()->route('asesor.jenisTest.index')
            ->with('notif', __('Tipe Tes') . ' ' . __('notification')['removed successfully'] . ' (soft delete)');
    }

    public function destroy($idJenisTest)
    {
        $jenisTest = JenisTest::findOrFail($idJenisTest);
        $jenisTest->delete();

        return redirect()->route('asesor.jenisTest.index')
            ->with('notif', __('Tipe Tes') . ' ' . __('notification')['removed successfully'] . ' (soft delete)');
    }

    public function forceDestroy($idJenisTest)
    {
        $jenisTest = JenisTest::withTrashed()->findOrFail($idJenisTest);
        $jenisTest->forceDelete();

        return redirect()->route('asesor.jenisTest.index')
            ->with('notif', __('Tipe Tes') . ' ' . __('notification')['removed successfully']);
    }

    private function softDeleteRelatedJenisTestData(int $idJenisTest): void
    {
        // 1. Ambil sesi_test IDs yang berelasi
        $sesiIds = SesiTest::where('id_jenis_test', $idJenisTest)
            ->pluck('id')
            ->all();

        // 2. Soft delete jawaban_peserta via sesi_test
        if (!empty($sesiIds)) {
            JawabanPeserta::whereIn('id_sesi', $sesiIds)->delete();
        }

        // 3. Soft delete sesi_test
        SesiTest::where('id_jenis_test', $idJenisTest)->delete();

        // 4. Soft delete pivot jenis_test_materi
        JenisTestMateri::where('id_jenis_test', $idJenisTest)->delete();
    }

    /**
     * Restore semua relasi jenis_test.
     *
     * Urutan: parent dulu, baru child
     *   jenis_test_materi → sesi_test → jawaban_peserta
     */
    private function restoreRelatedJenisTestData(int $idJenisTest): void
    {
        // 1. Restore pivot jenis_test_materi
        JenisTestMateri::onlyTrashed()
            ->where('id_jenis_test', $idJenisTest)
            ->restore();

        // 2. Restore sesi_test
        SesiTest::onlyTrashed()
            ->where('id_jenis_test', $idJenisTest)
            ->restore();

        // 3. Ambil sesi_test IDs (sudah ter-restore) lalu restore jawaban_peserta
        $sesiIds = SesiTest::where('id_jenis_test', $idJenisTest)
            ->pluck('id')
            ->all();

        if (!empty($sesiIds)) {
            JawabanPeserta::onlyTrashed()
                ->whereIn('id_sesi', $sesiIds)
                ->restore();
        }
    }

    /**
     * Force delete semua relasi jenis_test secara permanen.
     *
     * Urutan: child dulu, baru parent
     *   jawaban_peserta → sesi_test → jenis_test_materi
     */
    private function forceDeleteRelatedJenisTestData(int $idJenisTest): void
    {
        // 1. Ambil sesi_test IDs termasuk yang sudah soft deleted
        $sesiIds = SesiTest::withTrashed()
            ->where('id_jenis_test', $idJenisTest)
            ->pluck('id')
            ->all();

        // 2. Force delete jawaban_peserta
        if (!empty($sesiIds)) {
            JawabanPeserta::withTrashed()
                ->whereIn('id_sesi', $sesiIds)
                ->forceDelete();
        }

        // 3. Force delete sesi_test
        SesiTest::withTrashed()
            ->where('id_jenis_test', $idJenisTest)
            ->forceDelete();

        // 4. Force delete pivot jenis_test_materi
        JenisTestMateri::withTrashed()
            ->where('id_jenis_test', $idJenisTest)
            ->forceDelete();
    }

    private const SESSION_KEY  = 'test_form_draft';
    private const TOTAL_SOAL   = 15;

    public function soalTest(Request $request)
    {
        $cari = $request->input('q');

        $query = JenisTestMateri::with(['jenisTest', 'material'])
            ->withCount([
                'soalTests as jumlah_soal' => function ($q) {
                    $q->whereColumn('soal_test.id_jenis_test', 'jenis_test_materi.id_jenis_test')
                        ->whereColumn('soal_test.id_material', 'jenis_test_materi.id_material');
                }
            ])
            ->whereHas('jenisTest')
            ->whereHas('material')
            ->orderBy('id_jenis_test')
            ->orderBy('id_material');

        if (!empty($cari)) {
            $query->where(function ($q) use ($cari) {
                $q->whereHas('jenisTest', fn($j) => $j->where('nama', 'like', '%' . $cari . '%'))
                    ->orWhereHas('material', fn($m) => $m->where('name', 'like', '%' . $cari . '%'));
            });
        }

        $datas = $query->paginate(15)->withQueryString();

        $data['datas']      = $datas;
        $data['menu_aktif'] = 'asesor.jenisTest.soalTest';

        return view('page.asesor.jenisTest.soalTest.index', $data);
    }

    public function addStep1()
    {
        session()->forget(self::SESSION_KEY);

        $jenisTests = JenisTest::all();
        $materials  = Materials::orderBy('name')->get();

        $data['jenisTests'] = $jenisTests;
        $data['materials']  = $materials;
        $data['menu_aktif'] = 'asesor.jenisTest.soalTest';

        return view('page.asesor.jenisTest.soalTest.addStep1', $data);
    }

    public function getMaterials()
    {
        return response()->json(
            Materials::select('id', 'name')->orderBy('name')->get()
        );
    }

    public function insertStep1(Request $request)
    {
        $request->validate([
            'id_jenis_test'   => 'required|array|min:1',
            'id_jenis_test.*' => 'exists:jenis_test,id',
            'id_material'     => 'required|array|min:1',
            'id_material.*'   => 'exists:materials,id',
            'durasi_menit'    => 'required|integer|min:1|max:180',
        ], [], [
            'id_jenis_test' => 'jenis test',
            'id_material'   => 'material',
            'durasi_menit'  => 'durasi',
        ]);

        // Generate semua kombinasi dari jenis_test × material
        $kombinasi = [];
        foreach ($request->id_jenis_test as $idJenis) {
            foreach ($request->id_material as $idMaterial) {
                $kombinasi[] = [
                    'id_jenis_test' => $idJenis,
                    'id_material'   => $idMaterial,
                ];
            }
        }

        // Cek apakah ada kombinasi yang sudah punya 15 soal — jika ada, batalkan semua
        $konflik = [];
        foreach ($kombinasi as $k) {
            $jumlah = SoalTest::where('id_jenis_test', $k['id_jenis_test'])
                ->where('id_material', $k['id_material'])
                ->count();

            if ($jumlah >= self::TOTAL_SOAL) {
                $jenisNama    = JenisTest::find($k['id_jenis_test'])->nama;
                $materialNama = Materials::find($k['id_material'])->name;
                $konflik[]    = "{$jenisNama} + {$materialNama}";
            }
        }

        if (!empty($konflik)) {
            $listKonflik = implode(', ', $konflik);
            return back()->withInput()
                ->with('error', "Kombinasi berikut sudah memiliki 15 soal: {$listKonflik}. Seluruh proses dibatalkan.");
        }

        // Simpan / restore pivot untuk semua kombinasi
        foreach ($kombinasi as $k) {
            $pivot = JenisTestMateri::withTrashed()
                ->where('id_jenis_test', $k['id_jenis_test'])
                ->where('id_material', $k['id_material'])
                ->first();

            if ($pivot) {
                $pivot->restore();
                $pivot->update(['durasi_menit' => $request->durasi_menit]);
            } else {
                JenisTestMateri::create([
                    'id_jenis_test' => $k['id_jenis_test'],
                    'id_material'   => $k['id_material'],
                    'durasi_menit'  => $request->durasi_menit,
                ]);
            }
        }

        // Simpan ke session
        session([self::SESSION_KEY => [
            'kombinasi'    => $kombinasi,
            'durasi_menit' => $request->durasi_menit,
            'soals'        => [],
        ]]);

        return redirect()->route('asesor.jenisTest.soalTest.addSoal', 1);
    }

    public function addSoal(Request $request, $nomorSoal)
    {
        $draft = session(self::SESSION_KEY);

        if (!$draft) {
            return redirect()->route('asesor.jenisTest.soalTest.addStep1')
                ->with('error', 'Sesi pembuatan soal telah berakhir. Silakan mulai kembali.');
        }

        $nomorSoal = (int) $nomorSoal;

        if ($nomorSoal < 1 || $nomorSoal > self::TOTAL_SOAL) {
            return redirect()->route('asesor.jenisTest.soalTest.addSoal', 1);
        }

        $soalsSudahDiisi = count($draft['soals']);
        if ($nomorSoal > $soalsSudahDiisi + 1) {
            return redirect()->route('asesor.jenisTest.soalTest.addSoal', $soalsSudahDiisi + 1);
        }

        $bobot        = $nomorSoal <= 10 ? 1 : 2;
        $soalExisting = $draft['soals'][$nomorSoal - 1] ?? null;

        // Ambil label kombinasi untuk ditampilkan di view
        $kombinasiLabel = collect($draft['kombinasi'])->map(function ($k) {
            $jenis    = JenisTest::find($k['id_jenis_test']);
            $material = Materials::find($k['id_material']);
            return ($jenis->nama ?? '-') . ' + ' . ($material->name ?? '-');
        })->toArray();

        $data['nomorSoal']      = $nomorSoal;
        $data['totalSoal']      = self::TOTAL_SOAL;
        $data['bobot']          = $bobot;
        $data['kombinasiLabel'] = $kombinasiLabel;
        $data['soalExisting']   = $soalExisting;
        $data['isLast']         = $nomorSoal === self::TOTAL_SOAL;
        $data['menu_aktif']     = 'asesor.jenisTest.soalTest';

        return view('page.asesor.jenisTest.soalTest.addSoal', $data);
    }

    public function insertSoal(Request $request, $nomorSoal)
    {
        $draft = session(self::SESSION_KEY);

        if (!$draft) {
            return redirect()->route('asesor.jenisTest.soalTest.addStep1')
                ->with('error', 'Sesi pembuatan soal telah berakhir. Silakan mulai kembali.');
        }

        $nomorSoal = (int) $nomorSoal;

        $request->validate([
            'pertanyaan'    => 'required|string',
            'opsi'          => 'required|array|size:4',
            'opsi.*'        => 'required|string|max:255',
            'jawaban_benar' => 'required|integer|in:0,1,2,3',
        ], [], [
            'pertanyaan'    => 'pertanyaan',
            'opsi.*'        => 'opsi jawaban',
            'jawaban_benar' => 'jawaban benar',
        ]);

        $bobot = $nomorSoal <= 10 ? 1 : 2;

        $draft['soals'][$nomorSoal - 1] = [
            'urutan'        => $nomorSoal,
            'bobot'         => $bobot,
            'pertanyaan'    => $request->pertanyaan,
            'opsi'          => $request->opsi,
            'jawaban_benar' => $request->jawaban_benar,
        ];

        session([self::SESSION_KEY => $draft]);

        if ($nomorSoal === self::TOTAL_SOAL) {
            return redirect()->route('asesor.jenisTest.soalTest.confirm');
        }

        return redirect()->route('asesor.jenisTest.soalTest.addSoal', $nomorSoal + 1);
    }

    public function confirm()
    {
        $draft = session(self::SESSION_KEY);

        if (!$draft || count($draft['soals']) < self::TOTAL_SOAL) {
            return redirect()->route('asesor.jenisTest.soalTest.addStep1')
                ->with('error', 'Sesi pembuatan soal tidak lengkap. Silakan mulai kembali.');
        }

        $kombinasiLabel = collect($draft['kombinasi'])->map(function ($k) {
            $jenis    = JenisTest::find($k['id_jenis_test']);
            $material = Materials::find($k['id_material']);
            return ($jenis->nama ?? '-') . ' + ' . ($material->name ?? '-');
        })->toArray();

        $data['draft']          = $draft;
        $data['kombinasiLabel'] = $kombinasiLabel;
        $data['menu_aktif']     = 'asesor.jenisTest.soalTest';

        return view('page.asesor.jenisTest.soalTest.confirm', $data);
    }

    public function store()
    {
        $draft = session(self::SESSION_KEY);

        if (!$draft || count($draft['soals']) < self::TOTAL_SOAL) {
            return redirect()->route('asesor.jenisTest.soalTest.addStep1')
                ->with('error', 'Sesi pembuatan soal tidak lengkap. Silakan mulai kembali.');
        }

        $huruf = ['A', 'B', 'C', 'D'];

        DB::transaction(function () use ($draft, $huruf) {
            foreach ($draft['kombinasi'] as $k) {
                foreach ($draft['soals'] as $soalData) {
                    $soal = SoalTest::create([
                        'id_jenis_test' => $k['id_jenis_test'],
                        'id_material'   => $k['id_material'],
                        'pertanyaan'    => $soalData['pertanyaan'],
                        'urutan'        => $soalData['urutan'],
                        'bobot'         => $soalData['bobot'],
                    ]);

                    foreach ($soalData['opsi'] as $index => $teksOpsi) {
                        OpsiJawaban::create([
                            'id_soal'    => $soal->id,
                            'teks_opsi'  => $huruf[$index] . '. ' . $teksOpsi,
                            'is_correct' => ($index == $soalData['jawaban_benar']),
                        ]);
                    }
                }
            }
        });

        session()->forget(self::SESSION_KEY);

        $jumlahKombinasi = count($draft['kombinasi']);
        $jumlahSoal      = $jumlahKombinasi * self::TOTAL_SOAL;

        return redirect()->route('asesor.jenisTest.soalTest.index')
            ->with('notif', __('Formulir Tes') . ' ' . __('notification')['saved successfully'] . ' ' . $jumlahSoal . ' ' . __('soal ditambahkan ke') . ' ' . $jumlahKombinasi . ' ' . __('kombinasi.'));
    }

    public function editSoal($idJenisTest, $idMaterial)
    {
        $jenisTest = JenisTest::findOrFail($idJenisTest);
        $material  = Materials::findOrFail($idMaterial);

        $pivot = JenisTestMateri::where('id_jenis_test', $idJenisTest)
            ->where('id_material', $idMaterial)
            ->firstOrFail();

        $soals = SoalTest::with('opsiJawabans')
            ->where('id_material', $idMaterial)
            ->where('id_jenis_test', $idJenisTest)
            ->orderBy('urutan')
            ->get();

        $data['jenisTest']  = $jenisTest;
        $data['material']   = $material;
        $data['pivot']      = $pivot;
        $data['soals']      = $soals;
        $data['menu_aktif'] = 'asesor.jenisTest.soalTest';

        return view('page.asesor.jenisTest.soalTest.edit', $data);
    }

    public function updateSoal(Request $request, $idJenisTest, $idMaterial)
    {
        $request->validate([
            'durasi_menit'               => 'required|integer|min:1|max:180',
            'soals'                      => 'required|array|size:15',
            'soals.*.id'                 => 'required|exists:soal_test,id',
            'soals.*.pertanyaan'         => 'required|string',
            'soals.*.opsi'               => 'required|array|size:4',
            'soals.*.opsi.*'             => 'required|string|max:255',
            'soals.*.jawaban_benar'      => 'required|integer|in:0,1,2,3',
        ], [], [
            'durasi_menit'          => 'durasi menit',
            'soals.*.pertanyaan'    => 'pertanyaan',
            'soals.*.opsi.*'        => 'opsi jawaban',
            'soals.*.jawaban_benar' => 'jawaban benar',
        ]);

        $huruf = ['A', 'B', 'C', 'D'];

        DB::transaction(function () use ($request, $idJenisTest, $idMaterial, $huruf) {
            JenisTestMateri::where('id_jenis_test', $idJenisTest)
                ->where('id_material', $idMaterial)
                ->update(['durasi_menit' => $request->durasi_menit]);

            foreach ($request->soals as $soalData) {
                $soal = SoalTest::with('opsiJawabans')->findOrFail($soalData['id']);
                $soal->update(['pertanyaan' => $soalData['pertanyaan']]);

                $opsiLama = $soal->opsiJawabans->values();

                foreach ($soalData['opsi'] as $index => $teksOpsi) {
                    if (isset($opsiLama[$index])) {
                        $opsiLama[$index]->update([
                            'teks_opsi'  => $huruf[$index] . '. ' . $teksOpsi,
                            'is_correct' => ($index == $soalData['jawaban_benar']),
                        ]);
                    } else {
                        OpsiJawaban::create([
                            'id_soal'    => $soal->id,
                            'teks_opsi'  => $huruf[$index] . '. ' . $teksOpsi,
                            'is_correct' => ($index == $soalData['jawaban_benar']),
                        ]);
                    }
                }
            }
        });

        return redirect()->route('asesor.jenisTest.soalTest.index')
            ->with('notif', __('Formulir Tes') . ' ' . 'Formulir Tes Berhasil Diperbarui');
    }

    public function destroySoal($idJenisTest, $idMaterial)
    {
        $pivot = JenisTestMateri::where('id_jenis_test', $idJenisTest)
            ->where('id_material', $idMaterial)
            ->firstOrFail();

        DB::transaction(function () use ($pivot, $idJenisTest, $idMaterial) {
            $soalIds = SoalTest::where('id_material', $idMaterial)
                ->where('id_jenis_test', $idJenisTest)
                ->pluck('id');

            OpsiJawaban::whereIn('id_soal', $soalIds)->delete();

            SoalTest::where('id_material', $idMaterial)
                ->where('id_jenis_test', $idJenisTest)
                ->delete();

            $pivot->delete();
        });

        return redirect()->route('asesor.jenisTest.soalTest.index')
            ->with('notif', __('Formulir Tes') . ' ' . __('notification')['removed successfully']);
    }

    public function peserta($idJenisTest, $idMaterial)
    {
        $jenisTest = JenisTest::findOrFail($idJenisTest);
        $material  = Materials::findOrFail($idMaterial);

        $pesertaIds = JenisTestPeserta::where('id_jenis_test', $idJenisTest)
            ->where('id_material', $idMaterial)
            ->pluck('user_id');

        $pesertaList = User::whereIn('id', $pesertaIds)
            ->orderBy('level')
            ->orderBy('nama')
            ->get()
            ->map(function ($user) use ($idJenisTest, $idMaterial) {
                $sesi = SesiTest::where('id_user', $user->id)
                    ->where('id_jenis_test', $idJenisTest)
                    ->where('id_material', $idMaterial)
                    ->latest('created_at')
                    ->first();

                $user->status_sesi = $sesi ? $sesi->status : null;
                return $user;
            });

        $dataPesertas = $pesertaList->groupBy('level');

        $data['jenisTest']    = $jenisTest;
        $data['material']     = $material;
        $data['dataPesertas'] = $dataPesertas;
        $data['idJenisTest']  = $idJenisTest;
        $data['idMaterial']   = $idMaterial;
        $data['menu_aktif']   = 'asesor.jenisTest.soalTest';

        return view('page.asesor.jenisTest.soalTest.peserta', $data);
    }

    public function pesertaAdd($idJenisTest, $idMaterial)
    {
        $jenisTest = JenisTest::findOrFail($idJenisTest);
        $material  = Materials::findOrFail($idMaterial);

        $allSiswa = User::whereNotIn('level', ['1', '2'])
            ->whereNotNull('level')
            ->orderBy('level')
            ->orderBy('nama')
            ->get();

        $terdaftarIds = JenisTestPeserta::where('id_jenis_test', $idJenisTest)
            ->where('id_material', $idMaterial)
            ->pluck('user_id')
            ->toArray();

        $dataPesertas = $allSiswa->groupBy('level');

        $data['jenisTest']    = $jenisTest;
        $data['material']     = $material;
        $data['dataPesertas'] = $dataPesertas;
        $data['terdaftarIds'] = $terdaftarIds;
        $data['idJenisTest']  = $idJenisTest;
        $data['idMaterial']   = $idMaterial;
        $data['menu_aktif']   = 'asesor.jenisTest.soalTest';

        return view('page.asesor.jenisTest.soalTest.peserta_add', $data);
    }

    public function pesertaSave(Request $request, $idJenisTest, $idMaterial)
    {
        $request->validate([
            'pesertas'   => 'nullable|array',
            'pesertas.*' => 'exists:users,id',
        ]);

        $selectedIds = $request->input('pesertas', []);

        DB::transaction(function () use ($idJenisTest, $idMaterial, $selectedIds) {
            JenisTestPeserta::where('id_jenis_test', $idJenisTest)
                ->where('id_material', $idMaterial)
                ->delete();

            $insert = collect($selectedIds)->map(fn($userId) => [
                'id_jenis_test' => $idJenisTest,
                'id_material'   => $idMaterial,
                'user_id'       => $userId,
                'created_at'    => now(),
                'updated_at'    => now(),
            ])->toArray();

            if (!empty($insert)) {
                JenisTestPeserta::insert($insert);
            }
        });

        return redirect()
            ->route('asesor.jenisTest.soalTest.peserta', [$idJenisTest, $idMaterial])
            ->with('notif', 'Daftar peserta berhasil disimpan.');
    }
}
