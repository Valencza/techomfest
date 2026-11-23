<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\JenisTestMateri;
use App\Models\JenisTestPeserta;
use App\Models\SesiTest;
use App\Models\SoalTest;
use App\Models\JawabanPeserta;
use App\Models\OpsiJawaban;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TestController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Ambil id_jenis_test & id_material yang memang didaftarkan untuk peserta ini
        $terdaftarPivots = JenisTestPeserta::where('user_id', $userId)
            ->get(['id_jenis_test', 'id_material']);

        // Ambil pivot yang punya soal lengkap DAN peserta ini terdaftar
        $pivots = JenisTestMateri::with(['jenisTest', 'material'])
            ->whereHas('jenisTest')
            ->whereHas('material')
            ->get()
            ->filter(function ($pivot) use ($terdaftarPivots) {
                $terdaftar = $terdaftarPivots->contains(function ($p) use ($pivot) {
                    return $p->id_jenis_test == $pivot->id_jenis_test
                        && $p->id_material == $pivot->id_material;
                });

                $cukupSoal = SoalTest::where('id_material', $pivot->id_material)
                    ->where('id_jenis_test', $pivot->id_jenis_test)
                    ->count() >= 15;

                return $terdaftar && $cukupSoal;
            });

        // Ambil semua sesi milik peserta, key by id_jenis_test_id_material
        $sesiPeserta = SesiTest::where('id_user', $userId)
            ->get()
            ->keyBy(fn($s) => $s->id_jenis_test . '_' . $s->id_material);

        $data['pivots']      = $pivots;
        $data['sesiPeserta'] = $sesiPeserta;
        $data['menu_aktif']  = 'peserta.test';

        return view('page.peserta.test.index', $data);
    }

    public function mulai($idJenisTest, $idMaterial)
    {
        $userId = Auth::id();

        // Cek apakah sudah ada sesi untuk kombinasi ini
        $sesiExisting = SesiTest::where('id_user', $userId)
            ->where('id_jenis_test', $idJenisTest)
            ->where('id_material', $idMaterial)
            ->first();

        if ($sesiExisting) {
            // Kalau sudah selesai (submitted/timeout), tidak bisa mengerjakan lagi
            if (in_array($sesiExisting->status, ['submitted', 'timeout'])) {
                return redirect()->route('peserta.test.index')
                    ->with('error', 'Kamu sudah mengerjakan test ini.');
            }

            // Kalau masih ongoing → lanjutkan sesi yang ada
            $sesi = $sesiExisting;
        } else {
            // Buat sesi baru
            $sesi = SesiTest::create([
                'id_user'       => $userId,
                'id_jenis_test' => $idJenisTest,
                'id_material'   => $idMaterial,
                'waktu_mulai'   => now(),
                'status'        => 'ongoing',
            ]);
        }

        $pivot = JenisTestMateri::where('id_jenis_test', $idJenisTest)
            ->where('id_material', $idMaterial)
            ->firstOrFail();

        // Hitung sisa waktu berdasarkan waktu mulai
        $durasiDetik   = $pivot->durasi_menit * 60;
        $sudahBerjalan = now()->diffInSeconds($sesi->waktu_mulai);
        $sisaDetik     = max(0, $durasiDetik - $sudahBerjalan);

        $soals = SoalTest::with('opsiJawabans')
            ->where('id_material', $idMaterial)
            ->where('id_jenis_test', $idJenisTest)
            ->orderBy('urutan')
            ->get();

        // Ambil jawaban yang sudah diisi sebelumnya (untuk highlight opsi)
        $jawabanSebelumnya = JawabanPeserta::where('id_sesi', $sesi->id)
            ->pluck('id_opsi_dipilih', 'id_soal');

        $data['sesi']              = $sesi;
        $data['soals']             = $soals;
        $data['durasiDetik']       = $sisaDetik;
        $data['jawabanSebelumnya'] = $jawabanSebelumnya;
        $data['menu_aktif']        = 'peserta.test';

        return view('page.peserta.test.kerjakan', $data);
    }

    public function submit(Request $request, $idSesi)
    {
        $sesi = SesiTest::where('id', $idSesi)
            ->where('id_user', Auth::id())
            ->where('status', 'ongoing')
            ->firstOrFail();

        $status = $request->input('timeout') ? 'timeout' : 'submitted';

        $soals = SoalTest::where('id_material', $sesi->id_material)
            ->where('id_jenis_test', $sesi->id_jenis_test)
            ->get();

        $totalNilai = 0;

        DB::transaction(function () use ($soals, $request, $sesi, &$totalNilai, $status) {
            foreach ($soals as $soal) {
                $idOpsiDipilih = $request->input("jawaban.{$soal->id}");
                $nilaiDidapat  = null;

                if ($idOpsiDipilih) {
                    $opsi         = OpsiJawaban::find($idOpsiDipilih);
                    $nilaiDidapat = ($opsi && $opsi->is_correct) ? $soal->bobot : 0;
                    $totalNilai  += $nilaiDidapat;
                }

                JawabanPeserta::updateOrCreate(
                    ['id_sesi' => $sesi->id, 'id_soal' => $soal->id],
                    [
                        'id_opsi_dipilih' => $idOpsiDipilih ?: null,
                        'nilai_didapat'   => $nilaiDidapat,
                    ]
                );
            }

            $sesi->update([
                'waktu_selesai' => now(),
                'total_nilai'   => $totalNilai,
                'status'        => $status,
            ]);
        });

        $pesan = $status === 'timeout'
            ? 'Waktu habis! Jawaban tersimpan otomatis. Nilai kamu: ' . $totalNilai . ' / 20'
            : 'Jawaban berhasil dikumpulkan. Nilai kamu: ' . $totalNilai . ' / 20';

        return redirect()->route('peserta.test.index')->with('notif', $pesan);
    }

    public function saveJawaban(Request $request)
    {
        $sesi = SesiTest::where('id', $request->id_sesi)
            ->where('id_user', Auth::id())
            ->where('status', 'ongoing')
            ->firstOrFail();

        $soal          = SoalTest::findOrFail($request->id_soal);
        $idOpsiDipilih = $request->id_opsi;

        $nilaiDidapat = null;
        if ($idOpsiDipilih) {
            $opsi         = OpsiJawaban::find($idOpsiDipilih);
            $nilaiDidapat = ($opsi && $opsi->is_correct) ? $soal->bobot : 0;
        }

        JawabanPeserta::updateOrCreate(
            ['id_sesi' => $sesi->id, 'id_soal' => $soal->id],
            [
                'id_opsi_dipilih' => $idOpsiDipilih ?: null,
                'nilai_didapat'   => $nilaiDidapat,
            ]
        );

        return response()->json(['success' => true]);
    }
}