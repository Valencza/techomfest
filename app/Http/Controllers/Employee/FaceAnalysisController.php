<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing\WellbeingCheckin;
use App\Models\Wellbeing\FaceAnalysis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FaceAnalysisController extends Controller
{
    public function index()
    {
        $membership = Auth::user()->activeWellbeingMembership();

        abort_unless($membership, 403);

        $checkinId = session('wellbeing_checkin_id');

        if (!$checkinId) {
            return redirect()
                ->route('wellbeing.employee.checkin')
                ->with('error', 'Silakan lakukan check-in terlebih dahulu.');
        }

        $checkin = WellbeingCheckin::where('id', $checkinId)
            ->where('user_id', Auth::id())
            ->where('organization_id', $membership->organization_id)
            ->where('status', 'in_progress')
            ->first();

        if (!$checkin) {
            return redirect()
                ->route('wellbeing.employee.checkin')
                ->with('error', 'Sesi check-in tidak ditemukan.');
        }

        return view(
            'wellbeing.employee.face-analysis.index',
            compact('checkin')
        );
    }

    public function store(Request $request, $checkin)
    {
        $membership = Auth::user()->activeWellbeingMembership();

        abort_unless($membership, 403);

        $checkin = WellbeingCheckin::where('id', $checkin)
            ->where('user_id', Auth::id())
            ->where('organization_id', $membership->organization_id)
            ->where('status', 'in_progress')
            ->firstOrFail();

        // Jika pengguna memilih menggunakan kamera
        if ($request->boolean('camera_consent')) {

            $validated = $request->validate([
                'dominant_expression' => 'required|string|in:angry,disgust,fear,happy,neutral,sad,surprise',
                'confidence' => 'required|numeric|min:0|max:1',
                'detected_at' => 'required|date',
                'expression_scores' => 'required|json',
                'sample_count' => 'required|integer|min:1',
            ]);

            $expressionScores = json_decode($validated['expression_scores'], true);

            if (!is_array($expressionScores)) {
                return back()
                    ->withErrors(['expression_scores' => 'Data skor ekspresi tidak valid.'])
                    ->withInput();
            }

            FaceAnalysis::updateOrCreate(
                ['checkin_id' => $checkin->id],
                [
                    'dominant_expression' => $validated['dominant_expression'],
                    'confidence' => $validated['confidence'],
                    'expression_scores' => $expressionScores,
                    'sample_count' => $validated['sample_count'],
                    'model_version' => 'VGG19 + TinyFaceDetector + FaceLandmark68Net',
                    'analyzed_at' => $validated['detected_at'],
                ]
            );
            $checkin->update([
                'camera_enabled' => true,
            ]);
        } else {
            $checkin->update([
                'camera_enabled' => false,
            ]);
        }

        return redirect()
            ->route('wellbeing.employee.recommendation')
            ->with('success', 'Face analysis berhasil diproses.');
    }
}
