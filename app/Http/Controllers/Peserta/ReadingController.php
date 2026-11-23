<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Jobs\UploadExpressionImageToDrive;
use App\Models\Bacaan;
use App\Models\CameraConfig;
use App\Models\LogExpressionReading;
use App\Models\Ujian;
use App\Models\UjianPeserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;

class ReadingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $lastSession = LogExpressionReading::where('user_id', $user->id)
            ->where('id_bacaan', null)
            ->max('session');

        $session = $lastSession ? $lastSession + 1 : 1;

        $data['idSiswa'] = $user->id;
        $data['session'] = $session;
        $data['menu_aktif'] = 'peserta.camera';

        return view('page.peserta.reading.index', $data);
    }

    public function reading($id, $ujian_id = null, $ujian_peserta_id = null)
    {
        $user = Auth::user();
        $idMaterial = request('material');
        $mode = request('mode');

        $bacaan = Bacaan::where('id_bacaan', $id)
            ->whereNull('deleted_at')
            ->first();

        $ujianPeserta = UjianPeserta::find($ujian_peserta_id);

        $attemptMap = [
            'pre' => 1,
            'post' => 2,
        ];

        $attempt = $attemptMap[$mode] ?? 1;

        $session = $ujianPeserta ? (($ujianPeserta->session ?? 0) + 1) : 1;

        $cameraConfig = CameraConfig::first();

        if (!$cameraConfig) {
            $cameraConfig = (object) [
                'interval_ms' => 1000,
                'score_threshold' => 0.50,
                'min_confidence' => 0.60,
                'save_interval_ms' => 1000,
                'save_on_change_only' => true,
                'max_retry' => 3,
            ];
        }

        $data['idSiswa'] = $user->id;
        $data['idBacaan'] = $bacaan->id_bacaan ?? null;
        $data['idMaterial'] = $idMaterial ?? $bacaan->id_material ?? null;

        $data['bacaan'] = $bacaan;
        $data['isNotFound'] = !$bacaan || !$idMaterial;

        $data['session'] = $session;
        $data['attempt'] = $attempt;

        $data['ujianId'] = $ujian_id;
        $data['ujianPesertaId'] = $ujian_peserta_id;
        $data['cameraConfig'] = $cameraConfig;

        $data['menu_aktif'] = 'peserta.ujian';

        return view('page.peserta.reading.reading', $data);
    }

    public function saveLogExpression(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'ujian_id' => 'nullable|exists:ujian,id',
            'ujian_peserta_id' => 'nullable|exists:ujian_peserta,id',
            'session' => 'required|integer',
            'attempt' => 'nullable|integer',
            'id_bacaan' => 'nullable|exists:bacaan,id_bacaan',
            'id_material' => 'nullable|exists:bacaan,id_material',
            'expression' => 'required|string',
            'confidence' => 'required|numeric',
            'timer' => 'nullable|string',
        ]);

        $logExpressionReading = LogExpressionReading::create([
            'user_id' => $user->id,
            'ujian_id' => $validated['ujian_id'] ?? null,
            'ujian_peserta_id' => $validated['ujian_peserta_id'] ?? null,
            'session' => $validated['session'],
            'attempt' => $validated['attempt'],
            'id_bacaan' => $validated['id_bacaan'] ?? null,
            'id_material' => $validated['id_material'] ?? null,
            'expression' => $validated['expression'],
            'confidence' => (float) $validated['confidence'],
            'time' => $this->parseTimerToSeconds($validated['timer'] ?? '00:00'),
            'image_url' => null,
        ]);

        $cameraConfig = CameraConfig::first();
        $shouldSaveImage = $cameraConfig
            ? (bool) $cameraConfig->save_expression_image
            : true;

        if ($shouldSaveImage && $request->hasFile('image')) {
            $tempPath = $request->file('image')->store('tmp/expression-images');

            $parts = preg_split('/\s+/', trim($user->nama));
            $nama = Str::slug($parts[0], '_');

            if (count($parts) > 1) {
                $nama .= '_' . strtolower(substr(end($parts), 0, 1));
            }

            UploadExpressionImageToDrive::dispatch(
                \App\Models\LogExpressionReading::class,
                $logExpressionReading->id,
                $tempPath,
                strtolower($validated['expression']),
                $nama,
                'Reading',
                $validated['attempt'],
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Log expression saved'
        ]);
    }

    private function parseTimerToSeconds($timer)
    {
        if (!$timer) {
            return 0;
        }

        $parts = explode(':', $timer);

        if (count($parts) === 3) {
            return ((int) $parts[0] * 3600) + ((int) $parts[1] * 60) + (int) $parts[2];
        }

        if (count($parts) === 2) {
            return ((int) $parts[0] * 60) + (int) $parts[1];
        }

        return (int) $timer;
    }
}
