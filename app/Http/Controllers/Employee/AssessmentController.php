<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing\WellbeingCheckin;
use App\Models\Wellbeing\SelfAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller
{
    public function index()
    {
        $checkinId = session('wellbeing_checkin_id');

        if (!$checkinId) {
            return redirect()
                ->route('wellbeing.employee.checkin')
                ->with('error', 'Silakan lakukan check-in terlebih dahulu.');
        }

        $membership = Auth::user()->activeWellbeingMembership();

        $checkin = WellbeingCheckin::where('id', $checkinId)
            ->where('user_id', Auth::id())
            ->where('organization_id', $membership->organization_id)
            ->where('status', 'in_progress')
            ->first();

        if (!$checkin) {
            session()->forget([
                'wellbeing_checkin_id',
                'wellbeing_mood_rating',
            ]);

            return redirect()
                ->route('wellbeing.employee.checkin')
                ->with('error', 'Sesi check-in tidak ditemukan.');
        }

        return view('wellbeing.employee.assessment.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'stress_level' => 'required|integer|min:1|max:5',
            'energy_level' => 'required|integer|min:1|max:5',
            'sleep_quality' => 'required|integer|min:1|max:5',
            'personal_note' => 'nullable|string|max:1000',
        ]);

        $membership = Auth::user()->activeWellbeingMembership();

        abort_unless($membership, 403);

        $checkinId = session('wellbeing_checkin_id');
        $moodRating = session('wellbeing_mood_rating');

        if (!$checkinId || !$moodRating) {
            return redirect()
                ->route('wellbeing.employee.checkin')
                ->with('error', 'Sesi check-in tidak ditemukan. Silakan mulai kembali.');
        }

        $checkin = WellbeingCheckin::where('id', $checkinId)
            ->where('user_id', Auth::id())
            ->where('organization_id', $membership->organization_id)
            ->where('status', 'in_progress')
            ->firstOrFail();

        if ($checkin->selfAssessment()->exists()) {
            return redirect()
                ->route('wellbeing.employee.face-analysis')
                ->with('info', 'Assessment sudah tersimpan.');
        }

        DB::transaction(function () use (
            $checkin,
            $validated,
            $moodRating
        ) {
            SelfAssessment::create([
                'checkin_id' => $checkin->id,
                'stress_rating' => $validated['stress_level'],
                'energy_rating' => $validated['energy_level'],
                'sleep_quality' => $validated['sleep_quality'],
                'mood_rating' => $moodRating,
                'notes' => $validated['personal_note'] ?? null,
            ]);
        });

        return redirect()
            ->route('wellbeing.employee.face-analysis')
            ->with('success', 'Assessment berhasil disimpan.');
    }
}
