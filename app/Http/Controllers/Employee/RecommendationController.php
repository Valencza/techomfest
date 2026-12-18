<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Wellbeing\WellbeingCheckin;
use App\Models\Wellbeing\CheckinRecommendation;
use App\Services\Recommendation\RecommendationEngine;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RecommendationController extends Controller
{
    public function __construct(
        private RecommendationEngine $recommendationEngine
    ) {
    }

    public function index()
    {
        $membership = Auth::user()->activeWellbeingMembership();

        abort_unless($membership, 403);

        $checkinId = session('wellbeing_checkin_id');

        $query = WellbeingCheckin::with([
            'selfAssessment',
            'faceAnalysis',
            'recommendations.recommendation.category',
        ])
            ->where('user_id', Auth::id())
            ->where('organization_id', $membership->organization_id);

        $checkin = null;

        if ($checkinId) {
            $checkin = (clone $query)
                ->where('id', $checkinId)
                ->first();
        }

        if (!$checkin) {
            $checkin = (clone $query)
                ->where('status', 'completed')
                ->whereHas('selfAssessment')
                ->orderByDesc('completed_at')
                ->first();
        }

        if (!$checkin) {
            return redirect()
                ->route('wellbeing.employee.checkin')
                ->with(
                    'error',
                    'Silakan lakukan check-in terlebih dahulu.'
                );
        }

        if (!$checkin->selfAssessment) {
            return redirect()
                ->route('wellbeing.employee.assessment')
                ->with(
                    'error',
                    'Selesaikan assessment terlebih dahulu.'
                );
        }

        // Buat rekomendasi hanya jika belum tersedia.
        if ($checkin->recommendations->isEmpty()) {
            DB::transaction(function () use ($checkin) {
                // Mengunci check-in untuk mencegah proses ganda
                // ketika halaman diakses secara bersamaan.
                $lockedCheckin = WellbeingCheckin::whereKey(
                    $checkin->id
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->recommendationEngine->generate(
                    $lockedCheckin
                );

                // Tandai check-in selesai setelah proses rekomendasi.
                if ($lockedCheckin->status !== 'completed') {
                    $lockedCheckin->update([
                        'status' => 'completed',
                        'completed_at' => now(),
                    ]);
                }
            });
        }

        // Ambil hasil rekomendasi yang sudah tersimpan.
        $recommendations = CheckinRecommendation::with([
            'recommendation.category',
            'feedback',
        ])
            ->where('checkin_id', $checkin->id)
            ->orderBy('rank')
            ->get();

        return view(
            'wellbeing.employee.recommendation.index',
            compact('checkin', 'recommendations')
        );
    }
}
