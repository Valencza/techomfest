<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Jobs\UploadExpressionImageToDrive;

class CameraSetupController extends Controller
{
    /**
     * Controller untuk melakukan camera setup sebelum ujian.
     * Digunakan untuk memastikan:
     * - Wajah peserta berada di posisi yang tepat
     * - Kamera aktif dan berfungsi dengan baik
     * - Pencahayaan cukup dan wajah terlihat jelas
     * Sehingga saat ujian dimulai, sistem dapat memonitor peserta dengan optimal.
     */

    public function index()
    {
        $user = Auth::user();
        $data['idSiswa'] = $user->id;
        $data['menu_aktif'] = 'peserta.camera';
        return view('page.peserta.camera-setup.index', $data);
    }

    public function save(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'image' => 'required|image',
            'expression' => 'required|string',
        ]);

        $tempPath = $request->file('image')->store('tmp/expression-images');

        $parts = preg_split('/\s+/', trim($user->nama));

        $nama = Str::slug($parts[0], '_');

        if (count($parts) > 1) {
            $nama .= '_' . strtolower(substr(end($parts), 0, 1));
        }

        UploadExpressionImageToDrive::dispatch(
            null,
            null,
            $tempPath,
            strtolower($request->expression),
            $nama,
            'Tes Kamera'
        );

        return response()->json([
            'success' => true
        ]);
    }
}
