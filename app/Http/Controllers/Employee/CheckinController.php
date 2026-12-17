<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing\WellbeingCheckin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckinController extends Controller
{
    public function index()
    {
        return view('wellbeing.employee.checkin.index');
    }

    public function store(Request $request)
    {
        // Validasi pilihan mood
        $validated = $request->validate([
            'mood' => [
                'required',
                'in:very_good,good,okay,not_good,bad'
            ],
        ]);

        // Ambil organisasi aktif pengguna
        $membership = Auth::user()->activeWellbeingMembership();

        abort_unless($membership, 403);

        // Buat check-in baru
        $checkin = WellbeingCheckin::create([
            'organization_id' => $membership->organization_id,
            'user_id' => Auth::id(),
            'status' => 'in_progress',
            'camera_enabled' => false,
            'started_at' => now(),
        ]);

        // Konversi mood menjadi nilai numerik untuk self_assessments
        $moodRatings = [
            'very_good' => 5,
            'good' => 4,
            'okay' => 3,
            'not_good' => 2,
            'bad' => 1,
        ];

        // Simpan sementara untuk proses assessment berikutnya
        session([
            'wellbeing_checkin_id' => $checkin->id,
            'wellbeing_mood_rating' => $moodRatings[$validated['mood']],
        ]);

        return redirect()
            ->route('wellbeing.employee.assessment')
            ->with('success', 'Mood berhasil disimpan. Silakan lanjutkan assessment.');
    }
}
